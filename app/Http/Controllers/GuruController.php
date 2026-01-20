<?php
// app/Http/Controllers/GuruController.php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GuruController extends Controller
{
    // READ: Menampilkan daftar Guru
    public function index()
    {
        // Menggunakan paginate agar sesuai dengan tampilan index.blade.php Anda
        $gurus = Guru::latest()->paginate(10);
        return view('guru.index', compact('gurus'));
    }

    // FUNGSI CETAK: Menghasilkan data untuk laporan print
    public function cetak()
    {
        // Mengambil semua data tanpa pagination agar tercetak semua
        $data_guru = Guru::orderBy('nama', 'asc')->get();

        // Mengarahkan ke view guru.print
        return view('guru.print', compact('data_guru'));
    }

    // CREATE: Menampilkan form tambah Guru
    public function create()
    {
        return view('guru.create');
    }

    // STORE: Menyimpan data Guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nip'           => 'required|unique:guru,nip|max:30',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required', // Menambahkan validasi alamat
            'no_telp'       => 'required|max:20',
        ]);

        Guru::create($request->all());
        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form edit Guru
    public function edit($id)
    {
        // Mengambil data berdasarkan id_guru
        $guru = Guru::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    // UPDATE: Memperbarui data Guru
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip'           => 'required|max:30|unique:guru,nip,' . $guru->id_guru . ',id_guru',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required', // Menambahkan validasi alamat
            'no_telp'       => 'required|max:20',
        ]);

        $guru->update($request->all());
        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil diperbarui.');
    }

    // DELETE: Menghapus data Guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        // PENTING: Perlu dicek apakah guru ini adalah Wali Kelas sebelum dihapus
        if ($guru->kelasWali()->count() > 0) {
            return redirect()->route('guru.index')->with('error', 'Gagal dihapus! Guru ini masih menjabat sebagai Wali Kelas.');
        }

        $guru->delete();
        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil dihapus.');
    }
}
