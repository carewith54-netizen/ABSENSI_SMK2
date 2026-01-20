<?php

namespace App\Http\Controllers;

use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class TahunPelajaranController extends Controller
{
    public function index()
    {
        // Mengambil data terbaru untuk ditampilkan di tabel
        $tps = TahunPelajaran::latest()->get();
        return view('tahun-pelajaran.index', compact('tps'));
    }

    public function create()
    {
        return view('tahun-pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        TahunPelajaran::create($request->all());

        return redirect()->route('tahun-pelajaran.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        // Mengambil data berdasarkan id_tp
        $tp = TahunPelajaran::where('id_tp', $id)->firstOrFail();
        // Pastikan string ini sama persis dengan nama folder/file di resources/views
        return view('tahun-pelajaran.edit', compact('tp'));
    }

    public function update(Request $request, $id)
    {
        // PERBAIKAN: Cari data berdasarkan 'id_tp'
        $tp = TahunPelajaran::where('id_tp', $id)->firstOrFail();

        $request->validate([
            'tahun' => 'required|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $tp->update($request->all());

        return redirect()->route('tahun-pelajaran.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // PERBAIKAN: Hapus data berdasarkan 'id_tp'
        $tp = TahunPelajaran::where('id_tp', $id)->firstOrFail();
        $tp->delete();

        return redirect()->route('tahun-pelajaran.index')->with('success', 'Data berhasil dihapus.');
    }

    // FUNGSI BARU: Mengatur Tahun Pelajaran yang Aktif
    public function setActive($id)
    {
        // 1. Set semua is_aktif menjadi false (0)
        TahunPelajaran::query()->update(['is_aktif' => false]);

        // 2. Set id_tp yang dipilih menjadi true (1)
        $tp = TahunPelajaran::where('id_tp', $id)->firstOrFail();
        $tp->update(['is_aktif' => true]);

        return redirect()->route('tahun-pelajaran.index')->with('success', 'Tahun Pelajaran Berhasil Diaktifkan.');
    }
}
