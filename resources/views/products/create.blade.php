@extends('layouts.app')

@section('title', 'Pasang Produk — RELOO')

@section('content')
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <a href="{{ route('my-products.index') }}" class="reloo-link text-decoration-none small d-inline-block mb-3">← Produk saya</a>
            <x-page-header
                eyebrow="Postingan baru"
                title="Pasang produk"
                description="Produk langsung aktif dan tampil di katalog setelah diposting."
            />
            <form method="POST" action="{{ route('my-products.store') }}" enctype="multipart/form-data" class="card surface-card reloo-card p-4 p-md-5">
                @csrf
                @include('products._form', ['product' => null, 'categories' => $categories])
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('my-products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button class="btn btn-primary px-4" type="submit">Posting produk</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
