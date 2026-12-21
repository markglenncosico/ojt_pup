<?php
namespace Tests\Unit;

use App\Models\{AttendanceLog, Company, Report, Trainee, User};
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Unit tests on the models: no HTTP and no database queries. They check the mass-assignment whitelists and casts. */
class ModelMassAssignmentTest extends TestCase
{
    public function test_attendance_hours_cannot_be_mass_assigned(): void
    {
        // `hours` is computed only by the PostgreSQL trigger, so users must never be able to set it.
        $this->assertNotContains('hours', (new AttendanceLog)->getFillable());
    }

    public function test_primary_keys_and_timestamps_are_never_fillable(): void
    {
        foreach ([User::class, Company::class, Trainee::class, AttendanceLog::class, Report::class] as $class) {
            $fillable = (new $class)->getFillable();
            foreach (['id', 'created_at', 'updated_at'] as $column) {
                $this->assertNotContains($column, $fillable, "$class must not allow mass assignment of $column");
            }
        }
    }

    public function test_unknown_attributes_are_silently_dropped(): void
    {
        $user = new User(['name' => 'Ana', 'is_admin' => true, 'email_verified_at' => '2026-01-01']);

        $this->assertSame('Ana', $user->name);
        $this->assertArrayNotHasKey('is_admin', $user->getAttributes());
        $this->assertArrayNotHasKey('email_verified_at', $user->getAttributes());
    }

    public function test_user_password_and_remember_token_are_hidden_from_arrays(): void
    {
        $user = new User(['name' => 'Ana', 'password' => 'secret123']);

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_trainee_whitelist_contains_the_registration_fields(): void
    {
        foreach (['user_id', 'company_id', 'supervisor_id', 'student_no', 'course', 'year_level'] as $field) {
            $this->assertContains($field, (new Trainee)->getFillable());
        }
    }

    public function test_date_columns_are_cast_to_carbon(): void
    {
        $this->assertInstanceOf(Carbon::class, (new AttendanceLog(['log_date' => '2026-01-05']))->log_date);
        $this->assertInstanceOf(Carbon::class, (new Report(['report_date' => '2026-01-05']))->report_date);
    }

    public function test_display_name_prefers_nickname_over_name(): void
    {
        $this->assertSame('Ana', (new User(['name' => 'Ana Reyes', 'nickname' => 'Ana']))->display_name);
        $this->assertSame('Ana Reyes', (new User(['name' => 'Ana Reyes']))->display_name);
    }
}
