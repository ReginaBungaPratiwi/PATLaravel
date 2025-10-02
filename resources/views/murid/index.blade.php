@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-user-graduate me-2"></i>Data Murid</h2>
    <a href="{{ route('murid.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Tambah Data Murid
    </a>
    <a href="{{ route('murid.export.pdf', request()->all()) }}" class="btn btn-danger mb-3 ms-2">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari NIS/Nama/Kelas...">
        </div>
        <div class="col-md-3">
            <select name="filter_jk" class="form-select">
                <option value="">-- Filter Jenis Kelamin --</option>
                <option value="L" {{ request('filter_jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ request('filter_jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search me-1"></i> Cari
            </button>
            <a href="{{ route('murid.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-sync-alt"></i> Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>
                        <a href="{{ route('murid.index', array_merge(request()->all(), ['sort_by' => 'nis', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}"
                           class="text-decoration-none text-dark">
                            NIS <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('murid.index', array_merge(request()->all(), ['sort_by' => 'nama', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}"
                           class="text-decoration-none text-dark">
                            Nama <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th>Kelas</th>
                    <th>No Telp</th>
                    <th>Jenis Kelamin</th>
                    <th>Tgl Lahir</th>
                    <th>Username</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($murid as $m)
                <tr>
                    <td>{{ $m->nis }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->kelas }}</td>
                    <td>{{ $m->no_telp ?? '-' }}</td>
                    <td>{{ $m->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $m->tgl_lahir }}</td>
                    <td>{{ $m->username_user }}</td>
                    <td class="text-center">
                        <a href="{{ route('murid.edit', $m->nis) }}" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('murid.destroy', $m->nis) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus murid ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data murid ditemukan.</td>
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
                    {{ $murid->onEachSide(1)->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection