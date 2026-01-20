@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0 text-dark">Laporan Rekapitulasi Bulanan</h3>
                <p class="text-muted">Pantau kehadiran siswa selama satu bulan penuh secara mendetail</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if ($tahun_pelajaran)
                    <span class="badge bg-primary fs-6 px-3 py-2 shadow-sm">
                        <i class="fas fa-graduation-cap me-2"></i> TP: {{ $tahun_pelajaran->tahun_pelajaran }}
                        ({{ $tahun_pelajaran->semester }})
                    </span>
                @endif
                <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary fw-bold shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Absensi
                </a>
            </div>
        </div>

        {{-- Form Filter Bulanan --}}
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body bg-light rounded shadow-sm">
                <form action="{{ route('rekap.index') }}" method="GET" class="row g-3 align-items-end">
                    {{-- Hidden input untuk menjaga Tahun Pelajaran Aktif --}}
                    @if ($tahun_pelajaran)
                        <input type="hidden" name="id_tahun_pelajaran" value="{{ $tahun_pelajaran->id_tp }}">
                    @endif

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select border-primary shadow-sm" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $kls)
                                <option value="{{ $kls->id_kelas }}"
                                    {{ $selectedKelasId == $kls->id_kelas ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Bulan</label>
                        <select name="bulan" class="form-select border-primary shadow-sm">
                            @foreach (range(1, 12) as $m)
                                {{-- Gunakan casting (int) untuk memastikan kecocokan tipe data --}}
                                <option value="{{ $m }}" {{ (int) $bulan == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Tahun</label>
                        <input type="number" name="tahun" class="form-control border-primary shadow-sm"
                            value="{{ $tahun }}">
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-bold shadow-sm flex-grow-1">
                                <i class="fas fa-sync-alt me-1"></i> Refresh
                            </button>
                            {{-- TOMBOL CETAK BULANAN --}}
                            @if ($selectedKelasId)
                                <button type="submit" formaction="{{ route('rekap.cetak.bulanan') }}" formtarget="_blank"
                                    class="btn btn-danger fw-bold shadow-sm">
                                    <i class="fas fa-print me-1"></i> Cetak
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($selectedKelasId && $data_rekap->isNotEmpty())
            {{-- Tombol Detail Hari Ini --}}
            <div class="mb-3">
                <a href="{{ route('absensi.harian', date('Y-m-d')) }}" class="btn btn-info fw-bold shadow-sm text-white">
                    <i class="fas fa-calendar-day me-1"></i> Lihat Detail Kehadiran Hari Ini ({{ date('d/m/Y') }})
                </a>
            </div>

            <div class="card shadow-sm mb-5 border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold text-uppercase">
                        <i class="fas fa-th-list me-2 text-warning"></i> Tabel Kehadiran:
                        {{-- Menggunakan Carbon untuk menampilkan Nama Bulan yang aman --}}
                        {{ \Carbon\Carbon::create()->month((int) $bulan)->translatedFormat('F') }} {{ $tahun }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-center align-middle mb-0"
                            style="min-width: 1200px;">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="align-middle px-3 shadow-sm"
                                        style="width: 250px; position: sticky; left: 0; background: #f8f9fa; z-index: 2;">
                                        Nama Siswa</th>
                                    <th colspan="{{ $jumlahHari }}" class="bg-white">Tanggal (Klik angka untuk detail
                                        harian)</th>
                                    <th colspan="4" class="bg-secondary text-white border-secondary">Ringkasan Total</th>
                                </tr>
                                <tr>
                                    @for ($i = 1; $i <= $jumlahHari; $i++)
                                        @php $tgl_link = sprintf('%s-%02d-%02d', $tahun, $bulan, $i); @endphp
                                        <th style="min-width: 35px; font-size: 0.75rem; background: #fff;">
                                            <a href="{{ route('absensi.harian', $tgl_link) }}"
                                                class="text-decoration-none text-primary fw-bold"
                                                title="Lihat detail tanggal {{ $i }}">
                                                {{ $i }}
                                            </a>
                                        </th>
                                    @endfor
                                    <th class="text-success fw-bold" style="background: #e8f5e9" title="Total Hadir">H</th>
                                    <th class="text-info fw-bold" style="background: #e1f5fe" title="Total Sakit">S</th>
                                    <th class="text-warning fw-bold" style="background: #fff8e1" title="Total Izin">I</th>
                                    <th class="text-danger fw-bold" style="background: #ffeeb3" title="Total Alpha">A</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data_rekap as $siswa)
                                    <tr>
                                        <td class="text-start ps-3 fw-bold bg-white shadow-sm"
                                            style="position: sticky; left: 0; z-index: 1;">
                                            {{ strtoupper($siswa->nama) }}
                                        </td>
                                        @php $h = $s = $i_count = $a = 0; @endphp
                                        @for ($d = 1; $d <= $jumlahHari; $d++)
                                            @php
                                                $tgl = sprintf('%s-%02d-%02d', $tahun, $bulan, $d);
                                                $absen = $siswa->absensi->where('tanggal', $tgl)->first();
                                                $char = '-';
                                                $color = 'text-muted opacity-25';

                                                if ($absen) {
                                                    $st = trim($absen->status);
                                                    if ($st == 'Hadir') {
                                                        $char = 'H';
                                                        $h++;
                                                        $color = 'text-success fw-bold';
                                                    } elseif ($st == 'Sakit') {
                                                        $char = 'S';
                                                        $s++;
                                                        $color = 'text-info fw-bold';
                                                    } elseif ($st == 'Izin') {
                                                        $char = 'I';
                                                        $i_count++;
                                                        $color = 'text-warning fw-bold';
                                                    } elseif ($st == 'Alpha') {
                                                        $char = 'A';
                                                        $a++;
                                                        $color = 'text-danger fw-bold';
                                                    }
                                                }
                                            @endphp
                                            <td class="{{ $color }}" style="font-size: 0.8rem; background: #fff;">
                                                {{ $char }}</td>
                                        @endfor
                                        <td class="fw-bold" style="background: #f1f8f1">{{ $h }}</td>
                                        <td class="fw-bold" style="background: #f0faff">{{ $s }}</td>
                                        <td class="fw-bold" style="background: #fffdf5">{{ $i_count }}</td>
                                        <td class="fw-bold" style="background: #fff5f5">{{ $a }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 border-top">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex gap-4 small">
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><b>H</b>:
                                    Hadir</span>
                                <span class="badge bg-info-subtle text-info border border-info-subtle"><b>S</b>:
                                    Sakit</span>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle"><b>I</b>:
                                    Izin</span>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><b>A</b>:
                                    Alpha</span>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted italic"><i class="fas fa-mouse-pointer me-1"></i> Klik angka tanggal
                                untuk melihat detail harian</small>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($selectedKelasId)
            <div class="alert alert-warning shadow-sm border-0 py-4 text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                <h5 class="fw-bold">Data Tidak Ditemukan</h5>
                Belum ada data kehadiran untuk kelas ini pada periode
                <b>{{ \Carbon\Carbon::create()->month((int) $bulan)->year((int) $tahun)->translatedFormat('F Y') }}</b>.
            </div>
        @else
            <div class="text-center py-5 border rounded bg-white shadow-sm">
                <i class="fas fa-search-location fa-4x text-light mb-3"></i>
                <h5 class="text-secondary fw-bold">Pilih Filter Laporan</h5>
                <p class="text-muted">Silakan tentukan kelas dan bulan untuk melihat riwayat kehadiran siswa.</p>
            </div>
        @endif
    </div>
@endsection
