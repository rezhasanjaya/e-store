@extends('templates.main')

@section('content')

<div class="container m-2">
    <div class="card shadow-md">
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="thumbnail" class="form-label">Thumbnail</label>
                    <input
                        type="file"
                        name="thumbnail"
                        id="thumbnail"
                        class="form-control"
                        accept="image/*"
                    >
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="kategori" class="form-control" autocomplete="off" placeholder="Masukkan kategori produk" required>
                </div>

                <div class="mb-3">
                    <label for="produk" class="form-label">Nama Produk</label>
                    <input type="text" name="produk" id="produk" class="form-control" autocomplete="off" placeholder="Masukkan nama produk" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control" autocomplete="off" placeholder="Masukkan harga produk" required>
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" name="stock" id="stock" class="form-control" autocomplete="off" placeholder="Masukkan jumlah stok" required>
                </div>

                <div class="">
                    <button type="submit" class="btn btn-sm btn-outline-success float-end m-2">
                        Simpan
                    </button>
                    <a
                        href="{{ route('products.index') }}"
                        class="btn btn-sm btn-outline-secondary float-end m-2">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('thumbnail').addEventListener('change', function (e) {
    const [file] = e.target.files;
    const existingPreview = document.getElementById('thumbnail-preview');

    if (file) {
        const url = URL.createObjectURL(file);

        if (existingPreview) {
            existingPreview.src = url;
        } else {
            const preview = document.createElement('img');
            preview.id = 'thumbnail-preview';
            preview.src = url;
            preview.classList.add('img-thumbnail', 'mt-2');
            preview.style.maxWidth = '200px';
            e.target.parentNode.appendChild(preview);
        }
    }
});
</script>
@endpush


@endsection
