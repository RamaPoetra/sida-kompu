@extends('layouts.pegawai')

@section('title', 'Edit Data Kegiatan | Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Kegiatan</h5>
    </div>


    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif


    <div class="card-body">
        <form action="{{ route('pegawai.kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Kegiatan</label>
                <input type="text"
                       name="nama_kegiatan"
                       value="{{ $kegiatan->nama_kegiatan }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal_kegiatan"
                       value="{{ $kegiatan->tanggal_kegiatan }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $kegiatan->deskripsi }}</textarea>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('pegawai.kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
