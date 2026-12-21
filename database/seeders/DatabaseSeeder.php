<?php
namespace Database\Seeders;
use App\Models\{User,Company,Trainee,AttendanceLog,Report,SupervisorProfile,CoordinatorProfile};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $mk = fn($n,$e,$r) => User::create(['name'=>$n,'email'=>$e,'password'=>'password','role'=>$r]);
        // Developer Superadmin. Set SUPERADMIN_EMAIL / SUPERADMIN_PASSWORD in .env before deploying.
        User::create(['name'=>env('SUPERADMIN_NAME','Developer (Superadmin)'),'email'=>env('SUPERADMIN_EMAIL','superadmin@ojt.test'),
            'password'=>env('SUPERADMIN_PASSWORD','password'),'role'=>'superadmin']);
        if (!env('SUPERADMIN_PASSWORD')) $this->command?->warn('Superadmin uses the default password "password". Change it in .env before deploying.');
        $coord = $mk('Dr. Elena Rostova','coordinator@ojt.test','coordinator');
        CoordinatorProfile::create(['user_id'=>$coord->id,'employee_no'=>'EMP-001','department'=>'College of Computer Studies']);
        $tech = Company::create(['name'=>'TechCorp Solutions Inc.','address'=>'Makati City','created_by'=>$coord->id]);
        Company::create(['name'=>'InnovateTech','address'=>'Taguig City','created_by'=>$coord->id]);
        $sup = $mk('Mr. Roberto Gomez','supervisor@ojt.test','supervisor');
        SupervisorProfile::create(['user_id'=>$sup->id,'company_id'=>$tech->id,'position'=>'IT Manager','contact_no'=>'09171234567']);
        $inn = Company::where('name','InnovateTech')->first();
        $sup2 = $mk('Ms. Sarah Lim','supervisor2@ojt.test','supervisor');
        SupervisorProfile::create(['user_id'=>$sup2->id,'company_id'=>$inn->id,'position'=>'Engineering Lead','contact_no'=>'09181234567']);
        $a = Trainee::create(['user_id'=>$mk('Angelica Reyes','student2@ojt.test','student')->id,'company_id'=>$inn->id,'supervisor_id'=>$sup2->id,'student_no'=>'2023-0003','course'=>'BSIS','year_level'=>3]);
        foreach ([['Maria Clara Santos','student@ojt.test','2023-0001','BSIT'],['Juan Dela Cruz','juan@ojt.test','2023-0002','BSCS']] as [$n,$e,$no,$c]) {
            $t = Trainee::create(['user_id'=>$mk($n,$e,'student')->id,'company_id'=>$tech->id,'supervisor_id'=>$sup->id,'student_no'=>$no,'course'=>$c,'year_level'=>4]);
            for ($i=1;$i<=5;$i++) AttendanceLog::create(['trainee_id'=>$t->id,'log_date'=>today()->subDays($i+1),'time_in'=>'08:00','time_out'=>'17:00','status'=>'approved']);
            AttendanceLog::create(['trainee_id'=>$t->id,'log_date'=>today()->subDay(),'time_in'=>'08:00','time_out'=>'17:00']);
            Report::create(['trainee_id'=>$t->id,'report_date'=>today()->subDay(),'tasks'=>'Database migration scripts and UI testing.']);
        }
    }
}
