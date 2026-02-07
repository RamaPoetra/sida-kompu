@extends('layouts.pegawai')

@section('title', 'Tambah Data Kegiatan | Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Kegiatan</h5>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="card-body">
        <form action="{{ route('pegawai.kegiatan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal_kegiatan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>

            <button class="btn btn-outline-primary">Simpan</button>
            <a href="{{ route('pegawai.kegiatan.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
