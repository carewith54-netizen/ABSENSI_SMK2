@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Dashboard</h3>
        <p class="text-muted">Selamat datang di Sistem Informasi Absensi</p>
    </div>

    <div class="alert alert-info alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="fas fa-user-circle me-2"></i> 
        Anda berhasil login sebagai <strong>{{ Auth::user()->name ?? 'ADMIN' }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="row g-4">
        
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('siswa.index') }}" class="text-decoration-none">
                <div class="card bg-danger text-white h-100 shadow-sm hover-scale">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Data Siswa</h5>
                            <small class="text-white-50">Kelola Siswa</small>
                        </div>
                        <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            {{-- Pastikan route guru.index sudah ada, jika belum ganti '#' --}}
            <a href="{{ Route::has('guru.index') ? route('guru.index') : '#' }}" class="text-decoration-none">
                <div class="card bg-success text-white h-100 shadow-sm hover-scale">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Data Guru</h5>
                            <small class="text-white-50">Kelola Guru</small>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            {{-- Pastikan route kelas.index sudah ada --}}
            <a href="{{ Route::has('kelas.index') ? route('kelas.index') : '#' }}" class="text-decoration-none">
                <div class="card bg-warning text-dark h-100 shadow-sm hover-scale">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Data Kelas</h5>
                            <small class="text-dark-50">Kelola Kelas</small>
                        </div>
                        <i class="fas fa-school fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('tahun-pelajaran.index') }}" class="text-decoration-none">
                <div class="card text-white h-100 shadow-sm hover-scale" style="background-color: #6f42c1;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Tahun Pelajaran</h5>
                            <small class="text-white-50">Setting Tahun</small>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

    </div>
    
    <div class="mt-5 text-muted small">
        Copyright @ {{ date('Y') }} SMKN 2 Mojokerto.
    </div>
</div>

{{-- Style Tambahan untuk Efek Hover --}}
<style>
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        cursor: pointer;
    }
</style>
@endsection