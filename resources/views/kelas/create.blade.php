@extends('layouts.app')

@section('content')
    <h2>Tambah Kelas Baru</h2>
    <hr>

    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" required value="{{ old('nama_kelas') }}">
            @error('nama_kelas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="wali_kelas" class="form-label">Wali Kelas</label>
            <select name="wali_kelas" class="form-control" required>
                <option value="">-- Pilih Guru Wali Kelas --</option>
                @foreach ($gurus as $guru)
                    <option value="{{ $guru->id_guru }}" {{ old('wali_kelas') == $guru->id_guru ? 'selected' : '' }}>
                        {{ $guru->nip }} - {{ $guru->nama }}
                    </option>
                @endforeach
            </select>
            @error('wali_kelas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan Kelas</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
