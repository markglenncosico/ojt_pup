<?php
namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesOjtData;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase, MakesOjtData;

    public function test_student_can_submit_a_daily_report(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->post('/reports', ['report_date' => today()->toDateString(), 'tasks' => 'Built the login page and wrote tests.'])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('reports', ['trainee_id' => $student->trainee->id, 'status' => 'pending']);
    }

    public function test_submitting_twice_for_the_same_day_updates_the_same_report(): void
    {
        $student = $this->makeStudent();
        $day = today()->toDateString();

        $this->actingAs($student)->post('/reports', ['report_date' => $day, 'tasks' => 'First version of my report.']);
        $this->actingAs($student)->post('/reports', ['report_date' => $day, 'tasks' => 'Second, corrected version.']);

        $this->assertSame(1, Report::where('trainee_id', $student->trainee->id)->count());
        $this->assertSame('Second, corrected version.', Report::first()->tasks);
    }

    public function test_invalid_reports_are_rejected(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->post('/reports', ['report_date' => today()->toDateString(), 'tasks' => 'short'])
            ->assertSessionHasErrors('tasks');
        $this->actingAs($student)->post('/reports', ['report_date' => today()->addDay()->toDateString(), 'tasks' => 'A long enough description.'])
            ->assertSessionHasErrors('report_date');
        $this->actingAs($student)->post('/reports', [])->assertSessionHasErrors(['report_date', 'tasks']);

        $this->assertSame(0, Report::count());
    }

    public function test_supervisor_can_review_with_feedback(): void
    {
        $supervisor = $this->makeSupervisor();
        $report = $this->makeReport($this->makeStudent($supervisor));

        $this->actingAs($supervisor)->put("/reports/{$report->id}", ['status' => 'rejected', 'feedback' => 'Please add more detail.']);

        $this->assertSame('rejected', $report->fresh()->status);
        $this->assertSame('Please add more detail.', $report->fresh()->feedback);
    }

    public function test_review_rules(): void
    {
        $supervisor = $this->makeSupervisor();
        $report = $this->makeReport($this->makeStudent($supervisor));

        $this->actingAs($supervisor)->put("/reports/{$report->id}", ['status' => 'maybe'])->assertSessionHasErrors('status');
        $this->actingAs($supervisor)->put("/reports/{$report->id}", ['status' => 'approved', 'feedback' => str_repeat('x', 501)])
            ->assertSessionHasErrors('feedback');
    }

    public function test_other_supervisors_and_students_cannot_review(): void
    {
        $report = $this->makeReport($this->makeStudent());

        $this->actingAs($this->makeSupervisor())->put("/reports/{$report->id}", ['status' => 'approved'])->assertForbidden();
        $this->actingAs($this->makeStudent())->put("/reports/{$report->id}", ['status' => 'approved'])->assertForbidden();

        $this->assertSame('pending', $report->fresh()->status);
    }
}
