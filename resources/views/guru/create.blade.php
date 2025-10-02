@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Data Guru</h2>
    <form action="{{ route('guru.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" 
                   pattern="[0-9]{1,20}" 
                   title="NIP harus berisi angka saja dan maksimal 20 digit" 
                   value="{{ old('nip') }}" 
                   required>
            @error('nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>No Telp</label>
            <input type="text" name="no_telp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username User</label>
            <select name="username_user" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->username }}">{{ $user->username }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Mata Pelajaran</label>
            <select name="kode_mata_pelajaran" class="form-control">
                <option value="">-- Pilih --</option>
                @foreach($matapelajaran as $mp)
                    <option value="{{ $mp->kode }}">{{ $mp->mata_pelajaran }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection