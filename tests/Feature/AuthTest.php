<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_root_redirects_to_login_and_login_page_loads(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_user_logs_in_with_the_matching_role(): void
    {
        $student = $this->makeStudent(null, ['email' => 'maria@test.local']);

        $this->post('/login', ['role' => 'student', 'email' => 'maria@test.local', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($student);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeStudent(null, ['email' => 'maria@test.local']);

        $this->post('/login', ['role' => 'student', 'email' => 'maria@test.local', 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_correct_credentials_with_the_wrong_role_tab_are_rejected(): void
    {
        $this->makeStudent(null, ['email' => 'maria@test.local']);

        $this->post('/login', ['role' => 'supervisor', 'email' => 'maria@test.local', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_superadmin_is_recognised_by_email_even_on_the_student_tab(): void
    {
        $admin = $this->makeUser('superadmin', ['email' => 'root@test.local']);

        $this->post('/login', ['role' => 'student', 'email' => 'root@test.local', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_logout_ends_the_session(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_guests_cannot_open_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_every_role_gets_its_own_dashboard(): void
    {
        foreach ([$this->makeStudent(), $this->makeSupervisor(), $this->makeCoordinator(), $this->makeUser('superadmin')] as $user) {
            $this->actingAs($user)->get('/dashboard')->assertOk();
        }
    }
}
