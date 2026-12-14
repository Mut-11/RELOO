@extends('layouts.app')

@section('title', 'RELOO — Marketplace Mahasiswa PCR')

@section('content')
<main class="rl-wrap py-3">
    <div class="rs">
        <p>Bayar tunai saat serah terima. Cek barangnya dulu di titik temu kampus.</p>
        <span>
            <a href="{{ route('my-products.create') }}">Jual Barang</a>
            <a href="{{ route('catalog.index') }}">Lihat Produk</a>
        </span>
    </div>

    <nav class="rk" aria-label="Jelajahi kategori">
        <span>Jelajahi kategori</span>
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>
        @endforeach
    </nav>

    @include('catalog._toolbar')

    <h1 class="rh">Produk terbaru</h1>
    @if ($latestProducts->isEmpty())
        <x-empty-state icon="package" title="Belum ada produk aktif" description="Jadilah yang pertama menjual barang di RELOO." />
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
            @foreach ($latestProducts as $product)
                <div class="col">@include('components.product-card', ['product' => $product])</div>
            @endforeach
        </div>
    @endif
</main>
@endsection
