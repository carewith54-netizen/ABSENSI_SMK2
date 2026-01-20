@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2>Data Kelas</h2>
        <a href="{{ route('kelas.cetak') }}" target="_blank" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Data
        </a>
    </div>
    <hr>

    <a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Kelas
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kelas as $kls)
                    <tr>
                        <td>{{ $kls->nama_kelas }}</td>
                        <td>{{ $kls->guruWali->nama ?? 'Belum Ditentukan' }}</td>

                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                {{ $kls->siswa_count ?? $kls->siswa->count() }} Siswa
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('kelas.edit', $kls->id_kelas) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('kelas.destroy', $kls->id_kelas) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
