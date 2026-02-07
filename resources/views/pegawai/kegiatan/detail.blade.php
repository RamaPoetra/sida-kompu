@extends('layouts.pegawai')

@section('title', 'Detail Kegiatan | Pegawai')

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
                    <i class="bx bx-calendar"></i>
                    {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->translatedFormat('d F Y') }}
                </span>
            </div>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header kegiatan-doc-header">
            <h5 class="mb-0 fw-bold">
                <i class="bx bx-upload"></i> Tambah Dokumentasi
            </h5>
        </div>
        <br>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('pegawai.dokumentasi.store', $kegiatan->id) }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Foto</label>
                        <input type="file" name="foto" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label d-block">Platform</label>
                    
                        @php
                            $platforms = ['Instagram', 'X', 'TikTok', 'YouTube'];
                        @endphp
                    
                        @foreach ($platforms as $plt)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="checkbox"  
                                       name="platform[]"
                                       value="{{ $plt }}"
                                       id="plt_{{ strtolower($plt) }}">
                                <label class="form-check-label" for="plt_{{ strtolower($plt) }}">
                                    {{ $plt }}
                                </label>
                            </div>
                        @endforeach
                    </div>                    

                    <div class="col-md-4">
                        <label class="form-label">Link Publikasi</label>
                        <input type="text"
                               name="link"
                               class="form-control"
                               placeholder="https://...">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Keterangan dokumentasi (opsional)"></textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button class="btn btn-outline-primary">
                            <i class="bx bx-upload"></i> Upload
                        </button>
                    </div>
                </div>
            </form>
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
                    if (is_array($doc->platform)) {
                        $platformDoc = $doc->platform;
                    } elseif (is_string($doc->platform)) {
                        $decoded = json_decode($doc->platform, true);
                        $platformDoc = is_array($decoded) ? $decoded : [$doc->platform];
                    } else {
                        $platformDoc = [];
                    }
                @endphp
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 dokumentasi-card position-relative">
                            <img src="{{ asset('uploads/'.$doc->foto) }}"
                                 class="card-img-top dokumentasi-img preview-foto"
                                 data-src="{{ asset('uploads/'.$doc->foto) }}"
                                 data-keterangan="{{ $doc->keterangan }}"
                                 data-platform="{{ implode(', ', $platformDoc) }}"
                                 style="cursor:pointer">
                                 <div class="dropdown position-absolute top-0 end-0 m-2">
                                    <button class="btn btn-light btn-sm shadow-sm"
                                            data-bs-toggle="dropdown"
                                            onclick="event.stopPropagation()">
                                        ⋮
                                    </button>
                                
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editDokumentasi{{ $doc->id }}"
                                                    onclick="event.stopPropagation()">
                                                Edit Dokumentasi
                                            </button>
                                        </li>

                                        <li>
                                            <form method="POST"
                                                  action="{{ route('pegawai.dokumentasi.destroy', $doc->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger btn-delete">
                                                    Hapus Dokumentasi
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            <div class="card-body p-3">
                                @foreach ($platformDoc as $plt)
                                    <span class="badge badge-platform mb-1 me-1">
                                        {{ $plt }}
                                    </span>
                                @endforeach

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

                    <div class="modal fade" id="editDokumentasi{{ $doc->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <form method="POST"
                                      action="{{ route('pegawai.dokumentasi.update', $doc->id) }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                    
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Dokumentasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                    
                                    <div class="modal-body">
                                        <div class="row g-3">
                    
                                            <div class="col-md-6">
                                                <label class="form-label">Ganti Foto (opsional)</label>
                                                <input type="file" name="foto" class="form-control">
                                                <small class="text-muted">
                                                    Biarkan kosong jika tidak ingin mengganti foto
                                                </small>
                                            </div>
                    
                                            <div class="col-md-6">
                                                <label class="form-label d-block">Platform</label>
                                            
                                                @foreach (['Instagram','X','TikTok','YouTube'] as $plt)
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input"
                                                               type="checkbox"
                                                               name="platform[]"
                                                               value="{{ $plt }}"
                                                               {{ in_array($plt, $platformDoc) ? 'checked' : '' }}
                                                               <label class="form-check-label">{{ $plt }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                    
                                            <div class="col-12">
                                                <label class="form-label">Link Publikasi</label>
                                                <input type="text"
                                                       name="link"
                                                       class="form-control"
                                                       value="{{ $doc->link }}">
                                            </div>
                    
                                            <div class="col-12">
                                                <label class="form-label">Keterangan</label>
                                                <textarea name="keterangan"
                                                          class="form-control"
                                                          rows="2">{{ $doc->keterangan }}</textarea>
                                            </div>
                    
                                        </div>
                                    </div>
                    
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button class="btn btn-primary">
                                            <i class="bx bx-save"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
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

<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="fotoModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <img id="fotoModalImg" class="img-fluid rounded">
                <p class="mt-3 text-muted" id="fotoModalKet"></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.preview-foto').forEach(img => {
    img.addEventListener('click', function () {
        document.getElementById('fotoModalImg').src = this.dataset.src;
        document.getElementById('fotoModalLabel').innerText = this.dataset.platform ?? '';
        document.getElementById('fotoModalKet').innerText = this.dataset.keterangan ?? '';

        new bootstrap.Modal(document.getElementById('fotoModal')).show();
    });
});
</script>

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const form = this.closest('form');
    
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data kegiatan tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#003f88',
                cancelButtonColor: '#6c757d',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
    
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el)
    });
    </script>
              
@endpush
@endsection
