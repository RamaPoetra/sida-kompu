@extends('layouts.admin')

@section('title', 'Tambah Data Pegawai | Admin')

@section('content')
<div class="container">
    <h4>Tambah Pegawai</h4>

    <form method="POST" action="{{ route('admin.pegawai.store') }}">
        @csrf
        
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-2">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
