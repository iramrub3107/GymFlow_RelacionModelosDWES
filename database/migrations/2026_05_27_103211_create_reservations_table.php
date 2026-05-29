<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_session_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['reserved', 'attended', 'cancelled'])->default('reserved');
            $table->dateTime('reserved_at');
            $table->timestamps();

            $table->unique(['user_id', 'class_session_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); }
};
