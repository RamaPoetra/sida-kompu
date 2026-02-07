@extends('layouts.admin')

@section('title', 'Detail Kegiatan | Admin')

@section('content')
<div class="container-xxl container-p-y">

    <div class="card mb-4 shadow-sm kegiatan-header">
        <div class="card-body">
            <h3 class="fw-bold mb-2 kegiatan-title">
                {{ $kegiatan->nama_kegiatan }}
            </h3>

            <p class="text-muted mb-3">
                {{ $kegiatan->deskripsi }}
            </p>

            <div class="d-flex flex-wrap gap-3 kegiatan-meta">
                <span>
                    <i class="bx bx-user"></i>
                    {{ $kegiatan->user->name }}
                </span>

                <span>
                    <i class="bx bx-calendar"></i>
                    {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->translatedFormat('d F Y') }}
                </span>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header kegiatan-doc-header">
            <h5 class="mb-0 fw-bold">
                <i class="bx bx-image-alt"></i> Dokumentasi Kegiatan
            </h5>
        </div>
<br>
        <div class="card-body">
            <div class="row g-4">
                @forelse($kegiatan->dokumentasis as $doc)

                @php
                    $platformText = is_array($doc->platform)
                        ? implode(', ', $doc->platform)
                        : $doc->platform;
                @endphp

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 dokumentasi-card">
                        <img src="{{ asset('uploads/'.$doc->foto) }}"
                            class="card-img-top dokumentasi-img preview-foto"
                            data-src="{{ asset('uploads/'.$doc->foto) }}"
                            data-keterangan="{{ $doc->keterangan }}"
                            data-platform="{{ $platformText }}"
                            alt="Dokumentasi"
                            style="cursor: pointer;">

                        <div class="card-body p-3">
                            <span class="badge badge-platform mb-2">
                                {{ $platformText }}
                            </span>

                            @if($doc->keterangan)
                                <p class="small text-muted mb-2">
                                    {{ $doc->keterangan }}
                                </p>
                            @endif

                            @if($doc->link)
                                <a href="{{ $doc->link }}"
                                target="_blank"
                                class="btn btn-sm btn-outline-primary w-100">
                                    <i class="bx bx-link-external"></i> Buka Link
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                @empty

                    <div class="col-12">
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-image bx-lg mb-2"></i>
                            <p>Belum ada dokumentasi kegiatan</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="fotoModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <img id="fotoModalImg"
                     src=""
                     class="img-fluid rounded"
                     alt="Preview">
                <p class="mt-3 text-muted" id="fotoModalKet"></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.preview-foto').forEach(img => {
    img.addEventListener('click', function () {
        const src = this.dataset.src;
        const keterangan = this.dataset.keterangan ?? '';
        const platform = this.dataset.platform ?? '';

        document.getElementById('fotoModalImg').src = src;
        document.getElementById('fotoModalLabel').innerText = platform;
        document.getElementById('fotoModalKet').innerText = keterangan;

        const modal = new bootstrap.Modal(
            document.getElementById('fotoModal')
        );
        modal.show();
    });
});
</script>
@endpush
@endsection
