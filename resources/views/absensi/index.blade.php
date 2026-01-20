@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Pencatatan Absensi Harian</h3>
                <p class="text-muted">Kelola kehadiran siswa dengan mudah dan cepat</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                {{-- Tombol Pintas ke Rekap Bulanan --}}
                <a href="{{ route('rekap.index') }}" class="btn btn-outline-primary fw-bold shadow-sm">
                    <i class="fas fa-file-medical-alt me-1"></i> Lihat Rekap Bulanan
                </a>
                <span class="badge bg-dark fs-6 px-3 py-2 shadow-sm">
                    <i class="fas fa-calendar-day me-2"></i> {{ \Carbon\Carbon::today()->format('d F Y') }}
                </span>
            </div>
        </div>

        {{-- Form Filter --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body bg-light rounded shadow-sm">
                <form action="{{ route('absensi.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Tahun Pelajaran & Semester</label>
                            <select name="id_tahun_pelajaran" class="form-select border-primary shadow-sm" required>
                                <option value="">-- Pilih Tahun/Semester --</option>
                                @foreach ($tahunPelajarans as $tp)
                                    <option value="{{ $tp->id_tp }}"
                                        {{ $selectedTahunId == $tp->id_tp ? 'selected' : '' }}>
                                        {{ $tp->tahun }} - {{ $tp->semester }}
                                        {{ $tp->is_aktif ? '(AKTIF)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($tpAktif)
                                <small class="text-success fw-bold mt-1 d-block" style="font-size: 0.75rem;">
                                    <i class="fas fa-info-circle"></i> Otomatis memilih Tahun Pelajaran Aktif
                                </small>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Kelas</label>
                            <select name="kelas_id" class="form-select border-primary shadow-sm" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $kls)
                                    <option value="{{ $kls->id_kelas }}"
                                        {{ (string) $selectedKelasId == (string) $kls->id_kelas ? 'selected' : '' }}>
                                        {{ $kls->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            @if (session('last_kelas_id') && !request('kelas_id'))
                                <small class="text-muted mt-1 d-block" style="font-size: 0.7rem;">
                                    * Menampilkan kelas terakhir yang dibuka
                                </small>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                                <i class="fas fa-users me-1"></i> Tampilkan Siswa
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($selectedKelasId)
            @if ($dataAbsensi->isNotEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Daftar Siswa</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th style="width: 5%">No</th>
                                        <th style="width: 10%">NIS</th>
                                        <th class="text-start" style="width: 25%">Nama Lengkap</th>
                                        <th style="width: 15%">Status</th>
                                        <th style="width: 25%">Keterangan</th>
                                        <th style="width: 20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dataAbsensi as $siswa)
                                        @php
                                            $absenSiswa = $siswa->absensi->first();
                                        @endphp
                                        <tr class="text-center">
                                            <td>{{ $loop->iteration }}</td>
                                            <td><code class="text-dark">{{ $siswa->nis }}</code></td>
                                            <td class="fw-bold text-start text-uppercase">{{ $siswa->nama }}</td>
                                            <td>
                                                @if ($absenSiswa)
                                                    @php
                                                        $status = trim($absenSiswa->status);
                                                        $badgeColor =
                                                            [
                                                                'Hadir' => 'bg-success',
                                                                'Sakit' => 'bg-info',
                                                                'Izin' => 'bg-warning text-dark',
                                                                'Alpha' => 'bg-danger',
                                                            ][$status] ?? 'bg-secondary';
                                                    @endphp
                                                    <span class="badge {{ $badgeColor }} px-3 py-2 shadow-sm">
                                                        {{ $status }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border px-3 py-2">Belum
                                                        Diabsen</span>
                                                @endif
                                            </td>
                                            <td class="text-muted text-start ps-4">
                                                <small>{{ $absenSiswa && $absenSiswa->keterangan ? $absenSiswa->keterangan : '-' }}</small>
                                            </td>
                                            <td>
                                                @if ($absenSiswa)
                                                    {{-- Tombol Edit (Hanya jika sudah absen) --}}
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary px-3 fw-bold rounded-pill"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $absenSiswa->id_absen }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </button>

                                                    {{-- Modal Edit per Siswa --}}
                                                    <div class="modal fade" id="editModal{{ $absenSiswa->id_absen }}"
                                                        tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <form
                                                                action="{{ route('absensi.update', $absenSiswa->id_absen) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-content text-start shadow border-0">
                                                                    <div class="modal-header bg-primary text-white">
                                                                        <h5 class="modal-title fw-bold"><i
                                                                                class="fas fa-user-edit me-2"></i>Update
                                                                            Absensi</h5>
                                                                        <button type="button"
                                                                            class="btn-close btn-close-white"
                                                                            data-bs-dismiss="modal"></button>
                                                                    </div>
                                                                    <div class="modal-body py-4">
                                                                        <div class="text-center mb-4">
                                                                            <p class="text-muted mb-1 small text-uppercase">
                                                                                Siswa:</p>
                                                                            <h4 class="fw-bold text-primary text-uppercase">
                                                                                {{ $siswa->nama }}</h4>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Status
                                                                                Kehadiran</label>
                                                                            <select name="status"
                                                                                class="form-select border-primary shadow-sm"
                                                                                required>
                                                                                <option value="Hadir"
                                                                                    {{ $absenSiswa->status == 'Hadir' ? 'selected' : '' }}>
                                                                                    Hadir</option>
                                                                                <option value="Sakit"
                                                                                    {{ $absenSiswa->status == 'Sakit' ? 'selected' : '' }}>
                                                                                    Sakit</option>
                                                                                <option value="Izin"
                                                                                    {{ $absenSiswa->status == 'Izin' ? 'selected' : '' }}>
                                                                                    Izin</option>
                                                                                <option value="Alpha"
                                                                                    {{ $absenSiswa->status == 'Alpha' ? 'selected' : '' }}>
                                                                                    Alpha</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="mb-0">
                                                                            <label
                                                                                class="form-label fw-bold">Keterangan</label>
                                                                            <textarea name="keterangan" class="form-control" rows="2">{{ $absenSiswa->keterangan }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer bg-light">
                                                                        <button type="button"
                                                                            class="btn btn-secondary shadow-sm"
                                                                            data-bs-dismiss="modal">Batal</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary px-4 fw-bold shadow-sm">Simpan
                                                                            Perubahan</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    {{-- Tombol Absen Baru --}}
                                                    <button type="button"
                                                        class="btn btn-sm btn-success px-4 fw-bold shadow-sm rounded-pill"
                                                        data-bs-toggle="modal" data-bs-target="#absenModal"
                                                        data-id="{{ trim($siswa->id_siswa) }}"
                                                        data-nama="{{ $siswa->nama }}">
                                                        <i class="fas fa-plus me-1"></i> Absen
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center shadow-sm border-0">
                    <i class="fas fa-exclamation-triangle me-2"></i> Data siswa tidak ditemukan untuk kelas ini.
                </div>
            @endif
        @else
            <div class="text-center py-5 border rounded bg-white shadow-sm">
                <i class="fas fa-filter fa-4x text-light mb-3"></i>
                <h5 class="text-secondary">Silakan Pilih Filter</h5>
                <p class="text-muted">Pilih Tahun Pelajaran dan Kelas untuk mulai melakukan absensi hari ini.</p>
            </div>
        @endif
    </div>

    {{-- Modal Absen Baru --}}
    <div class="modal fade" id="absenModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('absensi.store') }}" method="POST">
                @csrf
                <div class="modal-content shadow border-0">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold"><i class="fas fa-user-check me-2"></i>Catat Absensi</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="text-center mb-4">
                            <p class="text-muted mb-1 small text-uppercase">Siswa:</p>
                            <h4 id="m_nama" class="fw-bold text-success text-uppercase"></h4>
                        </div>

                        <input type="hidden" name="id_siswa" id="m_id">
                        <input type="hidden" name="id_tahun_pelajaran" value="{{ $selectedTahunId }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Status Kehadiran</label>
                            <select name="status" class="form-select border-success shadow-sm" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpha">Alpha</option>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2"
                                placeholder="Contoh: Sakit demam, Izin acara keluarga..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">Simpan Absensi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var absenModal = document.getElementById('absenModal');
            if (absenModal) {
                absenModal.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;
                    var idSiswa = button.getAttribute('data-id');
                    var namaSiswa = button.getAttribute('data-nama');

                    document.getElementById('m_nama').innerText = namaSiswa;
                    document.getElementById('m_id').value = idSiswa;
                });
            }
        });
    </script>
@endpush
