@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

    <div style="margin-bottom:1.5rem;">
        <h2 style="font-size:17px;font-weight:600;color:#0f172a;margin-bottom:2px;">Selamat datang kembali,
            {{ auth()->user()->name }} !
        </h2>
        <p style="font-size:13px;color:#64748b;">Berikut ringkasan data sistem akademik hari ini.</p>
    </div>

    <div class="row g-3 mb-4">
        <!-- Jurusan -->
        <div class="col-md-4">
            <div class="card p-3 h-100" style="border-left:3px solid #3b82f6 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div
                        style="width:40px;height:40px;background:#eff6ff;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-diagram-3" style="font-size:18px;color:#3b82f6;"></i>
                    </div>
                    <span
                        style="font-size:11px;font-weight:600;letter-spacing:0.04em;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:3px 10px;border-radius:20px;">Jurusan</span>
                </div>
                <div style="font-size:32px;font-weight:700;color:#0f172a;line-height:1;">{{ $totalJurusan }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px;">Total program studi terdaftar</div>
            </div>
        </div>

        <!-- Mahasiswa -->
        <div class="col-md-4">
            <div class="card p-3 h-100" style="border-left:3px solid #10b981 !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div
                        style="width:40px;height:40px;background:#ecfdf5;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people" style="font-size:18px;color:#10b981;"></i>
                    </div>
                    <span
                        style="font-size:11px;font-weight:600;letter-spacing:0.04em;text-transform:uppercase;color:#10b981;background:#ecfdf5;padding:3px 10px;border-radius:20px;">Mahasiswa</span>
                </div>
                <div style="font-size:32px;font-weight:700;color:#0f172a;line-height:1;">{{ $totalMahasiswa }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px;">Total mahasiswa terdaftar</div>
            </div>
        </div>

        <!-- Matakuliah -->
        <div class="col-md-4">
            <div class="card p-3 h-100" style="border-left:3px solid #f59e0b !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div
                        style="width:40px;height:40px;background:#fffbeb;border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-book" style="font-size:18px;color:#f59e0b;"></i>
                    </div>
                    <span
                        style="font-size:11px;font-weight:600;letter-spacing:0.04em;text-transform:uppercase;color:#f59e0b;background:#fffbeb;padding:3px 10px;border-radius:20px;">Matakuliah</span>
                </div>
                <div style="font-size:32px;font-weight:700;color:#0f172a;line-height:1;">{{ $totalMatakuliah }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:4px;">Total matakuliah tersedia</div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card p-3">
        <h6
            style="font-size:13px;font-weight:600;color:#64748b;letter-spacing:0.04em;text-transform:uppercase;margin-bottom:0.85rem;">
            Akses Cepat</h6>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('jurusan.create') }}" class="btn btn-sm btn-outline-secondary"
                style="font-size:13px;border-radius:7px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Jurusan
            </a>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-outline-secondary"
                style="font-size:13px;border-radius:7px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mahasiswa
            </a>
            <a href="{{ route('matakuliah.create') }}" class="btn btn-sm btn-outline-secondary"
                style="font-size:13px;border-radius:7px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Matakuliah
            </a>
        </div>
    </div>

@endsection