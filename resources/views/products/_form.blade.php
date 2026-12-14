@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Judul produk</label>
    <input id="title" name="title" type="text" value="{{ old('title', $product?->title) }}" class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">Deskripsi</label>
    <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" maxlength="10000" required>{{ old('description', $product?->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="price" class="form-label fw-semibold">Harga (rupiah)</label>
        <input id="price" name="price" type="number" value="{{ old('price', $product?->price) }}" class="form-control @error('price') is-invalid @enderror" min="1" step="1" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="category_id" class="form-label fw-semibold">Kategori</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @if ($product && ! $categories->contains('id', $product->category_id))
                <option value="{{ $product->category_id }}" @selected((string) old('category_id', $product->category_id) === (string) $product->category_id)>{{ $product->category->name }} (nonaktif)</option>
            @endif
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="condition" class="form-label fw-semibold">Kondisi barang</label>
        <select id="condition" name="condition" class="form-select @error('condition') is-invalid @enderror" required>
            <option value="">Pilih kondisi barang</option>
            @foreach (\App\Enums\ProductCondition::cases() as $condition)
                <option value="{{ $condition->value }}" @selected(old('condition', $product?->condition->value ?? '') === $condition->value)>{{ $condition->label() }}</option>
            @endforeach
        </select>
        @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="stock" class="form-label fw-semibold">Stok</label>
        <input id="stock" name="stock" type="number" value="{{ old('stock', $product?->stock ?? 1) }}" class="form-control @error('stock') is-invalid @enderror" min="0" max="9999" step="1" required>
        <div class="form-text">Default produk preloved adalah 1. Stok dapat disesuaikan.</div>
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@if ($product)
    <div class="mb-3">
        <label class="form-label fw-semibold">Foto saat ini</label>
        <div class="row row-cols-2 row-cols-md-4 g-3">
            @foreach ($product->images as $image)
                <div class="col">
                    <div class="border rounded-3 p-2 h-100">
                        <img class="w-100 product-gallery-thumb" src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} {{ $product->title }}">
                        <div class="form-check mt-2">
                            <input id="primary-{{ $image->id }}" name="primary_existing" type="radio" value="{{ $image->id }}" class="form-check-input" @checked(old('primary_existing', $image->is_primary ? $image->id : null) == $image->id)>
                            <label for="primary-{{ $image->id }}" class="form-check-label small">Foto utama</label>
                        </div>
                        <div class="form-check">
                            <input id="remove-{{ $image->id }}" name="remove_images[]" type="checkbox" value="{{ $image->id }}" class="form-check-input" @checked(in_array((string) $image->id, old('remove_images', []), true))>
                            <label for="remove-{{ $image->id }}" class="form-check-label small text-danger">Hapus foto</label>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @error('primary_existing')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        @error('remove_images.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
@endif

<div class="mb-1">
    <label for="images" class="form-label fw-semibold">{{ $product ? 'Tambah foto produk' : 'Foto produk' }}</label>
    <input id="images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" @required(! $product)>
    <div class="form-text">Format JPG, PNG, atau WebP. Maksimal 8 foto, ukuran setiap foto 5 MB. {{ $product ? 'Jika menambah foto, foto pertama menjadi foto utama.' : 'Foto pertama menjadi foto utama.' }}</div>
    @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
