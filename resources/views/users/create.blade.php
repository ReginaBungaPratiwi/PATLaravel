@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Tambah User</h2>
    <form action="{{ route('users.store') }}" method="POST">@csrf
        <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label>Role</label>
            <select name="role" class="form-control" required>
                @foreach(['admin','guru','murid'] as $r)<option value="{{$r}}">{{ ucfirst($r) }}</option>@endforeach
            </select>
        </div>
        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection