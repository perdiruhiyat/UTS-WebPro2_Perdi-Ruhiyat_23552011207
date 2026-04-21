@extends('layouts.app')

@section('page-title', 'Edit Matakuliah')

@section('content')

    <div class="d-flex align-items-center gap-2 mb-3">
        <a href="{{ route('matakuliah.index') }}"
            style="font-size:13px;color:#64748b;text-decoration:none;display:flex;align-items:center;gap:4px;">
            <i class="bi bi-arrow-left" style="font-size:12px;"></i> Kembali
        </a>
        <span style="color:#cbd5e1;font-size:13px;">/</span>
        <span style="font-size:13px;color:#0f172a;font-weight:500;">Edit Matakuliah</span>
    </div>

    <div class="card" style="max-width:520px;">
        <div style="padding:1.25rem 1.25rem 0;">
            <h2 style="font-size:15px;font-weight:600;color:#0f172a;margin-bottom:1px;">Edit Matakuliah</h2>
            <p style="font-size:13px;color:#64748b;margin-bottom:1.25rem;">Perbarui informasi matakuliah ini.</p>
            <hr style="margin:0 -1.25rem 1.25rem;border-color:#e2e8f0;">
        </div>

        <div style="padding:0 1.25rem 1.25rem;">
            <form action="{{ route('matakuliah.update', $matakuliah->id_matakuliah) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="mb-3"
                        style="font-size:13px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:0.6rem 0.9rem;">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Matakuliah</label>
                    <input type="text" name="nama_matakuliah"
                        value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah SKS</label>
                    <select name="sks" class="form-select">
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('sks', $matakuliah->sks) == $i ? 'selected' : '' }}>{{ $i }} SKS
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Program Studi</label>
                    <select name="id_jurusan" class="form-select">
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id_jurusan }}" {{ old('id_jurusan', $matakuliah->id_jurusan) == $j->id_jurusan ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-check-lg me-1"></i> Update
                    </button>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-sm btn-light px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection