@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary">
        <i class="fas fa-book me-2"></i>Data Mata Pelajaran
    </h2>

    <a href="{{ route('matapelajaran.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Tambah Mata Pelajaran
    </a>

    {{-- ── FILTER BAR ───────────────────────────── --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari kode / nama">
        </div>

        <div class="col-md-3">
            <select name="filter_kode" class="form-select">
                <option value="">-- Awalan Kode --</option>
                @foreach($matapelajaran->pluck('kode')->map(fn($k)=>substr($k,0,1))->unique() as $aw)
                    <option value="{{ $aw }}"
                        {{ request('filter_kode')==$aw?'selected':'' }}>{{ $aw }}…</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-outline-secondary">
                <i class="fas fa-filter me-1"></i> Terapkan
            </button>
        </div>

        <div class="col-md-3 ms-auto text-end">
            <a href="{{ route('matapelajaran.export', array_merge(request()->all(),['export'=>'pdf'])) }}"
               class="btn btn-danger">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </form>

    {{-- ── ALERT SUKSES ─────────────────────────── --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── TABLE ─────────────────────────────────── --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>
                        <a href="{{ route('matapelajaran.index',
                                array_merge(request()->all(),[
                                    'sort_by'=>'kode',
                                    'sort_order'=>request('sort_order')=='asc'?'desc':'asc'])) }}"
                           class="text-dark text-decoration-none">
                            Kode <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('matapelajaran.index',
                                array_merge(request()->all(),[
                                    'sort_by'=>'mata_pelajaran',
                                    'sort_order'=>request('sort_order')=='asc'?'desc':'asc'])) }}"
                           class="text-dark text-decoration-none">
                            Mata Pelajaran <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th style="width:15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($matapelajaran as $mp)
                <tr>
                    <td>{{ $mp->kode }}</td>
                    <td>{{ $mp->mata_pelajaran }}</td>
                    <td class="text-center">
                        <a href="{{ route('matapelajaran.edit',$mp->kode) }}"
                           class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('matapelajaran.destroy',$mp->kode) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>

        {{-- pagination kanan --}}
        <div class="d-flex justify-content-end mt-3">
            {{ $matapelajaran->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
