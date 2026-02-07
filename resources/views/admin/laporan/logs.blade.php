@extends('layouts.admin')

@section('content')
<h3>Riwayat Lock / Unlock: {{ $periode->bulan }} / {{ $periode->tahun }}</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Aksi</th>
            <th>From</th>
            <th>To</th>
            <th>Tanggal & Jam</th>
        </tr>
    </thead>
    <tbody>
    @forelse($logs as $index => $log)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>
                @if($log->action == 'LOCK') 🔒 Dikunci
                @else 🔓 Dibuka @endif
            </td>
            <td>{{ $log->from ? $log->from->format('d M Y') : '-' }}</td>
            <td>{{ $log->to ? $log->to->format('d M Y') : '-' }}</td>
            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="5">Belum ada riwayat.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
