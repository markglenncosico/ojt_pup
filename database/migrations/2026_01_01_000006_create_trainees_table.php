<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Student (trainee) profile and placement: company + supervisor.
return new class extends Migration {
    public function up(): void {
        Schema::create('trainees', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('company_id')->index()->constrained()->restrictOnDelete();
            $t->foreignId('supervisor_id')->index()->nullable()->constrained('users')->nullOnDelete();
            $t->string('student_no', 30)->unique(); $t->string('course'); $t->unsignedSmallInteger('year_level');
            $t->unsignedSmallInteger('required_hours')->default(500); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('trainees'); }
};
