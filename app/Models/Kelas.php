<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $primaryKey = 'id_kelas';
    protected $table = 'kelas';
    protected $guarded = [];

    /**
     * Relasi: Kelas belongs to Guru (sebagai Wali Kelas).
     */
    public function guruWali()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas', 'id_guru');
    }

    /**
     * Relasi: Kelas has many Siswa.
     */
    public function siswa()
    {
        // Pastikan foreign key 'id_kelas' sesuai dengan yang ada di tabel siswa Anda
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }
}
