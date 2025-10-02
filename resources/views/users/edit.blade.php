@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit User</h2>
    <form action="{{ route('users.update',$user->username) }}" method="POST">@csrf @method('PUT')
        <div class="mb-3"><label>Username</label><input type="text" name="username" value="{{ $user->username }}" class="form-control" required></div>
        <div class="mb-3"><label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
        <div class="mb-3"><label>Role</label>
            <select name="role" class="form-control" required>
                @foreach(['admin','guru','murid'] as $r)<option value="{{$r}}" {{ $user->role==$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
