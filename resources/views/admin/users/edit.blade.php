@extends('layouts.admin')
@section('title', 'Edit Pengguna')
@section('content')
<div class="card card-warning">
    <div class="card-header"><h3 class="card-title">Edit Data User</h3></div>
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="form-group">
                <label>Password Baru <small class="text-danger">(Kosongkan jika tidak ingin mengganti)</small></label>
                <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin ubah password">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection