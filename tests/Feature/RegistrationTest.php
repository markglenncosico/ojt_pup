<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    private function payload(array $over = []): array
    {
        $supervisor = $this->makeSupervisor();

        return $over + [
            'name' => 'Juan Dela Cruz', 'email' => 'juan@test.local',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'student_no' => '2026-0001', 'course' => 'BSIT', 'year_level' => 3,
            'company_id' => $supervisor->supervisorProfile->company_id, 'supervisor_id' => $supervisor->id,
        ];
    }

    public function test_register_page_loads(): void
    {
        $this->get('/register')->assertOk()
            ->assertSee('name="year_level"', false)
            ->assertSee('name="supervisor_id"', false)
            ->assertSee('<option value="" disabled hidden', false);   // "Designated company" is a caption, not a choice
    }

    public function test_a_student_can_register_and_is_logged_in(): void
    {
        $data = $this->payload();

        $this->post('/register', $data)->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'juan@test.local', 'role' => 'student']);
        $this->assertDatabaseHas('trainees', ['student_no' => '2026-0001', 'supervisor_id' => $data['supervisor_id']]);
        $this->assertAuthenticated();
    }

    public function test_password_is_stored_hashed(): void
    {
        $this->post('/register', $this->payload());

        $this->assertNotSame('password123', User::where('email', 'juan@test.local')->value('password'));
    }

    public function test_mass_assignment_cannot_promote_a_new_user(): void
    {
        // Attacker adds role=superadmin to the form. The controller hardcodes role = student.
        $this->post('/register', $this->payload(['role' => 'superadmin']));

        $this->assertSame('student', User::where('email', 'juan@test.local')->value('role'));
    }

    public function test_supervisor_must_belong_to_the_chosen_company(): void
    {
        $otherCompanySupervisor = $this->makeSupervisor();

        $this->post('/register', $this->payload(['supervisor_id' => $otherCompanySupervisor->id]))
            ->assertSessionHasErrors('supervisor_id');

        $this->assertDatabaseMissing('users', ['email' => 'juan@test.local']);
    }

    public static function invalidInputs(): array
    {
        return [
            'missing name'         => [['name' => ''], 'name'],
            'bad email'            => [['email' => 'not-an-email'], 'email'],
            'short password'       => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
            'password mismatch'    => [['password_confirmation' => 'different1'], 'password'],
            'year level too high'  => [['year_level' => 9], 'year_level'],
            'unknown company'      => [['company_id' => 99999], 'company_id'],
        ];
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_registration_is_rejected(array $override, string $field): void
    {
        $this->post('/register', $this->payload($override))->assertSessionHasErrors($field);

        $this->assertDatabaseMissing('users', ['email' => 'juan@test.local']);
    }

    public function test_duplicate_email_and_student_number_are_rejected(): void
    {
        $existing = $this->makeStudent(null, ['email' => 'taken@test.local']);

        $this->post('/register', $this->payload(['email' => 'taken@test.local', 'student_no' => $existing->trainee->student_no]))
            ->assertSessionHasErrors(['email', 'student_no']);
    }

    public function test_logged_in_users_cannot_open_the_register_page(): void
    {
        $this->actingAs($this->makeStudent())->get('/register')->assertRedirect();
    }
}
