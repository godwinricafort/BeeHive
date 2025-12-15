<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Stores the path to their uploaded ID (nullable because strict school emails won't need it)
            $table->string('id_proof_path')->nullable()->after('password');

            // Tracks if the admin has approved them (or if they auto-verified)
            $table->boolean('is_student_verified')->default(false)->after('id_proof_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
