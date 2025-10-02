@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-user-edit me-2"></i>Edit Data Murid</h2>
    <form action="{{ route('murid.update', $murid->nis) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" id="nis" value="{{ $murid->nis }}" class="form-control" disabled>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $murid->nama) }}"
                   class="form-control @error('nama') is-invalid @enderror" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $murid->kelas) }}"
                   class="form-control @error('kelas') is-invalid @enderror" required>
            @error('kelas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="no_telp" class="form-label">No Telp</label>
            <input type="text" name="no_telp" id="no_telp" value="{{ old('no_telp', $murid->no_telp) }}"
                   class="form-control @error('no_telp') is-invalid @enderror">
            @error('no_telp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                <option value="L" {{ old('jenis_kelamin', $murid->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $murid->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" id="tgl_lahir" value="{{ old('tgl_lahir', $murid->tgl_lahir) }}"
                   class="form-control @error('tgl_lahir') is-invalid @enderror" required>
            @error('tgl_lahir')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="username_user" class="form-label">Username User</label>
            <select name="username_user" id "username_user" class="form-control @error('username_user') is-invalid @enderror" required>
                <option value="">-- Pilih Username --</option>
                @foreach($users as $user)
                    <option value="{{ $user->username }}"
                            {{ old('username_user', $murid->username_user) == $user->username ? 'selected' : '' }}>
                        {{ $user->username }}
                    </option>
                @endforeach
            </select>
            @error('username_user')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
        <a href="{{ route('murid.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </form>
</div>
@endsection