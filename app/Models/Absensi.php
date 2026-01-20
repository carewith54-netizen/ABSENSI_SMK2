<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $primaryKey = 'id_absen';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_siswa',
        'id_tp', // SUDAH BENAR: Pastikan kolom ini ada di tabel 'absensi' phpMyAdmin
        'tanggal',
        'jam',
        'status',
        'keterangan',
        'id_admin',
    ];

    /**
     * RELASI KE TABEL LAIN
     * Ini PENTING agar di Rekap Absensi kita bisa memanggil nama siswa: $data->siswa->nama
     */

    // Relasi: Absensi dimiliki oleh satu Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    // Relasi: Absensi dicatat oleh satu Admin (jika ada)
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    /**
     * TAMBAHAN RELASI KE TAHUN PELAJARAN
     * Agar data rekap bisa menampilkan informasi Tahun Pelajaran dari kolom id_tp
     */
    public function tahunPelajaran()
    {
        return $this->belongsTo(TahunPelajaran::class, 'id_tp', 'id_tp');
    }
}
