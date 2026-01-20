@extends('layouts.app')

@section('content')
    <h2>Edit Data Kelas: {{ $kela->nama_kelas }}</h2>
    <hr>

    {{-- Form diarahkan ke route update dengan ID $kela --}}
    <form action="{{ route('kelas.update', $kela->id_kelas) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" required {{-- Mengisi nilai default --}}
                value="{{ old('nama_kelas', $kela->nama_kelas) }}">
            @error('nama_kelas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="wali_kelas" class="form-label">Wali Kelas</label>
            <select name="wali_kelas" class="form-control" required>
                <option value="">-- Pilih Guru Wali Kelas --</option>
                @foreach ($gurus as $guru)
                    <option value="{{ $guru->id_guru }}" {{-- Logika default untuk Wali Kelas --}}
                        {{ old('wali_kelas', $kela->wali_kelas) == $guru->id_guru ? 'selected' : '' }}>
                        {{ $guru->nip }} - {{ $guru->nama }}
                    </option>
                @endforeach
            </select>
            @error('wali_kelas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Update Data</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
