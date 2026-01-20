<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Admin extends Authenticatable
{
    use HasFactory, HasUuids;

    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    // === WAJIB DITAMBAHKAN KARENA PAKAI UUID ===
    public $incrementing = false;     // Matikan auto-increment integer
    protected $keyType = 'string';    // Beritahu Laravel bahwa ID adalah string
    // ===========================================

    protected $guarded = ['id_admin'];

    protected $fillable = [
        'nama',
        'username',
        'password',
        'level', // Sesuai nama kolom di database Anda
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
