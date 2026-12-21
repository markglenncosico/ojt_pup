<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Partner companies, added by the school coordinator.
return new class extends Migration {
    public function up(): void {
        Schema::create('companies', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('address')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // coordinator who added it
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('companies'); }
};
