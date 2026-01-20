@extends('layouts.app')

@section('content')
<h2>Edit Data Guru: {{ $guru->nama }}</h2>
<hr>

{{-- Aksi form diarahkan ke route update dengan ID $guru --}}
<form action="{{ route('guru.update', $guru->id_guru) }}" method="POST">
    @csrf
    @method('PUT') 

    <div class="mb-3">
        <label for="nip" class="form-label">NIP</label>
        <input 
            type="text" 
            name="nip" 
            class="form-control" 
            required 
            {{-- Mengisi nilai default --}}
            value="{{ old('nip', $guru->nip) }}"
        >
        @error('nip') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input 
            type="text" 
            name="nama" 
            class="form-control" 
            required 
            value="{{ old('nama', $guru->nama) }}"
        >
    </div>
    
    <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
            {{-- Mengatur opsi yang sesuai dengan data lama --}}
            <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
            <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ old('alamat', $guru->alamat) }}</textarea>
    </div>
    
    <div class="mb-3">
        <label for="no_telp" class="form-label">No. Telepon</label>
        <input 
            type="text" 
            name="no_telp" 
            class="form-control" 
            required 
            value="{{ old('no_telp', $guru->no_telp) }}"
        >
    </div>

    {{-- Kolom Foto (Jika ada fitur upload, perlu enctype dan logika file handling di Controller) --}}
    
    <button type="submit" class="btn btn-success">Update Data</button>
    <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection