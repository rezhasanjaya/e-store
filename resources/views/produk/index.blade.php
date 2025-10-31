@extends('templates.main')

@section('content')

<div class="container mt-3">
    <div class="mb-2 mt-3">
        <a
            href="{{ route('products.create') }}"
            class="btn btn-sm btn-success float-end">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>
    <div>
        <table class="table table-bordered" id="products-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Thumbnail</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

        </table>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    const table = $('#products-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('products.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'thumbnail', name: 'thumbnail', orderable: false, searchable: false },
            { data: 'produk', name: 'produk' },
            { data: 'kategori', name: 'kategori' },
            { data: 'harga', name: 'harga' },
            { data: 'stock', name: 'stock' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    $('#products-table').on('click', '.delete-button', function() {
        const uuid = $(this).data('uuid');

        Swal.fire({
            title: 'Yakin ingin menghapus produk ini?',
            text: 'Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/products/' + uuid,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar.',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function() {
                        Swal.close();
                        toastr.success('Produk berhasil dihapus!', 'Sukses');
                        $('#products-table').DataTable().ajax.reload();
                    },
                    error: function() {
                        Swal.close();
                        toastr.error('Terjadi kesalahan saat menghapus produk.', 'Gagal');
                    }
                });
            }
        });
    });
});

</script>
@endpush
@endsection
