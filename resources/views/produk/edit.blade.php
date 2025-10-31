@extends('templates.main')

@section('content')

<div class="container m-2">
    <div class="card shadow-md">
        <div class="card-body">
            <form action="{{ route('products.update', $product->uuid) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="thumbnail" class="form-label">Thumbnail</label>
                    <input
                        type="file"
                        name="thumbnail"
                        id="thumbnail"
                        class="form-control @error('thumbnail') is-invalid @enderror"
                        accept="image/*"
                    >
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($product->thumbnail)
                        <img
                            id="thumbnail-preview"
                            src="{{ asset('storage/products/' . $product->thumbnail) }}"
                            class="img-thumbnail mt-2"
                            style="max-width: 200px;"
                        >
                    @endif
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input
                        type="text"
                        name="kategori"
                        id="kategori"
                        value="{{ old('kategori', $product->kategori) }}"
                        class="form-control @error('kategori') is-invalid @enderror"
                        autocomplete="off"
                        placeholder="Masukkan kategori produk"
                        required
                    >
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="produk" class="form-label">Nama Produk</label>
                    <input
                        type="text"
                        name="produk"
                        id="produk"
                        value="{{ old('produk', $product->produk) }}"
                        class="form-control @error('produk') is-invalid @enderror"
                        autocomplete="off"
                        placeholder="Masukkan nama produk"
                        required
                    >
                    @error('produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input
                        type="number"
                        name="harga"
                        id="harga"
                        value="{{ old('harga', $product->harga) }}"
                        class="form-control @error('harga') is-invalid @enderror"
                        autocomplete="off"
                        placeholder="Masukkan harga produk"
                        required
                    >
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">Stok</label>
                    <input
                        type="number"
                        name="stock"
                        id="stock"
                        value="{{ old('stock', $product->stock) }}"
                        class="form-control @error('stock') is-invalid @enderror"
                        autocomplete="off"
                        placeholder="Masukkan jumlah stok"
                        required
                    >
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="">
                    <button type="submit" class="btn btn-sm btn-outline-success float-end m-2">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary float-end m-2">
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
    const preview = document.getElementById('thumbnail-preview');

    if (file) {
        const url = URL.createObjectURL(file);
        if (preview) {
            preview.src = url;
        } else {
            const img = document.createElement('img');
            img.id = 'thumbnail-preview';
            img.src = url;
            img.classList.add('img-thumbnail', 'mt-2');
            img.style.maxWidth = '200px';
            e.target.parentNode.appendChild(img);
        }
    }
});
</script>
@endpush

@endsection
