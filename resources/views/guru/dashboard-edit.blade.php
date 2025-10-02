@extends('layouts.app')

@section('content')
<h2>Edit Profil Guru</h2>

<form action="{{ route('guru.dashboard.update') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $guru->nama) }}" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $guru->email) }}" required>
    </div>

    <div class="mb-3">
        <label>No Telepon</label>
        <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $guru->no_telp) }}">
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control">
            <option value="L" {{ $guru->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ $guru->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir', $guru->tgl_lahir) }}">
    </div>

    <div class="mb-3">
        <label>Mata Pelajaran</label>
        <select name="kode_mata_pelajaran" class="form-control">
            <option value="">-- Pilih Mata Pelajaran --</option>
            @foreach($matapelajaran as $mp)
                <option value="{{ $mp->kode }}" {{ $guru->kode_mata_pelajaran == $mp->kode ? 'selected' : '' }}>
                    {{ $mp->mata_pelajaran }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('guru.dashboard') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
