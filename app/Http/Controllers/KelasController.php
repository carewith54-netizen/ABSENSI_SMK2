<?php
// app/Http/Controllers/KelasController.php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru; // Diperlukan untuk dropdown Wali Kelas
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KelasController extends Controller
{
    // 1. Menampilkan daftar Kelas
    public function index()
    {
        // Ambil data Kelas dan relasi Guru Wali Kelas (NIP/Nama)
        $kelas = Kelas::with('guruWali')->withCount('siswa')->get();
        return view('kelas.index', compact('kelas'));
    }

    // FUNGSI CETAK: Menghasilkan data untuk laporan print
    public function cetak()
    {
        // Mengambil data kelas lengkap dengan wali kelas dan jumlah siswa untuk laporan
        $data_kelas = Kelas::with('guruWali')->withCount('siswa')->get();

        // Mengarahkan ke view kelas.print sesuai format yang profesional
        return view('kelas.print', compact('data_kelas'));
    }

    // 2. Menampilkan form tambah Kelas
    public function create()
    {
        // Ambil semua Guru untuk dropdown Wali Kelas
        $gurus = Guru::all();
        return view('kelas.create', compact('gurus'));
    }

    // 3. Menyimpan data Kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:50|unique:kelas,nama_kelas',
            'wali_kelas' => 'required|exists:guru,id_guru',
        ]);

        Kelas::create($request->all());
        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil ditambahkan.');
    }

    // 4. Menampilkan form edit Kelas
    public function edit(Kelas $kela)
    {
        // Ambil semua Guru untuk dropdown Wali Kelas
        $gurus = Guru::all();
        // Variabel yang digunakan di view adalah $kela (sesuai penamaan Eloquent)
        return view('kelas.edit', compact('kela', 'gurus'));
    }

    // 5. Memperbarui data Kelas
    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            // Pastikan unique diabaikan untuk data yang sedang diedit
            'nama_kelas' => 'required|max:50|unique:kelas,nama_kelas,' . $kela->id_kelas . ',id_kelas',
            'wali_kelas' => 'required|exists:guru,id_guru',
        ]);

        $kela->update($request->all());
        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil diperbarui.');
    }

    // 6. Menghapus data Kelas
    public function destroy(Kelas $kela)
    {
        // Pengecekan relasi yang lebih aman
        if ($kela->siswa()->count() > 0) {
            return redirect()->route('kelas.index')->with('error', 'Gagal dihapus! Masih ada Siswa yang terdaftar di kelas ini.');
        }

        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil dihapus.');
    }
}
