<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('checkable'); // Crea checkable_id y checkable_type
            $table->dateTime('registered_at');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('check_ins'); }
};
