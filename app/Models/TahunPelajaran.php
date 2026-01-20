<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunPelajaran extends Model
{
    // MENGATASI ERROR: Definisikan nama tabel secara manual
    protected $table = 'tahun_pelajaran';

    // Sesuaikan primary key jika bukan 'id' (di ERD: id_tp)
    protected $primaryKey = 'id_tp';

    // PERBAIKAN: Tambahkan 'is_aktif' agar bisa diupdate oleh Controller
    protected $fillable = ['tahun', 'semester', 'is_aktif'];

    // Opsional: Memastikan is_aktif dibaca sebagai tipe data boolean (true/false)
    protected $casts = [
        'is_aktif' => 'boolean',
    ];
}
