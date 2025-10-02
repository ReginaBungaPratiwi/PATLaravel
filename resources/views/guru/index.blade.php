@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-chalkboard-teacher me-2"></i>Data Guru</h2>
    <a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Tambah Data Guru
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Nama / Email / NIP">
        </div>
        <div class="col-md-2">
            <select name="filter_jk" class="form-select">
                <option value="">-- Filter JK --</option>
                <option value="L" {{ request('filter_jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ request('filter_jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort_by" class="form-select">
                <option value="nip" {{ request('sort_by') == 'nip' ? 'selected' : '' }}>Sort by NIP</option>
                <option value="nama" {{ request('sort_by') == 'nama' ? 'selected' : '' }}>Sort by Nama</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort_order" class="form-select">
                <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
            </select>
        </div>
        <div class="col-md-3 text-end">
            <button type="submit" class="btn btn-secondary me-2">
                <i class="fas fa-search me-1"></i> Filter
            </button>
            <a href="{{ route('guru.index', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No Telp</th>
                    <th>JK</th>
                    <th>Tgl Lahir</th>
                    <th>Username</th>
                    <th>Mata Pelajaran</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guru as $g)
                <tr>
                    <td>{{ $g->nip }}</td>
                    <td>{{ $g->nama }}</td>
                    <td>{{ $g->email }}</td>
                    <td>{{ $g->no_telp }}</td>
                    <td>{{ $g->jenis_kelamin }}</td>
                    <td>{{ $g->tgl_lahir }}</td>
                    <td>{{ $g->username_user }}</td>
                    <td>{{ $g->mataPelajaran->mata_pelajaran ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('guru.edit', $g->nip) }}" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('guru.destroy', $g->nip) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
            </div>
            <div class="pagination-container">
                <nav aria-label="Page navigation">
                    {{ $guru->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection