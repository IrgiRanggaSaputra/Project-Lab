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
        Schema::create('piket_checks', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('hari', 20);
            $table->string('lab_name', 100);
            $table->enum('jenis_piket', ['mingguan', 'bulanan']);
            $table->json('checklist_data');
            $table->enum('status', ['Selesai', 'Perlu Tindak Lanjut'])->default('Selesai');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piket_checks');
    }
};
