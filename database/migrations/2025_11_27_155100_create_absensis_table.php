<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('absensi', function (Blueprint $table) {
            // Primary Key Absensi
            $table->id('id_absen');

            // Kolom Data Absensi
            $table->date('tanggal');
            $table->time('jam');
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alpha']);
            $table->text('keterangan')->nullable();

            // === DEFINISI KOLOM FOREIGN KEY (Hanya Didefinisikan SATU KALI) ===

            // id_siswa: Asumsi ini menggunakan BigInt ID standar
            $table->unsignedBigInteger('id_siswa');

            // id_admin: HARUS UUID (char 36) agar cocok dengan tabel 'admin'
            $table->uuid('id_admin')->nullable(false);

            // === PEMBUATAN FOREIGN KEY (Dilakukan di baris terpisah) ===

            // Foreign Key ke tabel 'siswa'
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')
                ->onUpdate('cascade')->onDelete('cascade');

            // Foreign Key ke tabel 'admin' (Petugas)
            $table->foreign('id_admin')->references('id_admin')->on('admin')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
