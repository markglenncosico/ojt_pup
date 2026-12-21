<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Which bell notifications a user has already read.
return new class extends Migration {
    public function up(): void {
        Schema::create('notification_reads', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('notif_key', 100); $t->timestamps(); $t->unique(['user_id','notif_key']);
        });
    }
    public function down(): void { Schema::dropIfExists('notification_reads'); }
};
