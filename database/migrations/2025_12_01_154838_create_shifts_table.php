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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique(); // Shift name
            $table->time('start_time'); // e.g., 09:00
            $table->time('end_time');   // e.g., 18:00
            $table->integer('break_duration')->default(0); // in minutes
            $table->integer('late_grace_period')->default(0); // in minutes
            $table->integer('early_leave_grace_period')->default(0); // in minutes
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
