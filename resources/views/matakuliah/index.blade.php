@extends('layouts.app')

@section('page-title', 'Data Matakuliah')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 style="font-size:17px;font-weight:600;color:#0f172a;margin-bottom:1px;">Data Matakuliah</h2>
            <p style="font-size:13px;color:#64748b;margin:0;">Kelola daftar matakuliah yang tersedia.</p>
        </div>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Tambah Matakuliah
        </a>
    </div>

    @if(session('success'))
        <div class="alert d-flex align-items-center gap-2 mb-3"
            style="font-size:13px;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:8px;padding:0.6rem 0.9rem;">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        {{-- Search --}}
        <div style="padding:0.85rem 1rem;border-bottom:1px solid #e2e8f0;">
            <form method="GET">
                <div style="display:flex;gap:8px;max-width:320px;">
                    <div style="position:relative;flex:1;">
                        <i class="bi bi-search"
                            style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#94a3b8;"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm" style="padding-left:30px;font-size:13px;"
                            placeholder="Cari matakuliah...">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary" style="padding:0.3rem 0.8rem;">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('matakuliah.index') }}" class="btn btn-sm btn-light">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:45px;padding:0.65rem 1rem;">No</th>
                        <th style="padding:0.65rem 1rem;">Nama Matakuliah</th>
                        <th style="width:90px;padding:0.65rem 1rem;">SKS</th>
                        <th style="padding:0.65rem 1rem;">Jurusan</th>
                        <th style="width:90px;padding:0.65rem 1rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matakuliah as $m)
                        <tr>
                            <td style="padding:0.7rem 1rem;color:#64748b;font-size:13px;">
                                {{ ($matakuliah->currentPage() - 1) * $matakuliah->perPage() + $loop->iteration }}
                            </td>
                            <td style="padding:0.7rem 1rem;font-weight:500;font-size:13.5px;">{{ $m->nama_matakuliah }}</td>
                            <td style="padding:0.7rem 1rem;">
                                <span
                                    style="background:#eff6ff;color:#1d4ed8;font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">
                                    {{ $m->sks }} SKS
                                </span>
                            </td>
                            <td style="padding:0.7rem 1rem;font-size:13px;color:#374151;">{{ $m->jurusan->nama_jurusan }}</td>
                            <td style="padding:0.7rem 1rem;">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('matakuliah.edit', $m->id_matakuliah) }}" class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#374151;"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#dc2626;"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('matakuliah.destroy', $m->id_matakuliah) }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:2.5rem;color:#94a3b8;font-size:13px;">
                                <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        {{ $matakuliah->appends(request()->query())->links('components.pagination') }}
    </div>

@endsection