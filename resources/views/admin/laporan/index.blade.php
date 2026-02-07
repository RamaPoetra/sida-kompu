@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-xxl container-p-y">

    <h4 class="mb-3">Laporan Kegiatan Pegawai</h4>

    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('admin.laporan.lock') }}">
            @csrf
            <input type="hidden" name="from" value="{{ $from }}">
            <input type="hidden" name="to" value="{{ $to }}">
            <button class="btn btn-danger btn-sm">🔒 Tutup Periode</button>
        </form>
    
        <form method="POST" action="{{ route('admin.laporan.unlock') }}">
            @csrf
            <input type="hidden" name="from" value="{{ $from }}">
            <input type="hidden" name="to" value="{{ $to }}">
            <button class="btn btn-success btn-sm">🔓 Buka Periode</button>
        </form>
    </div>

<br>

    <form class="row mb-3" method="GET">
        <div class="col">
            <input type="date" name="from" value="{{ $from }}" class="form-control">
        </div>
        <div class="col">
            <input type="date" name="to" value="{{ $to }}" class="form-control">
        </div>
    
        <div class="col">
            <button class="btn btn-primary w-100">Tampilkan</button>
        </div>
    
        <div class="col">
            <a href="{{ route('admin.laporan.draft', ['from'=>$from,'to'=>$to]) }}" 
               class="btn btn-warning w-100">
               📄 Hasil Akhir
            </a>
        </div>
    </form>

    </form>

    <div class="alert {{ $periode->is_locked ? 'alert-success' : 'alert-success' }}">
    
        <div>
            <strong>📅 Rentang Laporan:</strong>
            {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            s/d
            {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        </div>
    
        @if($lastLock)
            <div class="mt-1">
                <strong>
                    {{ $periode->is_locked ? '🔒 Periode Terkunci:' : '🔓 Periode Terakhir:' }}
                </strong>
    
                {{ \Carbon\Carbon::parse($lastLock->from)->translatedFormat('F Y') }}
                –
                {{ \Carbon\Carbon::parse($lastLock->to)->translatedFormat('F Y') }}
            </div>
        @endif
    
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Total Kegiatan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->total_kegiatan }}</td>
                            <td>
                                <a href="{{ route('admin.laporan.show', [
                                        $u->id,
                                        'from' => $from,
                                        'to' => $to
                                    ]) }}"
                                    class="btn btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Tidak ada data kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
