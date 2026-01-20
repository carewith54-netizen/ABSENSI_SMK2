@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2>Data Guru</h2>
        <a href="{{ route('guru.cetak') }}" target="_blank" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Data
        </a>
    </div>
    <hr>

    <a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Guru
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>JK</th>
                    <th>Telp</th>
                    <th>Alamat</th> {{-- Tambah kolom Alamat --}}
                    <th style="width: 15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gurus as $index => $guru)
                    <tr>
                        {{-- Menambah kolom nomor agar rapi --}}
                        <td>{{ $index + $gurus->firstItem() }}</td>
                        <td>{{ $guru->nip }}</td>
                        <td>{{ $guru->nama }}</td>
                        <td>{{ $guru->jenis_kelamin }}</td>
                        <td>{{ $guru->no_telp }}</td>
                        <td>{{ $guru->alamat ?? '-' }}</td> {{-- Tambah data Alamat --}}
                        <td>
                            <a href="{{ route('guru.edit', $guru->id_guru) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('guru.destroy', $guru->id_guru) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus data guru ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $gurus->links() }}
@endsection
