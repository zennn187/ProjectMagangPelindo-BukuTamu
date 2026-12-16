<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'receptionist', 'security'])->default('receptionist')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->where('role', 'security')->exists()) {
            throw new RuntimeException('Reassign Security accounts before rolling back the role migration.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'receptionist'])->default('receptionist')->change();
        });
    }
};
