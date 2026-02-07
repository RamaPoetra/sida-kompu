@extends('layouts.admin')

@section('title', 'Dashboard Ketua Tim')

@push('styles')
<style>
.card {
    border-radius: 14px;
}

.stat-card {
    position: relative;
    overflow: hidden;
}
.stat-card .icon {
    position: absolute;
    right: 16px;
    top: 16px;
    font-size: 42px;
    opacity: .15;
}
.stat-value {
    font-size: 28px;
    font-weight: 700;
}
.stat-label {
    font-size: 13px;
    color: #6c757d;
}

.platform-card {
    display: flex;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: #fff;
    transition: transform .2s ease, box-shadow .2s ease;
}
.platform-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.08);
}

.platform-left {
    width: 65%;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fff;
}
.platform-left .icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: 2px solid rgba(255,255,255,.7);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}
.platform-title {
    font-size: 14px;
    font-weight: 600;
    line-height: 1.2;
}

.platform-right {
    width: 35%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: 700;
    color: #111827;
}

.bg-instagram { background: #1e3a8a; }
.bg-youtube   { background: #fbbf24; color: #111; }
.bg-facebook  { background: #2563eb; }
.bg-tiktok    { background: #111827; }

.running-text {
    position: relative;
    overflow: hidden;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: 8px 0;
}

.running-text span {
    display: inline-block;
    white-space: nowrap;
    padding-left: 100%;
    animation: marquee 18s linear infinite;
    font-size: 13px;
    font-weight: 500;
    color: #1f2937;
}

@keyframes marquee {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}
</style>
@endpush

@section('content')

<div class="card shadow-sm p-3 mb-4">

    <form method="GET" action="{{ route('admin.dashboard') }}"
          class="d-flex gap-2 align-items-center mb-2">
        <i class="bx bx-calendar"></i>
        <select name="tahun" class="form-select form-select-sm w-auto">
            @foreach($availableYears as $y)
                <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endforeach
        </select>
        <button class="btn btn-primary btn-sm">
            <i class="bx bx-filter"></i>
        </button>
        <div class="running-text w-100">
            <span>
                🔔 Periode Aktif:
                <strong>
                    {{ $periode
                        ? \Carbon\Carbon::create($periode->tahun, $periode->bulan)->translatedFormat('F Y')
                        : '-' }}
                </strong>
                • Status:
                @if($periode && !$periode->is_locked)
                    <strong style="color:#16a34a">Terbuka</strong>
                @else
                    <strong style="color:#dc2626">Terkunci</strong>
                @endif
                • Silakan lengkapi laporan kegiatan tepat waktu
            </span>
        </div>
    
    </div>
    </form>

<h5 class="mb-3 fw-semibold">
    <i class="bx bx-pie-chart-alt"></i> Statistik Media Sosial
</h5>

<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="platform-card shadow-sm">
            <div class="platform-left" style="background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: white;">
                <div class="icon"><i class="bx bxl-instagram"></i></div>
                <div class="platform-title">Post<br>Instagram</div>
            </div>
            <div class="platform-right">{{ $totalPerPlatform['Instagram'] ?? 0 }}</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="platform-card shadow-sm">
            <div class="platform-left bg-danger">
                <div class="icon"><i class="bx bxl-youtube"></i></div>
                <div class="platform-title">Post<br>YouTube</div>
            </div>
            <div class="platform-right">{{ $totalPerPlatform['YouTube'] ?? 0 }}</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="platform-card shadow-sm">
            <div class="platform-left bg-dark" style="color: white;">
                <div class="icon"><i class="bx bxl-twitter"></i></div> 
                <div class="platform-title">Post<br>X</div>
            </div>
            <div class="platform-right">{{ $totalPerPlatform['X'] ?? 0 }}</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="platform-card shadow-sm">
            <div class="platform-left bg-tiktok">
                <div class="icon"><i class="bx bxl-tiktok"></i></div>
                <div class="platform-title">Post<br>TikTok</div>
            </div>
            <div class="platform-right">{{ $totalPerPlatform['TikTok'] ?? 0 }}</div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card p-3 shadow-sm h-100">
            <h6 class="mb-3">
                <i class="bx bx-trophy text-warning"></i> Top Pegawai Paling Aktif
            </h6>
            <table class="table table-sm">
                @foreach($topPegawai as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td class="text-end">{{ $p->total }} kegiatan</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card p-3 shadow-sm h-100">
            <h6 class="mb-3">
                <i class="bx bx-bar-chart-alt-2 text-info"></i> Total Postingan per Platform
            </h6>
                <canvas id="platformChart" height="180"></canvas>
            </div>
        </div>
    </div>

<div class="card shadow-sm p-3">
    <h6 class="mb-3">
        <i class="bx bx-line-chart text-primary"></i> Jumlah Kegiatan per Bulan
    </h6>
    <canvas id="kegiatanChart" height="150"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('kegiatanChart'), {
    type: 'line',
    data: {
        labels: @json($bulanLabels),
        datasets: [{
            label: 'Jumlah Kegiatan',
            data: @json($kegiatanCounts),
            fill: true,
            backgroundColor: 'rgba(59,130,246,.2)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 2,
            tension: .35
        }]
    },
    options: {
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: true } }
    }
});
</script>

<script>
    const ctx = document.getElementById('platformChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($totalPerPlatform)) !!},
            datasets: [{
                label: 'Jumlah Postingan',
                data: {!! json_encode(array_values($totalPerPlatform)) !!},
                backgroundColor: [
                    '#E1306C', // Instagram
                    '#FF0000', // YouTube
                    '#1DA1F2', // X
                    '#000000', // TikTok
                ],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>

@endsection
