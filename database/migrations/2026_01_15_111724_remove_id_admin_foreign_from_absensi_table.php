<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menggunakan DB statement untuk menghindari proteksi Laravel sementara
        // 1. Matikan pengecekan foreign key agar tidak error saat penghapusan
        Schema::disableForeignKeyConstraints();

        Schema::table('absensi', function (Blueprint $table) {
            // 2. Hapus foreign key (gunakan nama constraint manual jika error)
            // Jika ['id_admin'] gagal, cek nama constraint di phpMyAdmin
            $table->dropForeign(['id_admin']);
        });

        // 3. Jalankan query manual untuk mengubah kolom agar lebih aman dari "Data Truncated"
        DB::statement('ALTER TABLE absensi MODIFY id_admin BIGINT UNSIGNED NULL');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Untuk mengembalikan jika terjadi error (rollback)
            $table->foreign('id_admin')->references('id_admin')->on('admin')->onDelete('cascade');
        });
    }
};
