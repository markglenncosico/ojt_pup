<?php
namespace Tests\Feature;

use App\Models\{AttendanceLog, Company, User};
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/**
 * Proves the rules live in PostgreSQL itself (constraints, foreign keys, trigger),
 * not only in PHP. Each test ends with the one statement that must fail.
 */
class DatabaseIntegrityTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_deleting_a_user_cascades_to_profile_logs_and_reports(): void
    {
        $student = $this->makeStudent();
        $log = $this->makeLog($student);
        $report = $this->makeReport($student);
        $traineeId = $student->trainee->id;

        $student->delete();

        $this->assertDatabaseMissing('trainees', ['id' => $traineeId]);
        $this->assertDatabaseMissing('attendance_logs', ['id' => $log->id]);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_deleting_a_supervisor_keeps_the_trainee_but_clears_supervisor_id(): void
    {
        $supervisor = $this->makeSupervisor();
        $student = $this->makeStudent($supervisor);

        $supervisor->delete();

        $this->assertNull($student->trainee->fresh()->supervisor_id);   // nullOnDelete
    }

    public function test_role_check_constraint_rejects_unknown_roles(): void
    {
        $this->expectException(QueryException::class);

        User::create(['name' => 'X', 'email' => 'x@test.local', 'password' => 'password', 'role' => 'hacker']);
    }

    public function test_status_check_constraint_rejects_unknown_statuses(): void
    {
        $student = $this->makeStudent();
        $this->expectException(QueryException::class);

        $this->makeLog($student, ['status' => 'bogus']);
    }

    public function test_one_attendance_log_per_trainee_per_day(): void
    {
        $student = $this->makeStudent();
        $this->makeLog($student, ['log_date' => '2026-01-05']);
        $this->expectException(QueryException::class);

        $this->makeLog($student, ['log_date' => '2026-01-05']);
    }

    public function test_emails_are_unique(): void
    {
        $this->makeUser('student', ['email' => 'same@test.local']);
        $this->expectException(QueryException::class);

        $this->makeUser('student', ['email' => 'same@test.local']);
    }

    public function test_a_company_with_trainees_cannot_be_deleted_at_database_level(): void
    {
        $student = $this->makeStudent();
        $company = Company::find($student->trainee->company_id);
        $this->expectException(QueryException::class);   // restrictOnDelete

        $company->delete();
    }
}
