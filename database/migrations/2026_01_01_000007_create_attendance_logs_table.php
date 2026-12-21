<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};

// Daily clock in / clock out. `hours` is filled by the trigger in the compute_hours migration.
return new class extends Migration {
    public function up(): void {
        Schema::create('attendance_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('trainee_id')->constrained()->cascadeOnDelete();
            $t->date('log_date'); $t->time('time_in'); $t->time('time_out')->nullable();
            $t->decimal('hours', 5, 2)->default(0);
            $t->string('status', 10)->default('pending'); $t->string('remarks')->nullable(); $t->timestamps();
            $t->unique(['trainee_id','log_date']);
            $t->index(['status','trainee_id']);   // supervisor pending queue (see explain.sql)
        });
        DB::statement("ALTER TABLE attendance_logs ADD CONSTRAINT logs_status_chk CHECK (status IN ('pending','approved','rejected'))");
    }
    public function down(): void { Schema::dropIfExists('attendance_logs'); }
};
