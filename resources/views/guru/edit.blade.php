@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Data Guru</h2>
    <form action="{{ route('guru.update', $guru->nip) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" 
                   pattern="[0-9]{1,20}" 
                   title="NIP harus berisi angka saja dan maksimal 20 digit" 
                   value="{{ old('nip', $guru->nip) }}" 
                   required>
            @error('nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $guru->nama) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $guru->email) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>No Telp</label>
            <input type="text" name="no_telp" value="{{ old('no_telp', $guru->no_telp) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir', $guru->tgl_lahir) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username User</label>
            <select name="username_user" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->username }}" {{ old('username_user', $guru->username_user) == $user->username ? 'selected' : '' }}>
                        {{ $user->username }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Mata Pelajaran</label>
            <select name="kode_mata_pelajaran" class="form-control">
                <option value="">-- Pilih --</option>
                @foreach($matapelajaran as $mp)
                    <option value="{{ $mp->kode }}" {{ old('kode_mata_pelajaran', $guru->kode_mata_pelajaran) == $mp->kode ? 'selected' : '' }}>
                        {{ $mp->mata_pelajaran }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection