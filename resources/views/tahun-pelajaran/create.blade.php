@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Tahun Pelajaran</h5>
            </div>
            <div class="card-body">
                {{-- Menampilkan Error Validasi jika ada --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tahun-pelajaran.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun Pelajaran</label>
                        <input type="text" name="tahun" id="tahun" class="form-control" 
                               placeholder="Contoh: 2024/2025" value="{{ old('tahun') }}" required>
                        <small class="text-muted">Masukkan format tahun (misal: 2024/2025)</small>
                    </div>

                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester</label>
                        <select name="semester" id="semester" class="form-select" required>
                            <option value="">-- Pilih Semester --</option>
                            <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="{{ route('tahun-pelajaran.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection