<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Daily accomplishment reports.
return new class extends Migration {
    public function up(): void {
        Schema::create('reports', function (Blueprint $t) {
            $t->id(); $t->foreignId('trainee_id')->constrained()->cascadeOnDelete();
            $t->date('report_date'); $t->text('tasks');
            $t->string('status', 10)->default('pending'); $t->string('feedback')->nullable(); $t->timestamps();
            $t->unique(['trainee_id','report_date']);   // one report per day
        });
    }
    public function down(): void { Schema::dropIfExists('reports'); }
};
