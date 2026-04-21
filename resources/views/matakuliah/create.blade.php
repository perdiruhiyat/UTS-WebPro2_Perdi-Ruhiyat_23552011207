@extends('layouts.app')

@section('page-title', 'Tambah Matakuliah')

@section('content')

    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('matakuliah.index') }}"
            style="font-size:13px;color:#64748b;text-decoration:none;display:flex;align-items:center;gap:4px;">
            <i class="bi bi-arrow-left" style="font-size:12px;"></i> Kembali
        </a>
        <span style="color:#cbd5e1;font-size:13px;">/</span>
        <span style="font-size:13px;color:#0f172a;font-weight:500;">Tambah Matakuliah</span>
    </div>

    <div class="card" style="max-width:520px;">
        <div style="padding:1.25rem 1.25rem 0;">
            <h2 style="font-size:15px;font-weight:600;color:#0f172a;margin-bottom:1px;">Tambah Matakuliah Baru</h2>
            <p style="font-size:13px;color:#64748b;margin-bottom:1.25rem;">Isi informasi matakuliah yang akan ditambahkan.
            </p>
            <hr style="margin:0 -1.25rem 1.25rem;border-color:#e2e8f0;">
        </div>

        <div style="padding:0 1.25rem 1.25rem;">
            <form action="{{ route('matakuliah.store') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="mb-3"
                        style="font-size:13px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:0.6rem 0.9rem;">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Matakuliah <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah') }}" class="form-control"
                        placeholder="Contoh: Pemrograman Web 1">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah SKS <span style="color:#dc2626;">*</span></label>
                    <select name="sks" class="form-select">
                        <option value="" disabled selected>Pilih jumlah SKS...</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('sks') == $i ? 'selected' : '' }}>{{ $i }} SKS</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Program Studi <span style="color:#dc2626;">*</span></label>
                    <select name="id_jurusan" class="form-select">
                        <option value="" disabled selected>Pilih program studi...</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id_jurusan }}" {{ old('id_jurusan') == $j->id_jurusan ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-check-lg me-1"></i> Simpan
                    </button>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-sm btn-light px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection