<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahkan ini jika menggunakan factory
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'alamat',
        'id_kelas',
        'foto'
    ];

    // Relasi ke tabel Absensi
    public function absensi()
    {
        // Parameter: (NamaModel, foreign_key_di_tabel_absensi, local_key_di_tabel_siswa)
        return $this->hasMany(Absensi::class, 'id_siswa', 'id_siswa');
    }

    // Relasi ke tabel Kelas
    public function kelas()
    {
        // Parameter: (NamaModel, foreign_key_di_tabel_siswa, owner_key_di_tabel_kelas)
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
