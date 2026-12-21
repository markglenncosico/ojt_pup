<?php
namespace Tests\Concerns;

use App\Models\{AttendanceLog, Company, CoordinatorProfile, Report, SupervisorProfile, Trainee, User};

/** Small helpers that build test records through Eloquent (no factories needed). */
trait MakesOjtData
{
    protected int $seq = 0;

    protected function makeCompany(?string $name = null): Company
    {
        return Company::create(['name' => $name ?? 'Company '.++$this->seq, 'address' => 'Manila']);
    }

    protected function makeUser(string $role, array $over = []): User
    {
        $n = ++$this->seq;
        return User::create($over + [
            'name' => ucfirst($role)." $n", 'email' => "$role$n@test.local", 'password' => 'password', 'role' => $role,
        ]);
    }

    protected function makeCoordinator(): User
    {
        $u = $this->makeUser('coordinator');
        CoordinatorProfile::create(['user_id' => $u->id, 'employee_no' => 'EMP-'.$u->id, 'department' => 'CCS']);
        return $u;
    }

    protected function makeSupervisor(?Company $company = null): User
    {
        $company ??= $this->makeCompany();
        $u = $this->makeUser('supervisor');
        SupervisorProfile::create(['user_id' => $u->id, 'company_id' => $company->id, 'position' => 'Manager', 'contact_no' => '0917000000']);
        return $u;
    }

    protected function makeStudent(?User $supervisor = null, array $userOver = []): User
    {
        $supervisor ??= $this->makeSupervisor();
        $u = $this->makeUser('student', $userOver);
        Trainee::create([
            'user_id' => $u->id, 'company_id' => $supervisor->supervisorProfile->company_id, 'supervisor_id' => $supervisor->id,
            'student_no' => '2026-'.str_pad((string) $u->id, 4, '0', STR_PAD_LEFT), 'course' => 'BSIT', 'year_level' => 3,
        ]);
        return $u->fresh();
    }

    protected function makeLog(User $student, array $over = []): AttendanceLog
    {
        return AttendanceLog::create($over + [
            'trainee_id' => $student->trainee->id, 'log_date' => today()->subDay(), 'time_in' => '08:00:00', 'time_out' => '17:00:00',
        ]);
    }

    protected function makeReport(User $student, array $over = []): Report
    {
        return Report::create($over + [
            'trainee_id' => $student->trainee->id, 'report_date' => today()->subDay(), 'tasks' => 'Worked on database scripts and testing.',
        ]);
    }
}
