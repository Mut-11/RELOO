@extends('layouts.app')

@section('title', 'Produk Saya — RELOO')

@section('content')
<main class="container py-4 py-lg-5">
    <x-page-header
        eyebrow="Area penjual"
        title="Produk Saya"
        description="Kelola informasi, foto, harga, dan ketersediaan produk yang Anda jual."
    >
        <x-slot:actions>
            <a href="{{ route('my-products.create') }}" class="btn btn-primary">+ Pasang Produk</a>
        </x-slot:actions>
    </x-page-header>

    @if ($products->isEmpty())
        <x-empty-state
            icon="package"
            title="Belum ada produk"
            description="Buat postingan pertama dan tampilkan langsung di katalog RELOO."
        >
            <x-slot:action>
                <a href="{{ route('my-products.create') }}" class="btn btn-primary">Pasang Produk</a>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h6 fw-bold mb-0">Daftar produk</h2>
            <span class="small text-muted-reloo">{{ $products->total() }} produk</span>
        </div>
        <div class="seller-products-list d-flex flex-column gap-3">
            @foreach ($products as $product)
                @php
                    $cover = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                    $statusValue = $product->trashed() ? 'hidden' : ($product->status->value === 'active' && $product->stock < 1 ? 'sold' : $product->status);
                    $statusLabel = $product->trashed()
                        ? 'Dihapus dari katalog'
                        : ($product->status->value === 'active'
                            ? ($product->stock > 0 ? 'Aktif' : 'Stok habis')
                            : ($product->status->value === 'hidden' ? 'Disembunyikan Admin' : 'Nonaktif'));
                @endphp
                <article class="card seller-product-row reloo-card">
                    <a href="{{ route('products.show', $product) }}" class="seller-product-row-image" aria-label="Lihat detail {{ $product->title }}">
                        @if ($cover)
                            <img src="{{ $cover->url() }}" alt="{{ $product->title }}">
                        @else
                            <span class="product-placeholder">RELOO</span>
                        @endif
                    </a>
                    <div class="seller-product-row-info">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <x-status-badge :status="$statusValue" :label="$statusLabel" />
                            <span class="small text-muted-reloo">Stok {{ $product->stock }}</span>
                        </div>
                        <a class="seller-product-row-title" href="{{ route('products.show', $product) }}">{{ $product->title }}</a>
                        <div class="seller-manage-meta">{{ $product->category->name }} · {{ $product->condition->label() }}</div>
                        <div class="seller-manage-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                        @if ($product->moderation_note)
                            <div class="seller-manage-note mt-2"><strong>Catatan Admin</strong><p>{{ $product->moderation_note }}</p></div>
                        @endif
                        @if ($product->trashed())
                            <div class="seller-manage-locked mt-2">Produk sudah dikeluarkan dari katalog publik sehingga pengeditan dinonaktifkan. Periksa alasan Admin dan ajukan banding jika diperlukan.</div>
                        @endif
                    </div>
                    <div class="seller-product-row-actions">
                        @unless ($product->trashed())
                            <a class="btn btn-primary" href="{{ route('my-products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('my-products.destroy', $product) }}" data-confirm="Hapus produk ini?" data-confirm-label="Ya, Hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        @endunless
                        @if ($product->moderation_note && ($product->trashed() || $product->status !== \App\Enums\ProductStatus::Active))
                            <a class="btn btn-outline-warning" href="{{ route('appeals.create', $product) }}">Ajukan Banding</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</main>
@endsection
