@extends('layouts.app')

@section('content')
    <div class="py-4">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="mb-4">Data Tahun Pelajaran</h2>

                <a href="{{ route('tahun-pelajaran.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>

                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Semester</th>
                            <th class="text-center">Status</th> {{-- Kolom Baru untuk Status --}}
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tps as $item)
                            <tr>
                                <td class="text-center">{{ $item->tahun }}</td>
                                <td class="text-center">{{ $item->semester }}</td>
                                <td class="text-center">
                                    {{-- Menampilkan status aktif atau tidak --}}
                                    @if ($item->is_aktif)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary opacity-75">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Tombol Gunakan untuk mengaktifkan tahun pelajaran --}}
                                    @if (!$item->is_aktif)
                                        <form action="{{ route('tahun-pelajaran.set-active', $item->id_tp) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary fw-bold">
                                                <i class="fas fa-play me-1"></i> Gunakan
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('tahun-pelajaran.edit', $item->id_tp) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('tahun-pelajaran.destroy', $item->id_tp) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
