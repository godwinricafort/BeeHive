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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('org');      // NEW: Organization Name
            $table->string('amount');
            $table->string('deadline');
            $table->string('study');    // NEW: Field of Study (e.g. "BS Computer Science")
            $table->decimal('gwa', 3, 2); // NEW: GWA (e.g. 1.75)
            $table->text('description')->nullable(); // Made optional just in case
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
