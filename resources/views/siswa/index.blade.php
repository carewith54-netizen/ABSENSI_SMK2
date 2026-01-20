@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Data Siswa</h3>
                <span class="text-muted small">Manajemen data seluruh siswa</span>
            </div>
            {{-- Pembungkus Tombol disusun vertikal ke bawah --}}
            <div class="d-flex flex-column gap-2 text-end">
                <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Siswa
                </a>
                {{-- Tombol Cetak diletakkan di bawah tombol Tambah Siswa --}}
                <a href="{{ route('siswa.cetak', request()->all()) }}" target="_blank"
                    class="btn btn-success rounded-pill px-4 shadow-sm btn-sm">
                    <i class="fas fa-print me-2"></i> Cetak Data Siswa
                </a>
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('siswa.index') }}"
                    class="btn {{ !request('kelas') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 shadow-sm">
                    Semua Kelas
                </a>

                @foreach ($data_kelas as $kls)
                    <a href="{{ route('siswa.index', ['kelas' => $kls->id_kelas, 'search' => request('search')]) }}"
                        class="btn {{ request('kelas') == $kls->id_kelas ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 shadow-sm">
                        {{ $kls->nama_kelas }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-secondary">
                    @if (request('kelas'))
                        Daftar Siswa Kelas {{ $data_siswa->first()->nama_kelas ?? '' }}
                    @else
                        Daftar Siswa
                    @endif
                </h5>

                <form action="{{ route('siswa.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
                    @if (request('kelas'))
                        <input type="hidden" name="kelas" value="{{ request('kelas') }}">
                    @endif
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control bg-light border-start-0 rounded-end-pill"
                            placeholder="Cari nama siswa..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="width: 100%;">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="px-4 py-3 text-uppercase small fw-bold" style="width: 5%">No</th>
                                <th class="py-3 text-uppercase small fw-bold" style="width: 10%">NIS</th>
                                <th class="py-3 text-uppercase small fw-bold" style="width: 20%">Nama Lengkap</th>
                                <th class="py-3 text-uppercase small fw-bold text-center" style="width: 10%">L/P</th>
                                <th class="py-3 text-uppercase small fw-bold" style="width: 10%">Kelas</th>
                                <th class="py-3 text-uppercase small fw-bold" style="width: 25%">Alamat</th>
                                {{-- Tambah Kolom Alamat --}}
                                <th class="px-4 py-3 text-uppercase small fw-bold text-end" style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_siswa as $index => $siswa)
                                <tr>
                                    <td class="px-4 fw-bold text-muted">{{ $index + $data_siswa->firstItem() }}</td>
                                    <td class="fw-bold text-primary">#{{ $siswa->nis }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial me-3 bg-light text-dark fw-bold rounded-circle d-flex align-items-center justify-content-center border"
                                                style="width: 40px; height: 40px;">
                                                {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark">{{ $siswa->nama }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if ($siswa->jenis_kelamin == 'L')
                                            <span class="badge bg-blue-soft text-primary rounded-pill px-3">
                                                <i class="fas fa-mars me-1"></i> Laki-laki
                                            </span>
                                        @else
                                            <span class="badge bg-pink-soft text-danger rounded-pill px-3">
                                                <i class="fas fa-venus me-1"></i> Perempuan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-2">
                                            <i class="fas fa-chalkboard me-1 text-warning"></i>
                                            {{ $siswa->nama_kelas ?? $siswa->kelas->nama_kelas }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $siswa->alamat ?? '-' }}</small> {{-- Tampilkan Data Alamat --}}
                                    </td>
                                    <td class="px-4 text-end">
                                        <div class="btn-group">
                                            <a href="{{ route('siswa.edit', $siswa->id_siswa) }}"
                                                class="btn btn-sm btn-outline-warning rounded-start" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('siswa.destroy', $siswa->id_siswa) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-end"
                                                    title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5"> {{-- Colspan diubah ke 7 --}}
                                        <div class="text-muted">
                                            <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                                            <p class="mb-0 fw-bold">Belum ada data siswa.</p>
                                            <small>Silakan tambahkan data siswa baru.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-top-0 py-3">
                <div class="d-flex justify-content-end">
                    {{ $data_siswa->appends(request()->all())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-blue-soft {
            background-color: #e7f1ff;
        }

        .bg-pink-soft {
            background-color: #ffe7ee;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.005);
            transition: all 0.2s ease-in-out;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            z-index: 10;
            position: relative;
        }

        .avatar-initial {
            font-size: 1.1rem;
        }
    </style>
@endsection
