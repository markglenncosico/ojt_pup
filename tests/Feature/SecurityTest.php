<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{File, Hash, Schema};
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/** CSRF, XSS, SQL injection, authentication and role-based access control. */
class SecurityTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    // ---- CSRF ---------------------------------------------------------------------------------
    // Laravel turns CSRF checking off while testing, so we prove the protection is wired in
    // by checking that every <form> in every Blade view carries @csrf, and that the middleware is active.
    public function test_every_form_in_every_view_has_a_csrf_token(): void
    {
        foreach (File::allFiles(resource_path('views')) as $file) {
            $html = $file->getContents();
            $this->assertLessThanOrEqual(
                substr_count($html, '@csrf'), substr_count($html, '<form'),
                "{$file->getRelativePathname()} has a <form> without @csrf"
            );
        }
    }

    public function test_csrf_middleware_is_part_of_the_web_group(): void
    {
        // In Laravel 12 the groups are registered by the HTTP kernel, so ask the kernel (not the bare router).
        $web = $this->app->make(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['web'];

        $this->assertContains(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, $web);
    }

    // ---- XSS ----------------------------------------------------------------------------------
    public function test_user_supplied_text_is_escaped_in_blade(): void
    {
        $student = $this->makeStudent(null, ['name' => '<script>alert(1)</script>']);

        $this->actingAs($student)->get('/dashboard')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    // ---- SQL injection ------------------------------------------------------------------------
    public function test_sql_injection_in_the_login_form_does_not_log_anyone_in(): void
    {
        $this->makeStudent(null, ['email' => 'maria@test.local']);

        $this->post('/login', ['role' => 'student', 'email' => "' OR 1=1 --", 'password' => "' OR '1'='1"])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_sql_in_text_fields_is_stored_as_plain_text_and_tables_survive(): void
    {
        $student = $this->makeStudent();
        $payload = "Robert'); DROP TABLE users;--";

        $this->actingAs($student)->post('/reports', ['report_date' => today()->toDateString(), 'tasks' => $payload]);

        $this->assertDatabaseHas('reports', ['tasks' => $payload]);
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertDatabaseHas('users', ['id' => $student->id]);
    }

    // ---- Authentication -----------------------------------------------------------------------
    public function test_passwords_are_hashed_with_bcrypt(): void
    {
        $user = $this->makeUser('student', ['password' => 'plain-text-pass']);
        $stored = User::find($user->id)->getRawOriginal('password');

        $this->assertNotSame('plain-text-pass', $stored);
        $this->assertTrue(Hash::check('plain-text-pass', $stored));
        $this->assertStringStartsWith('$2y$', $stored);
    }

    public function test_changing_the_password_requires_the_current_password(): void
    {
        $student = $this->makeStudent();
        $data = ['name' => $student->name, 'email' => $student->email, 'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass'];

        $this->actingAs($student)->put('/settings', $data)->assertSessionHasErrors('current_password');
        $this->actingAs($student)->put('/settings', $data + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->actingAs($student)->put('/settings', $data + ['current_password' => 'password'])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('brand-new-pass', $student->fresh()->password));
    }

    // ---- Open redirect ------------------------------------------------------------------------
    public function test_notification_redirect_cannot_leave_the_dashboard(): void
    {
        $this->actingAs($this->makeStudent())
            ->post('/notifications/read', ['key' => 'k1', 'href' => 'https://evil.example.com'])
            ->assertRedirect('/dashboard');
    }

    // ---- Role-based access control ------------------------------------------------------------
    public static function forbiddenRequests(): array
    {
        return [
            'student -> add company'        => ['student', '/companies'],
            'student -> create account'     => ['student', '/accounts'],
            'supervisor -> add company'     => ['supervisor', '/companies'],
            'supervisor -> create account'  => ['supervisor', '/accounts'],
            'supervisor -> clock in'        => ['supervisor', '/attendance'],
            'supervisor -> submit report'   => ['supervisor', '/reports'],
            'coordinator -> create account' => ['coordinator', '/accounts'],
            'coordinator -> clock in'       => ['coordinator', '/attendance'],
            'coordinator -> submit report'  => ['coordinator', '/reports'],
            'superadmin -> add company'     => ['superadmin', '/companies'],
            'superadmin -> clock in'        => ['superadmin', '/attendance'],
        ];
    }

    #[DataProvider('forbiddenRequests')]
    public function test_a_role_cannot_use_another_roles_routes(string $role, string $uri): void
    {
        $user = match ($role) {
            'student' => $this->makeStudent(), 'supervisor' => $this->makeSupervisor(),
            'coordinator' => $this->makeCoordinator(), default => $this->makeUser('superadmin'),
        };

        $this->actingAs($user)->post($uri)->assertForbidden();
    }

    public function test_guests_are_redirected_from_every_protected_route(): void
    {
        foreach (['/companies', '/accounts', '/attendance', '/reports', '/logout', '/notifications/read'] as $uri) {
            $this->post($uri)->assertRedirect(route('login'));
        }
        foreach (['/dashboard', '/profile', '/settings'] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }
    }
}
