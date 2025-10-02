@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-semibold text-primary"><i class="fas fa-users me-2"></i>Data User</h2>

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Tambah User
    </a>
    <a href="{{ route('users.export.pdf', request()->all()) }}" class="btn btn-outline-danger mb-3 ms-2">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Username...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">-- Filter Role --</option>
                @foreach(['admin','guru','murid'] as $r)
                    <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-primary"><i class="fas fa-search me-1"></i> Cari</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="fas fa-sync-alt"></i></a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>
                        <a href="{{ route('users.index', array_merge(request()->all(), ['sort_by'=>'username','sort_order'=>request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                           class="text-decoration-none text-dark">
                            Username <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('users.index', array_merge(request()->all(), ['sort_by'=>'role','sort_order'=>request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}" 
                           class="text-decoration-none text-dark">
                            Role <i class="fas fa-sort"></i>
                        </a>
                    </th>
                    <th style="width:20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>{{ $u->username }}</td>
                    <td>{{ ucfirst($u->role) }}</td>
                    <td class="text-center">
                        <a href="{{ route('users.edit', $u->username) }}" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('users.destroy', $u->username) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-end mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
