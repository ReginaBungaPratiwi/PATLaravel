@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Tambah Mata Pelajaran</h2>
    <form action="{{ route('matapelajaran.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('matapelajaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
