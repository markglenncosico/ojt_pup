<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};

// Login accounts of every role. 3NF: identity here, role details in the profile tables.
return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password');
            $t->string('role', 20)->default('student');
            $t->string('nickname', 50)->nullable(); $t->string('bio', 300)->nullable(); $t->string('avatar_path')->nullable(); $t->rememberToken(); $t->timestamps();
        });
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_chk CHECK (role IN ('student','supervisor','coordinator','superadmin'))");
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
