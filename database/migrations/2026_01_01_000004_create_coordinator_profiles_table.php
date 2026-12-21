<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Extra details of a school coordinator (one per user).
return new class extends Migration {
    public function up(): void {
        Schema::create('coordinator_profiles', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('employee_no', 30)->unique(); $t->string('department'); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('coordinator_profiles'); }
};
