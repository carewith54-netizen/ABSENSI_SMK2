@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="mb-4">Edit Tahun Pelajaran</h2>

            <form action="{{ route('tahun-pelajaran.update', $tp->id_tp) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Tahun Pelajaran</label>
                    <input type="text" name="tahun" class="form-control" value="{{ $tp->tahun }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-control" required>
                        <option value="Ganjil" {{ $tp->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $tp->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('tahun-pelajaran.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection