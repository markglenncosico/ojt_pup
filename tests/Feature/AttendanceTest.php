<?php
namespace Tests\Feature;

use App\Models\AttendanceLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

/** CRUD for core entity #2: AttendanceLog (student clocks in/out, supervisor reviews). */
class AttendanceTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_student_can_clock_in(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->post('/attendance')->assertSessionHas('ok');

        $log = AttendanceLog::where('trainee_id', $student->trainee->id)->first();
        $this->assertNotNull($log);
        $this->assertNotNull($log->time_in);
        $this->assertNull($log->time_out);
        $this->assertSame('pending', $log->status);
    }

    public function test_clocking_in_twice_on_the_same_day_creates_only_one_log(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->post('/attendance');
        $this->actingAs($student)->post('/attendance');

        $this->assertSame(1, AttendanceLog::where('trainee_id', $student->trainee->id)->count());
    }

    public function test_student_can_clock_out(): void
    {
        $student = $this->makeStudent();
        $log = AttendanceLog::create(['trainee_id' => $student->trainee->id, 'log_date' => today(), 'time_in' => '08:00:00']);

        $this->actingAs($student)->put("/attendance/{$log->id}/out")->assertSessionHas('ok');

        $this->assertNotNull($log->fresh()->time_out);
    }

    public function test_student_cannot_clock_out_someone_elses_log(): void
    {
        $owner = $this->makeStudent();
        $other = $this->makeStudent();
        $log = AttendanceLog::create(['trainee_id' => $owner->trainee->id, 'log_date' => today(), 'time_in' => '08:00:00']);

        $this->actingAs($other)->put("/attendance/{$log->id}/out")->assertForbidden();

        $this->assertNull($log->fresh()->time_out);
    }

    public function test_database_trigger_computes_hours(): void
    {
        $log = $this->makeLog($this->makeStudent(), ['time_in' => '08:00:00', 'time_out' => '17:00:00']);

        $this->assertEquals(9.00, (float) $log->fresh()->hours);

        $log->update(['time_out' => '12:30:00']);

        $this->assertEquals(4.50, (float) $log->fresh()->hours);
    }

    public function test_hours_cannot_be_set_by_mass_assignment(): void
    {
        $log = $this->makeLog($this->makeStudent(), ['hours' => 999]);

        $this->assertEquals(9.00, (float) $log->fresh()->hours);   // trigger value, not 999
    }

    public function test_supervisor_can_approve_or_reject_a_log_of_their_trainee(): void
    {
        $supervisor = $this->makeSupervisor();
        $log = $this->makeLog($this->makeStudent($supervisor));

        $this->actingAs($supervisor)->put("/attendance/{$log->id}", ['status' => 'approved']);
        $this->assertSame('approved', $log->fresh()->status);

        $this->actingAs($supervisor)->put("/attendance/{$log->id}", ['status' => 'rejected']);
        $this->assertSame('rejected', $log->fresh()->status);
    }

    public function test_review_status_must_be_approved_or_rejected(): void
    {
        $supervisor = $this->makeSupervisor();
        $log = $this->makeLog($this->makeStudent($supervisor));

        $this->actingAs($supervisor)->put("/attendance/{$log->id}", ['status' => 'hacked'])->assertSessionHasErrors('status');

        $this->assertSame('pending', $log->fresh()->status);
    }

    public function test_a_supervisor_cannot_review_another_supervisors_trainee(): void
    {
        $log = $this->makeLog($this->makeStudent());

        $this->actingAs($this->makeSupervisor())->put("/attendance/{$log->id}", ['status' => 'approved'])->assertForbidden();

        $this->assertSame('pending', $log->fresh()->status);
    }

    public function test_a_student_cannot_approve_their_own_log(): void
    {
        $student = $this->makeStudent();
        $log = $this->makeLog($student);

        $this->actingAs($student)->put("/attendance/{$log->id}", ['status' => 'approved'])->assertForbidden();
    }

    public function test_student_can_delete_their_own_pending_log(): void
    {
        $student = $this->makeStudent();
        $log = $this->makeLog($student);

        $this->actingAs($student)->delete("/attendance/{$log->id}");

        $this->assertDatabaseMissing('attendance_logs', ['id' => $log->id]);
    }

    public function test_approved_logs_and_other_students_logs_cannot_be_deleted(): void
    {
        $student = $this->makeStudent();
        $approved = $this->makeLog($student, ['status' => 'approved']);
        $foreign = $this->makeLog($this->makeStudent());

        $this->actingAs($student)->delete("/attendance/{$approved->id}")->assertForbidden();
        $this->actingAs($student)->delete("/attendance/{$foreign->id}")->assertForbidden();

        $this->assertDatabaseHas('attendance_logs', ['id' => $approved->id]);
        $this->assertDatabaseHas('attendance_logs', ['id' => $foreign->id]);
    }
}
