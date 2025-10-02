@extends('layouts.app')

@section('content')
<div class="mb-4 alert alert-info">
    Edit Profil Anda
</div>

<form method="POST" action="{{ route('murid.profil.update') }}">
    @csrf

    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $murid->nama) }}" required>
    </div>

    <div class="mb-3">
        <label for="nis" class="form-label">NIS</label>
        <input type="text" class="form-control" id="nis" name="nis" value="{{ old('nis', $murid->nis) }}" required>
    </div>

    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $murid->alamat) }}">
    </div>

    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="{{ route('murid.dashboard') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
