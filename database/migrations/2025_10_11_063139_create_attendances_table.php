<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('user_id');
            $table->string('status')->default('absent'); // present/absent/late
            $table->string('remark')->nullable();
            $table->timestamps();

            $table->foreign('session_id')->references('id')->on('gym_sessions')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['session_id','user_id']); // one record per user per session
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
