@extends('layouts.pegawai')

@section('title', 'Data Kegiatan | Pegawai')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y px-2 px-md-4">
    
    <div class="mb-4">
        <h4 class="fw-bold mb-1 text-primary">Data Kegiatan</h4>
        <small class="text-muted">
            Daftar kegiatan yang telah Anda input
        </small>
    </div>

    <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
        <br>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bx bx-check-circle me-1"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table id="kegiatanTable" class="table table-sm table-hover nowrap">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Kegiatan</th>
                            <th width="140">Tanggal</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kegiatans as $kegiatan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-medium">
                                {{ $kegiatan->nama_kegiatan }}
                            </td>

                            <td class="text-muted">
                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d M Y') }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('pegawai.kegiatan.show', $kegiatan->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   data-bs-toggle="tooltip"
                                   title="Detail">
                                    <i class="bx bx-show"></i>
                                </a>

                                <a href="{{ route('pegawai.kegiatan.edit', $kegiatan->id) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   data-bs-toggle="tooltip"
                                   title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form action="{{ route('pegawai.kegiatan.destroy', $kegiatan->id) }}"
                                      method="POST"
                                      class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger btn-delete"
                                            data-bs-toggle="tooltip"
                                            title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    $('#kegiatanTable').DataTable({
        responsive: true,
        autoWidth: false,
        scrollX: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                next: "›",
                previous: "‹"
            }
        }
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
            confirmButtonText: 'Ya, hapus',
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
