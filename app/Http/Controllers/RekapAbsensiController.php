<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekapAbsensiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil data Kelas untuk dropdown filter
        $kelas = Kelas::all();

        // 2. Tangkap filter Bulan, Tahun, dan Kelas (Gunakan session jika kelas_id kosong)
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $selectedKelasId = $request->get('kelas_id', session('last_kelas_id'));

        // 3. Hitung jumlah hari dalam bulan terpilih
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        // 4. Inisialisasi data rekap
        $data_rekap = collect();
        $tahun_pelajaran = null;

        if ($selectedKelasId) {
            // Ambil data siswa berdasarkan kelas dan relasi absensi pada bulan tersebut
            $data_rekap = Siswa::where('id_kelas', $selectedKelasId)
                ->with(['absensi' => function ($query) use ($bulan, $tahun) {
                    $query->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->with('tahunPelajaran');
                }])->get();

            // Mengambil sampel Tahun Pelajaran dari salah satu absensi di bulan tersebut
            $absensi_sampel = Absensi::whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->with('tahunPelajaran')
                ->first();

            $tahun_pelajaran = $absensi_sampel->tahunPelajaran ?? null;
        }

        // SESUAIKAN: Kirim variabel tambahan ke view rekap_absensi/index.blade.php
        return view('rekap_absensi.index', compact(
            'data_rekap',
            'kelas',
            'selectedKelasId',
            'bulan',
            'tahun',
            'jumlahHari',
            'tahun_pelajaran'
        ));
    }
}
