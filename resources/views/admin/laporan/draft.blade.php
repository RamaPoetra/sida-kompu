@extends('layouts.admin')

@section('content')
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
    }

    .report-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .report-title h2 {
        margin: 0;
        font-weight: bold;
    }

    .report-title p {
        margin: 0;
        font-size: 12px;
        color: #666;
    }

    .bulan-section {
        margin-bottom: 35px;
        page-break-inside: avoid;
    }

    .bulan-title {
        background: #f1f1f1;
        padding: 8px 12px;
        font-weight: bold;
        border-left: 5px solid #696cff;
        margin-bottom: 15px;
    }

    .foto-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .foto-item {
        width: 150px;
        text-align: center;
        border: 1px solid #ddd;
        padding: 6px;
        border-radius: 4px;
    }

    .foto-item img {
        width: 100%;
        height: 110px;
        object-fit: cover;
        border-radius: 3px;
    }

    .footer {
        margin-top: 40px;
        font-size: 11px;
        color: #666;
        text-align: right;
    }
</style>

<div class="container">

    <div class="report-title">
        <h2>Laporan Dokumentasi Kegiatan</h2>
        <p>Periode {{ $from }} s/d {{ $to }}</p>
    </div>

    @foreach($items as $bulanKey => $list)
        @php
            $namaBulan = \Carbon\Carbon::createFromFormat('Y-m', $bulanKey)
                            ->translatedFormat('F Y');
        @endphp

        <div class="bulan-section">
            <div class="bulan-title">
                {{ $namaBulan }}
            </div>

            <div class="foto-grid">
                @foreach($list as $item)
                    <div class="foto-item">
                        <img src="{{ asset('uploads/'.$item['foto']) }}">
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y') }}
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('admin.laporan.export', ['from'=>$from,'to'=>$to]) }}"
           class="btn btn-danger">
            Export PDF
        </a>
    </div>

</div>
@endsection
