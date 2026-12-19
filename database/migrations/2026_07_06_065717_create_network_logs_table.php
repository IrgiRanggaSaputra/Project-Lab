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
        Schema::create('log_jaringan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lokasi_id')->constrained('lokasi')->onDelete('cascade');
            $table->integer('ping_ms')->nullable();
            $table->float('download_speed')->nullable();
            $table->float('upload_speed')->nullable();
            $table->float('jitter')->default(0);
            $table->float('packet_loss')->default(0);
            $table->enum('status', ['Excellent', 'Good', 'Bad']);
            $table->enum('source', ['Auto-Ping', 'Speedtest-Agent', 'Manual'])->default('Manual');
            $table->text('keterangan')->nullable();

            // Legacy columns to prevent dashboard / views from crashing during Phase 1 transition
            $table->string('hari_group')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('hari')->nullable();
            $table->double('ping')->nullable();
            $table->double('download')->nullable();
            $table->double('upload')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_jaringan');
    }
};
