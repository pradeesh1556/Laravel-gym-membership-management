<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('password');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->text('address')->nullable()->after('date_of_birth');
            $table->foreignId('role_id')->nullable()->after('address')->constrained('roles')->nullOnDelete();
            $table->foreignId('active_plan_id')->nullable()->after('role_id')->constrained('plans')->nullOnDelete();
            $table->integer('remaining_sessions')->default(0)->after('active_plan_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['active_plan_id']);
            $table->dropColumn(['gender','date_of_birth','address','role_id','active_plan_id','remaining_sessions']);
        });
    }
};
