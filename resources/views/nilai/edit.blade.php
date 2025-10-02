@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-edit me-2"></i>Edit Data Nilai</h2>
    <form action="{{ route('nilai.update', $row->kode_nilai) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="nip_guru" class="form-label">Guru</label>
            <select name="nip_guru" id="nip_guru" class="form-control @error('nip_guru') is-invalid @enderror">
                <option value="">-- Pilih Guru --</option>
                @foreach($guru as $g)
                    <option value="{{ $g->nip }}"
                            {{ old('nip_guru', optional($row->guru)->nip) == $g->nip ? 'selected' : '' }}>
                        {{ $g->nama }}
                    </option>
                @endforeach
            </select>
            @error('nip_guru')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="nis_murid" class="form-label">Murid</label>
            <select name="nis_murid" id="nis_murid" class="form-control @error('nis_murid') is-invalid @enderror" required>
                <option value="">-- Pilih Murid --</option>
                @foreach($murid as $m)
                    <option value="{{ $m->nis }}" {{ old('nis_murid', $row->nis_murid) == $m->nis ? 'selected' : '' }}>
                        {{ $m->nama }}
                    </option>
                @endforeach
            </select>
            @error('nis_murid')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="kode_mata_pelajaran" class="form-label">Mata Pelajaran</label>
            <select name="kode_mata_pelajaran" id="kode_mata_pelajaran"
                    class="form-control @error('kode_mata_pelajaran') is-invalid @enderror" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                @foreach($mapel as $mp)
                    <option value="{{ $mp->kode }}" {{ old('kode_mata_pelajaran', $row->kode_mata_pelajaran) == $mp->kode ? 'selected' : '' }}>
                        {{ $mp->mata_pelajaran }}
                    </option>
                @endforeach
            </select>
            @error('kode_mata_pelajaran')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" name="nilai" id="nilai" step="0.01" min="0" max="100"
                   class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai', $row->nilai) }}">
            @error('nilai')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="predikat" class="form-label">Predikat</label>
            <input type="text" name="predikat" id="predikat" class="form-control @error('predikat') is-invalid @enderror"
                   value="{{ old('predikat', $row->predikat) }}">
            @error('predikat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" id="semester" class="form-control @error('semester') is-invalid @enderror">
                <option value="">-- Pilih Semester --</option>
                <option value="Ganjil" {{ old('semester', $row->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ old('semester', $row->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
            @error('semester')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </form>
</div>
@endsection