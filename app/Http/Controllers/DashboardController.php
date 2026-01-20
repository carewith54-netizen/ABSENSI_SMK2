<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Pesan "Anda berhasil login sebagai ADMIN" sesuai gambar
        session()->now('success', 'Anda berhasil login sebagai ADMIN');
        return view('dashboard');
    }
}
