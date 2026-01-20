<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    protected $primaryKey = 'id_guru';

    // Disarankan menggunakan fillable agar kolom 'alamat' terdaftar secara eksplisit
    protected $fillable = [
        'nip',
        'nama',
        'jenis_kelamin',
        'alamat', // Kolom alamat yang baru ditambahkan
        'no_telp',
        'foto'
    ];

    // Relasi: Guru bisa menjadi wali untuk banyak Kelas
    public function kelasWali()
    {
        // foreign_key: wali_kelas (di tabel kelas), local_key: id_guru (di tabel guru)
        return $this->hasMany(Kelas::class, 'wali_kelas', 'id_guru');
    }
}
