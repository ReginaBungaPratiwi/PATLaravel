@extends('layouts.app')

@section('content')

<div class="mb-4 alert alert-warning">
    Selamat datang, <strong>{{ $murid->nama ?? '-'  }}</strong> (Murid)
    {{-- <a href="{{ route('murid.profil.edit') }}" class="btn btn-sm btn-outline-primary float-end">Edit Profil</a> --}}
</div>


<h2>Dashboard Murid</h2>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="semester" class="form-control">
    <option value="">-- Filter Semester --</option>
    <option value="ganjil" {{ request('semester') == 'ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
    <option value="genap" {{ request('semester') == 'genap' ? 'selected' : '' }}>Semester Genap</option>
</select>

    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="{{ route('murid.dashboard', ['export' => 'pdf', 'semester' => request('semester')]) }}" class="btn btn-danger">
            Export PDF
        </a>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
            <th>Nilai</th>
            <th>Predikat</th>
            <th>Semester</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($nilai as $n)
        <tr>
            <td>{{ $n->kode_nilai }}</td>
            <td>{{ $n->mataPelajaran->mata_pelajaran ?? '-' }}</td>
            <td>{{ $n->guru->nama ?? '-' }}</td>
            <td>{{ $n->nilai }}</td>
            <td>{{ $n->predikat }}</td>
            <td>{{ $n->semester }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data nilai.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection

