@extends('layouts.app')

@section('content')
    <h2>Edit Data Siswa: {{ $siswa->nama }}</h2>
    <hr>

    <form action="{{ route('siswa.update', $siswa->id_siswa) }}" method="POST">
        @csrf
        {{-- Ini adalah method spoofing yang diperlukan Laravel untuk UPDATE (PUT/PATCH) --}}
        @method('PUT')

        {{-- --- Input NIS --- --}}
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" required
                {{-- Mengisi nilai default: jika validasi gagal ambil dari old, jika tidak ambil dari $siswa->nis --}} value="{{ old('nis', $siswa->nis) }}">
            @error('nis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- --- Input Nama --- --}}
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $siswa->nama) }}">
        </div>

        {{-- --- Select Kelas (Foreign Key) --- --}}
        <div class="mb-3">
            <label for="id_kelas" class="form-label">Kelas</label>
            <select name="id_kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach ($kelas as $kls)
                    <option value="{{ $kls->id_kelas }}" {{-- Logika default untuk Kelas --}}
                        {{ old('id_kelas', $siswa->id_kelas) == $kls->id_kelas ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- --- Select Jenis Kelamin --- --}}
        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki
                    (L)</option>
                <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan
                    (P)</option>
            </select>
        </div>

        {{-- Tambahkan input untuk Alamat dan Foto jika diperlukan --}}

        <button type="submit" class="btn btn-success">Update Data</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
