@extends('layouts.admin')

@section('title', 'Data Pegawai | Admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    
    <div class="mb-4">
        <h4 class="fw-bold mb-1 text-primary">Data Pegawai</h4>
        <small class="text-muted">
            Daftar pegawai yang terdaftar dalam sistem
        </small>
    </div>

    <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold text-dark">Daftar Pegawai</h6>

            <a href="{{ route('admin.pegawai.create') }}"
               class="btn btn-sm btn-outline-warning">
                <i class="bx bx-plus"></i> Tambah
            </a>
        </div>
        <br>

        <div class="card-body">

            <div class="table-responsive">
                <table id="pegawaiTable" class="table table-sm table-hover nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pegawai as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nip }}</td>
                            <td class="fw-medium">{{ $item->name }}</td>
                            <td class="text-muted">{{ $item->email }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.pegawai.edit', $item->id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form action="{{ route('admin.pegawai.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger btn-delete">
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
        $('#pegawaiTable').DataTable({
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
            text: "Data pegawai tidak bisa dikembalikan!",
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
