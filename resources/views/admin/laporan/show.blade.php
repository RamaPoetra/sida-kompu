@extends('layouts.admin')

@section('title', 'Laporan Kegiatan Pegawai | Admin')

@section('content')
<div class="container-xxl container-p-y">

    <h4 class="mb-1">Laporan Kegiatan</h4>
    <h5 class="text-muted mb-3">{{ $user->name }}</h5>

    <div class="mb-3">
        <span class="badge bg-label-primary">
            Periode:
            {{ \Carbon\Carbon::parse($from)->translatedFormat('d F Y') }}
            –
            {{ \Carbon\Carbon::parse($to)->translatedFormat('d F Y') }}
        </span>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th width="180">Tanggal</th>
                        <th>Nama Kegiatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $k)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($k->tanggal_kegiatan)
                                    ->translatedFormat('d F Y') }}
                            </td>
                            <td>{{ $k->nama_kegiatan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">
                                Tidak ada kegiatan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.laporan.index', [
            'bulan' => \Carbon\Carbon::parse($from)->month,
            'tahun' => \Carbon\Carbon::parse($from)->year
        ]) }}"
       class="btn btn-secondary mt-3">
        ← Kembali
    </a>

</div>
@endsection
