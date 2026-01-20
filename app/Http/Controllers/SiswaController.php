<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SiswaController extends Controller
{
    // READ (Tampilkan daftar Siswa dengan fitur Search & Filter)
    public function index(Request $request)
    {
        // 1. Ambil semua data kelas untuk tombol filter di atas tabel
        $data_kelas = Kelas::all();

        // 2. Mulai Query dengan Join Tabel Kelas
        $query = Siswa::join('kelas', 'siswa.id_kelas', '=', 'kelas.id_kelas')
            ->select('siswa.*', 'kelas.nama_kelas');

        // 3. LOGIKA SEARCHING: Jika user mengetik di kolom pencarian
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('siswa.nama', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('siswa.nis', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // 4. LOGIKA FILTER KELAS: Jika user mengklik salah satu tombol kelas
        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('siswa.id_kelas', $request->kelas);
        }

        // 5. Pengurutan Data
        $data_siswa = $query->orderBy('kelas.nama_kelas', 'asc')
            ->orderBy('siswa.nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        // 6. Kirim data_siswa dan data_kelas ke view
        return view('siswa.index', compact('data_siswa', 'data_kelas'));
    }

    // FUNGSI CETAK
    public function cetak(Request $request)
    {
        // Gunakan logika query yang sama dengan index agar hasil filter ikut ter-cetak
        $query = Siswa::join('kelas', 'siswa.id_kelas', '=', 'kelas.id_kelas')
            ->select('siswa.*', 'kelas.nama_kelas');

        // Logika Searching untuk Cetak
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('siswa.nama', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('siswa.nis', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // Logika Filter Kelas untuk Cetak
        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('siswa.id_kelas', $request->kelas);
        }

        // Ambil semua data (tanpa pagination) untuk dicetak
        $data_siswa = $query->orderBy('kelas.nama_kelas', 'asc')
            ->orderBy('siswa.nama', 'asc')
            ->get();

        return view('siswa.print', compact('data_siswa'));
    }

    // CREATE (Tampilkan form tambah)
    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    // STORE (Simpan data baru)
    public function store(Request $request)
    {
        $request->validate([
            'nis'           => 'required|unique:siswa,nis|max:30',
            'nama'          => 'required|max:100',
            'alamat'        => 'required|max:200', // Validasi alamat sudah ada
            'jenis_kelamin' => 'required|in:L,P',
            'id_kelas'      => 'required|exists:kelas,id_kelas',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil ditambahkan!');
    }

    // EDIT (Tampilkan form edit)
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    // UPDATE (Update data)
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis'           => 'required|max:30|unique:siswa,nis,' . $siswa->id_siswa . ',id_siswa',
            'nama'          => 'required|max:100',
            'alamat'        => 'required|max:200', // Menambahkan validasi alamat agar sinkron dengan store
            'id_kelas'      => 'required|exists:kelas,id_kelas',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil diperbarui!');
    }

    // DELETE (Hapus data)
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil dihapus!');
    }
}
