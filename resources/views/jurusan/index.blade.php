@extends('layouts.app')

@section('page-title', 'Data Jurusan')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 style="font-size:17px;font-weight:600;color:#0f172a;margin-bottom:1px;">Data Jurusan</h2>
            <p style="font-size:13px;color:#64748b;margin:0;">Kelola program studi yang tersedia.</p>
        </div>
        <a href="{{ route('jurusan.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Tambah Jurusan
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
            <form method="GET" action="{{ route('jurusan.index') }}">
                <div style="display:flex;gap:8px;max-width:320px;">
                    <div style="position:relative;flex:1;">
                        <i class="bi bi-search"
                            style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#94a3b8;"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm" style="padding-left:30px;font-size:13px;"
                            placeholder="Cari jurusan...">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary" style="padding:0.3rem 0.8rem;">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('jurusan.index') }}" class="btn btn-sm btn-light">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;padding:0.65rem 1rem;">No</th>
                        <th style="padding:0.65rem 1rem;">Nama Jurusan</th>
                        <th style="width:130px;padding:0.65rem 1rem;">Akreditasi</th>
                        <th style="width:110px;padding:0.65rem 1rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusan as $j)
                        <tr>
                            <td style="padding:0.7rem 1rem;color:#64748b;font-size:13px;">
                                {{ ($jurusan->currentPage() - 1) * $jurusan->perPage() + $loop->iteration }}
                            </td>
                            <td style="padding:0.7rem 1rem;font-weight:500;">{{ $j->nama_jurusan }}</td>
                            <td style="padding:0.7rem 1rem;">
                                @php
                                    $colors = ['A' => ['#dcfce7', '#166534'], 'B' => ['#dbeafe', '#1e40af'], 'C' => ['#fef3c7', '#92400e']];
                                    $c = $colors[$j->akreditasi] ?? ['#f1f5f9', '#475569'];
                                @endphp
                                <span
                                    style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:20px;">
                                    Akreditasi {{ $j->akreditasi }}
                                </span>
                            </td>
                            <td style="padding:0.7rem 1rem;">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('jurusan.edit', $j->id_jurusan) }}" class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#374151;"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#dc2626;"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('jurusan.destroy', $j->id_jurusan) }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:2.5rem;color:#94a3b8;font-size:13px;">
                                <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        {{ $jurusan->appends(request()->query())->links('components.pagination') }}
    </div>

@endsection