@extends('layouts.app')

@section('page-title', 'Data Mahasiswa')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 style="font-size:17px;font-weight:600;color:var(--text-main);margin-bottom:2px;">
                Data Mahasiswa
            </h2>
            <p style="font-size:13px;color:var(--text-muted);margin:0;">
                Kelola data mahasiswa yang terdaftar.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Mahasiswa</span>
            </a>

            <div class="dropdown">
                <button class="btn btn-light btn-sm border d-flex align-items-center gap-1 px-3 dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false"
                    style="color:var(--text-muted);border-color:var(--border)!important;">
                    <i class="bi bi-download"></i>
                    <span>Export</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                    style="border:1px solid var(--border);border-radius:var(--radius);font-size:13.5px;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('mahasiswa.print') }}"
                            target="_blank">
                            <i class="bi bi-printer" style="color:var(--text-muted);"></i>
                            <span>Print Data</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('mahasiswa.excel') }}"
                            target="_blank">
                            <i class="bi bi-file-earmark-spreadsheet" style="color:#16a34a;"></i>
                            <span>Export Excel</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('mahasiswa.csv') }}">
                            <i class="bi bi-filetype-csv" style="color:#0891b2;"></i>
                            <span>Export CSV</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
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
                            placeholder="Cari nama / NIM...">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary" style="padding:0.3rem 0.8rem;">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-light">Reset</a>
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
                        <th style="padding:0.65rem 1rem;">NIM</th>
                        <th style="padding:0.65rem 1rem;">Nama</th>
                        <th style="padding:0.65rem 1rem;">Email</th>
                        <th style="padding:0.65rem 1rem;">Jurusan</th>
                        <th style="width:90px;padding:0.65rem 1rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $m)
                        <tr>
                            <td style="padding:0.7rem 1rem;color:#64748b;font-size:13px;">
                                {{ ($mahasiswa->currentPage() - 1) * $mahasiswa->perPage() + $loop->iteration }}
                            </td>
                            <td style="padding:0.7rem 1rem;font-family:monospace;font-size:13px;color:#374151;">{{ $m->nim }}
                            </td>
                            <td style="padding:0.7rem 1rem;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div
                                        style="width:30px;height:30px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#4338ca;flex-shrink:0;">
                                        {{ strtoupper(substr($m->nama, 0, 1)) }}
                                    </div>
                                    <span style="font-weight:500;font-size:13.5px;">{{ $m->nama }}</span>
                                </div>
                            </td>
                            <td style="padding:0.7rem 1rem;font-size:13px;color:#64748b;">{{ $m->email }}</td>
                            <td style="padding:0.7rem 1rem;font-size:13px;">{{ $m->jurusan->nama_jurusan }}</td>
                            <td style="padding:0.7rem 1rem;">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('mahasiswa.edit', $m->id_mahasiswa) }}" class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#374151;"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-sm"
                                        style="padding:3px 9px;font-size:12px;background:#fafafa;border:1px solid #e2e8f0;border-radius:6px;color:#dc2626;"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('mahasiswa.destroy', $m->id_mahasiswa) }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2.5rem;color:#94a3b8;font-size:13px;">
                                <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        {{ $mahasiswa->appends(request()->query())->links('components.pagination') }}
    </div>

@endsection