<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();

        // 1. MENCARI TAHUN PELAJARAN YANG AKTIF
        $tpAktif = TahunPelajaran::where('is_aktif', true)->first();

        // 2. LOGIKA MENGINGAT KELAS (SESSION)
        if ($request->has('kelas_id')) {
            session(['last_kelas_id' => $request->kelas_id]);
        }

        $selectedKelasId = $request->get('kelas_id', session('last_kelas_id'));

        // 3. LOGIKA TAHUN PELAJARAN
        $selectedTahunId = $request->get('id_tahun_pelajaran', $tpAktif->id_tp ?? null);

        $dataAbsensi = collect();
        $tanggalHariIni = Carbon::today()->toDateString();

        if ($selectedKelasId && $selectedTahunId) {
            $dataAbsensi = Siswa::where('id_kelas', $selectedKelasId)
                ->with(['absensi' => function ($query) use ($tanggalHariIni, $selectedTahunId) {
                    $query->where('tanggal', $tanggalHariIni)
                        ->where('id_tp', $selectedTahunId);
                }])
                ->get();
        }

        return view('absensi.index', compact(
            'kelas',
            'tahunPelajarans',
            'dataAbsensi',
            'selectedKelasId',
            'selectedTahunId',
            'tpAktif'
        ));
    }

    /**
     * Menampilkan detail rekap per tanggal
     */
    public function harian($tanggal)
    {
        try {
            $date = Carbon::parse($tanggal)->toDateString();
        } catch (\Exception $e) {
            return redirect()->route('rekap.index')->with('error', 'Format tanggal tidak valid.');
        }

        // Ambil data absensi beserta relasi siswa dan kelasnya
        $data_absensi = Absensi::with(['siswa', 'siswa.kelas'])
            ->where('tanggal', $date)
            ->orderBy('id_siswa', 'asc')
            ->get();

        return view('absensi.harian', compact('data_absensi', 'tanggal'));
    }

    /**
     * Fitur Cetak Rekap Harian
     */
    public function cetakHarian($tanggal)
    {
        $data_absensi = Absensi::with(['siswa', 'siswa.kelas'])
            ->where('tanggal', $tanggal)
            ->get();

        return view('absensi.cetak_harian', compact('data_absensi', 'tanggal'));
    }

    /**
     * Fitur Cetak Rekap Bulanan
     */
    public function cetakBulanan(Request $request)
    {
        $selectedKelasId = $request->kelas_id;
        // Tambahkan (int) untuk memaksa string menjadi angka
        $selectedBulan = (int) $request->get('bulan', date('m'));
        $selectedTahun = (int) $request->get('tahun', date('Y'));
        $selectedTahunId = $request->id_tahun_pelajaran;

        $kelas = Kelas::findOrFail($selectedKelasId);

        $dataAbsensi = Siswa::where('id_kelas', $selectedKelasId)
            ->with(['absensi' => function ($query) use ($selectedBulan, $selectedTahun, $selectedTahunId) {
                $query->whereMonth('tanggal', $selectedBulan)
                    ->whereYear('tanggal', $selectedTahun)
                    ->where('id_tp', $selectedTahunId);
            }])->get();

        return view('absensi.cetak_bulanan', compact('dataAbsensi', 'kelas', 'selectedBulan', 'selectedTahun'));
    }

    /**
     * PERBAIKAN: Menyesuaikan parameter ID dengan id_absen
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Menggunakan primary key id_absen sesuai model
        $absensi = Absensi::findOrFail($id);

        $absensi->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
            'jam'        => Carbon::now()->toTimeString(),
            'id_admin'   => Auth::user()->id_admin ?? Auth::id(),
        ]);

        return back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_tahun_pelajaran' => 'required',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $tanggal = Carbon::today()->toDateString();

        // Cek duplikasi
        $existingAbsen = Absensi::where('id_siswa', $request->id_siswa)
            ->where('tanggal', $tanggal)
            ->where('id_tp', $request->id_tahun_pelajaran)
            ->first();

        if ($existingAbsen) {
            return back()->with('error', 'Siswa sudah diabsen hari ini.');
        }

        Absensi::create([
            'id_siswa'   => $request->id_siswa,
            'id_tp'      => $request->id_tahun_pelajaran,
            'tanggal'    => $tanggal,
            'jam'        => Carbon::now()->toTimeString(),
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
            'id_admin'   => Auth::user()->id_admin ?? Auth::id(),
        ]);

        return back()->with('success', 'Absensi berhasil dicatat.');
    }
}
