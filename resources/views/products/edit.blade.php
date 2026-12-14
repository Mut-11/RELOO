@extends('layouts.app')

@section('title', 'Edit Produk — RELOO')

@section('content')
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <a href="{{ route('my-products.index') }}" class="reloo-link text-decoration-none small d-inline-block mb-3">← Produk saya</a>
            <x-page-header
                eyebrow="Kelola postingan"
                title="Edit produk"
                description="Perbarui informasi dan foto produk."
            />
            <form method="POST" action="{{ route('my-products.update', $product) }}" enctype="multipart/form-data" class="card surface-card reloo-card p-4 p-md-5">
                @csrf
                @method('PUT')
                @include('products._form', ['product' => $product, 'categories' => $categories])
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('my-products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button class="btn btn-primary px-4" type="submit">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
