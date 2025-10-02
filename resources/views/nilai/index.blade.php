@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-clipboard-list me-2"></i>Data Nilai</h2>
    <a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Tambah Data Nilai
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Cari Nama Murid/Mata Pelajaran...">
        </div>
        <div class="col-md-2">
            <select name="semester" class="form-select">
                <option value="">-- Filter Semester --</option>
                <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort_by" class="form-select">
                <option value="">-- Urutkan Berdasarkan --</option>
                <option value="nilai" {{ request('sort_by') == 'nilai' ? 'selected' : '' }}>Nilai</option>
                <option value="semester" {{ request('sort_by') == 'semester' ? 'selected' : '' }}>Semester</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="direction" class="form-select">
                <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Naik</option>
                <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Turun</option>
            </select>
        </div>
        <div class="col-md-2 text-end">
            <button type="submit" class="btn btn-outline-primary me-2">
                <i class="fas fa-search me-1"></i> Cari
            </button>
            <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-sync-alt"></i> Reset
            </a>
        </div>
    </form>

    <div class="mb-3 text-end">
        <a href="{{ route('nilai.exportPdf', request()->query()) }}" class="btn btn-outline-danger me-2">
            <i class="fas fa-file-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('nilai.exportWord', request()->query()) }}" class="btn btn-outline-primary me-2">
            <i class="fas fa-file-word me-1"></i> Export Word
        </a>
        <a href="{{ route('nilai.exportExcel', request()->query()) }}" class="btn btn-outline-success">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>Kode Nilai</th>
                    <th>Nama Guru</th>
                    <th>Nama Murid</th>
                    <th>Mata Pelajaran</th>
                    <th>Nilai</th>
                    <th>Predikat</th>
                    <th>Semester</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $nilai)
                <tr>
                    <td>{{ $nilai->kode_nilai }}</td>
                    <td>{{ $nilai->guru->nama ?? '-' }}</td>
                    <td>{{ $nilai->murid->nama }}</td>
                    <td>{{ $nilai->mataPelajaran->mata_pelajaran }}</td>
                    <td>{{ $nilai->nilai ?? '-' }}</td>
                    <td>{{ $nilai->predikat ?? '-' }}</td>
                    <td>{{ $nilai->semester ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('nilai.edit', $nilai->kode_nilai) }}" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('nilai.destroy', $nilai->kode_nilai) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus nilai ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data nilai ditemukan.</td>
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
                    {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection