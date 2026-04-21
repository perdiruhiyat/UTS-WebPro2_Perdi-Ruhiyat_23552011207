@extends('layouts.app')

@section('page-title', 'Tambah Jurusan')

@section('content')

    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('jurusan.index') }}"
            style="font-size:13px;color:#64748b;text-decoration:none;display:flex;align-items:center;gap:4px;">
            <i class="bi bi-arrow-left" style="font-size:12px;"></i> Kembali
        </a>
        <span style="color:#cbd5e1;font-size:13px;">/</span>
        <span style="font-size:13px;color:#0f172a;font-weight:500;">Tambah Jurusan</span>
    </div>

    <div class="card" style="max-width:520px;">
        <div style="padding:1.25rem 1.25rem 0;">
            <h2 style="font-size:15px;font-weight:600;color:#0f172a;margin-bottom:1px;">Tambah Jurusan Baru</h2>
            <p style="font-size:13px;color:#64748b;margin-bottom:1.25rem;">Isi form berikut untuk menambahkan program studi.
            </p>
            <hr style="margin:0 -1.25rem 1.25rem;border-color:#e2e8f0;">
        </div>

        <div style="padding:0 1.25rem 1.25rem;">
            <form action="{{ route('jurusan.store') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="mb-3"
                        style="font-size:13px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:0.6rem 0.9rem;">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Jurusan <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan') }}" class="form-control"
                        placeholder="Contoh: Teknik Informatika">
                </div>

                <div class="mb-4">
                    <label class="form-label">Akreditasi <span style="color:#dc2626;">*</span></label>
                    <select name="akreditasi" class="form-select">
                        <option value="" disabled selected>Pilih akreditasi...</option>
                        <option value="A" {{ old('akreditasi') == 'A' ? 'selected' : '' }}>A — Unggul</option>
                        <option value="B" {{ old('akreditasi') == 'B' ? 'selected' : '' }}>B — Baik Sekali</option>
                        <option value="C" {{ old('akreditasi') == 'C' ? 'selected' : '' }}>C — Baik</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-check-lg me-1"></i> Simpan
                    </button>
                    <a href="{{ route('jurusan.index') }}" class="btn btn-sm btn-light px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection