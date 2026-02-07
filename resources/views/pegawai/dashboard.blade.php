@extends('layouts.pegawai')

@section('title', 'Dashboard Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary text-white rounded p-3 me-3">
                        <i class="bx bx-briefcase fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Kegiatan</h6>
                        <h4 class="mb-0 fw-bold">{{ $totalKegiatan }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success text-white rounded p-3 me-3">
                        <i class="bx bx-check-double fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Dokumentasi Lengkap</h6>
                        <h4 class="mb-0 fw-bold">{{ $kegiatanLengkap }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning text-white rounded p-3 me-3">
                        <i class="bx bx-image-add fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Belum Ada Foto</h6>
                        <h4 class="mb-0 fw-bold">{{ $kegiatanPerluUpdate }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Publikasi Media Sosial / Hari</h5>
        <div class="d-flex align-items-center">
            <span class="badge rounded-pill bg-success me-2" style="width: 8px; height: 8px; padding: 0;"> </span>
            <span class="text-muted small fw-medium">
                Periode: {{ now()->translatedFormat('F Y') }}
            </span>        
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #E1306C !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Instagram</small>
                            <h4 class="fw-bold mb-0">{{ $statsPlatform['Instagram'] ?? 0 }}</h4>
                        </div>
                        <i class="bx bxl-instagram fs-1" style="color: #E1306C;"></i>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #000000 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">TikTok</small>
                            <h4 class="fw-bold mb-0">{{ $statsPlatform['TikTok'] ?? 0 }}</h4>
                        </div>
                        <i class="bx bxl-tiktok fs-1" style="color: #000000;"></i>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #1DA1F2 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">X (Twitter)</small>
                            <h4 class="fw-bold mb-0">{{ $statsPlatform['X'] ?? 0 }}</h4>
                        </div>
                        <i class="bx bxl-twitter fs-1" style="color: #1DA1F2;"></i>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #FF0000 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">YouTube</small>
                            <h4 class="fw-bold mb-0">{{ $statsPlatform['YouTube'] ?? 0 }}</h4>
                        </div>
                        <i class="bx bxl-youtube fs-1" style="color: #FF0000;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark">Kegiatan Terbaru Anda</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Dokumentasi</th>
                            <th>Platform</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $keg)
                        <tr>
                            <td>{{ $keg->nama_kegiatan }}</td>
                            <td>{{ $keg->tanggal_kegiatan->format('d M Y') }}</td>
                            <td>
                                @if($keg->dokumentasis_count > 0)
                                    <span class="badge bg-success">
                                        {{ $keg->dokumentasis_count }} Foto
                                    </span>
                                @else
                                    <span class="badge bg-danger">Belum ada foto</span>
                                @endif
                            </td>

                            <td>
                                @php
                                    $icons = [
                                        'Instagram' => 'bxl-instagram',
                                        'X'         => 'bxl-twitter',
                                        'TikTok'    => 'bxl-tiktok',
                                        'YouTube'   => 'bxl-youtube',
                                    ];
                            
                                    if (isset($keg->platforms_uploaded)) {
                                        if (is_array($keg->platforms_uploaded)) {
                                            $uploadedPlatforms = $keg->platforms_uploaded;
                                        } else {
                                            $uploadedPlatforms = json_decode($keg->platforms_uploaded, true) ?? [];
                                        }
                                    } else {
                                        $uploadedPlatforms = [];
                                    }
                                @endphp
                            
                                <div class="d-flex gap-3">
                                    @foreach ($icons as $plt => $icon)
                                        <i class="bx {{ $icon }}"
                                           title="{{ $plt }}"
                                           style="font-size:18px;
                                           color: {{ in_array($plt, $uploadedPlatforms) ? '#28a745' : '#adb5bd' }}">
                                        </i>
                                    @endforeach
                                </div>
                            </td>
                            
                            <td>
                                <a href="{{ route('pegawai.kegiatan.show', $keg->id) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada kegiatan yang diinput.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
