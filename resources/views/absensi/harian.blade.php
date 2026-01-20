@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0 text-dark">Detail Absensi Siswa</h3>
                <p class="text-muted">Periode: <span
                        class="badge bg-info text-dark">{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</span></p>
            </div>
            <div class="d-flex gap-2">
                {{-- TOMBOL CETAK HARIAN --}}
                <a href="{{ route('absensi.cetak.harian', $tanggal) }}" target="_blank" class="btn btn-danger shadow-sm">
                    <i class="fas fa-print me-1"></i> Cetak Rekap Harian
                </a>

                <a href="{{ route('rekap.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Rekap Bulanan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i> Daftar Kehadiran</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th class="text-center">Status</th>
                                <th>Keterangan</th>
                                <th class="text-center">Jam Input</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_absensi as $item)
                                <tr>
                                    <td class="ps-4">{{ $loop->iteration }}</td>
                                    <td class="fw-bold text-uppercase">
                                        {{ optional($item->siswa)->nama ?? 'Siswa Terhapus' }}
                                    </td>
                                    <td>
                                        {{ $item->siswa->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $status = trim($item->status);
                                            $badge = match ($status) {
                                                'Hadir' => 'bg-success',
                                                'Sakit' => 'bg-info text-dark',
                                                'Izin' => 'bg-warning text-dark',
                                                'Alpha' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $badge }} px-3 py-2" style="min-width: 80px;">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                    <td class="text-center text-muted small">{{ $item->jam }}</td>
                                    <td class="text-center">
                                        {{-- PERBAIKAN: Mengganti id_absensi menjadi id_absen sesuai Model --}}
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                            data-bs-toggle="modal" data-bs-target="#editAbsen{{ $item->id_absen }}">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>

                                        {{-- Modal Edit --}}
                                        <div class="modal fade" id="editAbsen{{ $item->id_absen }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title fw-bold">Update Status Kehadiran</h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    {{-- PERBAIKAN: Mengganti id_absensi menjadi id_absen --}}
                                                    <form action="{{ route('absensi.update', $item->id_absen) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body text-start p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Nama Siswa</label>
                                                                <input type="text" class="form-control bg-light"
                                                                    value="{{ optional($item->siswa)->nama }}" readonly>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Status</label>
                                                                <select name="status" class="form-select border-primary"
                                                                    required>
                                                                    <option value="Hadir"
                                                                        {{ $item->status == 'Hadir' ? 'selected' : '' }}>
                                                                        Hadir</option>
                                                                    <option value="Sakit"
                                                                        {{ $item->status == 'Sakit' ? 'selected' : '' }}>
                                                                        Sakit</option>
                                                                    <option value="Izin"
                                                                        {{ $item->status == 'Izin' ? 'selected' : '' }}>
                                                                        Izin</option>
                                                                    <option value="Alpha"
                                                                        {{ $item->status == 'Alpha' ? 'selected' : '' }}>
                                                                        Alpha</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-0">
                                                                <label class="form-label fw-bold">Keterangan</label>
                                                                <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Surat dokter, ijin keluarga, dll">{{ $item->keterangan }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary px-4">Simpan
                                                                Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-search fa-3x mb-3 d-block opacity-25"></i>
                                        Tidak ada data absensi tercatat pada tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
