<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Extra details of a company supervisor (one per user).
return new class extends Migration {
    public function up(): void {
        Schema::create('supervisor_profiles', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('company_id')->index()->constrained()->restrictOnDelete();
            $t->string('position'); $t->string('contact_no', 30); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('supervisor_profiles'); }
};
