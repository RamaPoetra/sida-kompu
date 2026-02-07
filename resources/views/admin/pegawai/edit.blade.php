@extends('layouts.admin')

@section('title', 'Edit Data Pegawai | Admin')

@section('content')
<h4 class="mb-4">Edit Pegawai</h4>

<form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name', $pegawai->name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
            value="{{ old('email', $pegawai->email) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="nip" class="form-control"
            value="{{ old('nip', $pegawai->nip) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password (opsional)</label>
        <input type="password" name="password" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
