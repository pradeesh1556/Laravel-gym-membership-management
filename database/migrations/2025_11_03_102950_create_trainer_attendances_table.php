<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trainer_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trainer_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['present', 'absent'])->default('absent');
            $table->timestamps();

            $table->unique(['trainer_id', 'date']); // Prevent multiple attendance for same day
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_attendances');
    }
};
