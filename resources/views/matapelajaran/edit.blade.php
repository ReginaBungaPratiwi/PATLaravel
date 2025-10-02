@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit Mata Pelajaran</h2>
    <form action="{{ route('matapelajaran.update',$matapelajaran->kode) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kode</label>
            <input type="text" class="form-control" value="{{ $matapelajaran->kode }}" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" class="form-control"
                   value="{{ $matapelajaran->mata_pelajaran }}" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('matapelajaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
