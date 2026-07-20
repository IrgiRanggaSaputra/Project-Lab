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
        Schema::create('lab_devices', function (Blueprint $table) {
            $table->id();
            $table->string('lab_name'); // e.g., "Lab 1", "Lab 2", "Lab 3"
            $table->string('device_name'); // e.g., "PC-01"
            $table->timestamps();

            // Prevent duplicate device names in the same lab
            $table->unique(['lab_name', 'device_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_devices');
    }
};
