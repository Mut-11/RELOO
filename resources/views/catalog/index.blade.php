@extends('layouts.app')

@section('title', 'Katalog — RELOO')

@section('content')
<main class="rl-wrap py-3">
    <div class="rs">
        <p>Bayar tunai saat serah terima. Cek barangnya dulu di titik temu kampus.</p>
    </div>

    @include('catalog._toolbar')

    <details class="rf" @if ($errors->any()) open @endif>
        <summary>Filter lainnya</summary>
        <form method="GET" action="{{ route('catalog.index') }}" class="rf-form">
                @if (! empty($filters['q']))
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                @endif
                
                <div class="mb-3">
                    <label for="category" class="form-label small fw-semibold">Kategori</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="condition" class="form-label small fw-semibold">Kondisi</label>
                    <select id="condition" name="condition" class="form-select">
                        <option value="">Semua kondisi</option>
                        @foreach ($conditions as $condition)
                            <option value="{{ $condition->value }}" @selected(($filters['condition'] ?? '') === $condition->value)>{{ $condition->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Rentang Harga (Rp)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input id="min_price" name="min_price" type="number" min="0" value="{{ $filters['min_price'] ?? '' }}" class="form-control" placeholder="Min">
                        </div>
                        <div class="col-6">
                            <input id="max_price" name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}" class="form-control" placeholder="Maks">
                        </div>
                    </div>
                </div>

                @if (! empty($filters['sort']))
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                @endif

                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit">Terapkan Filter</button>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
    </details>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">Periksa kembali filter yang dipilih.</div>
    @endif

    <h1 class="rh">{{ filled($filters['q'] ?? null) ? 'Hasil untuk “'.$filters['q'].'”' : 'Katalog' }}</h1>
    @if ($products->isEmpty())
        <x-empty-state icon="search" title="Produk belum ditemukan" description="Coba kata kunci atau filter yang berbeda." />
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
            @foreach ($products as $product)
                <div class="col">@include('components.product-card', ['product' => $product])</div>
            @endforeach
        </div>
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</main>
@endsection
