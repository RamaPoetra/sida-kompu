@extends('layouts.admin')

@section('title', 'Data Kegiatan | Admin')

@section('content')
<div class="container-xxl container-p-y">

    <div class="page-title mb-4">
        <h4 class="fw-bold mb-1">
            Daftar Kegiatan Pegawai
        </h4>
        <p class="text-muted mb-0">
            Rekap kegiatan pegawai berdasarkan rentang tanggal
        </p>
    </div>

    <div class="card shadow-sm mb-4 filter-panel">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bx bx-calendar"></i> Dari tanggal
                    </label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control">    
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        <i class="bx bx-calendar-check"></i> Sampai tanggal
                    </label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary-custom w-100">
                        <i class="bx bx-filter"></i> Terapkan Filter
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.kegiatan.index') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="bx bx-reset"></i> Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div class="accordion accordion-flush" id="pegawaiAccordion">

        @foreach($users as $user)
            <div class="accordion-item pegawai-item mb-3">
                <h2 class="accordion-header" id="heading{{ $user->id }}">
                    <button class="accordion-button collapsed pegawai-header"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#pegawai{{ $user->id }}">

                        <span class="fw-semibold">
                            <i class="bx bx-user"></i> {{ $user->name }}
                        </span>

                        <span class="badge badge-kegiatan ms-3">
                            {{ $user->kegiatan->count() }} kegiatan
                        </span>
                    </button>
                </h2>

                <div id="pegawai{{ $user->id }}"
                     class="accordion-collapse collapse"
                     data-bs-parent="#pegawaiAccordion">

                    <div class="accordion-body p-0">

                        @if($user->kegiatan->count())
                            <table class="table table-hover mb-0 kegiatan-table">
                                <thead>
                                    <tr>
                                        <th>Nama Kegiatan</th>
                                        <th>Tanggal</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->kegiatan as $k)
                                        <tr>
                                            <td>{{ $k->nama_kegiatan }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($k->tanggal_kegiatan)->translatedFormat('d F Y') }}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.kegiatan.show', $k->id) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bx bx-show"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-4 text-muted text-center">
                                <i class="bx bx-info-circle bx-md mb-2"></i>
                                <p class="mb-0">
                                    Pegawai ini tidak memiliki kegiatan pada rentang tanggal ini
                                </p>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>
@endsection
