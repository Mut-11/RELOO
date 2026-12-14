@extends('layouts.app')

@section('title', 'Checkout COD — RELOO')

@section('content')
<main class="container py-4 py-lg-5">
    <a href="{{ route('products.show', $product) }}" class="reloo-link small text-decoration-none">← Kembali ke produk</a>
    <x-page-header
        class="mt-3"
        eyebrow="Checkout COD"
        title="Tinjau pesanan"
        description="Pembayaran tunai saat bertemu di titik kampus PCR."
    />

    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <section class="card surface-card reloo-card p-3 p-md-4">
                @php($cover = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
                <div class="d-flex gap-3 align-items-start">
                    @if($cover)<img class="direct-checkout-image" src="{{ $cover->url() }}" alt="{{ $product->title }}">@else<div class="direct-checkout-image product-placeholder d-flex align-items-center justify-content-center">RELOO</div>@endif
                    <div class="min-w-0"><h2 class="h5 fw-bold mb-1">{{ $product->title }}</h2><p class="small text-muted-reloo mb-2">Penjual: {{ $product->seller->name }} · {{ $product->category->name }}</p><span class="badge rounded-pill text-bg-light border">{{ $product->condition->label() }}</span></div>
                </div>
                <div class="d-flex justify-content-between gap-3 border-top mt-4 pt-3"><span>Harga satuan</span><strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong></div>
                <div class="small text-muted-reloo mt-2">Stok tersedia: {{ $product->stock }}</div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="card surface-card reloo-card p-3 p-md-4">
                <form method="POST" action="{{ route('checkout.store') }}" class="d-grid gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div><label for="quantity" class="form-label fw-semibold">Jumlah</label><input id="quantity" name="quantity" type="number" class="form-control @error('quantity') is-invalid @enderror" min="1" max="{{ $product->stock }}" value="{{ old('quantity', 1) }}" required>@error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div><label for="meeting-point" class="form-label fw-semibold">Titik pertemuan</label><select id="meeting-point" name="meeting_point_id" class="form-select @error('meeting_point_id') is-invalid @enderror" required><option value="">Pilih titik pertemuan kampus</option>@foreach($meetingPoints as $meetingPoint)<option value="{{ $meetingPoint->id }}" @selected(old('meeting_point_id') == $meetingPoint->id)>{{ $meetingPoint->name }}@if($meetingPoint->location_detail) — {{ $meetingPoint->location_detail }}@endif</option>@endforeach</select>@error('meeting_point_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    @if($meetingPoints->isEmpty())<p class="small text-danger mb-0">Belum ada titik pertemuan aktif. Checkout belum dapat dilakukan.</p>@endif
                    <div class="d-flex justify-content-between align-items-center border-top pt-3"><span class="fw-semibold">Total COD</span><strong id="direct-total" class="h5 text-primary mb-0">Rp{{ number_format($product->price, 0, ',', '.') }}</strong></div>
                    <p class="small text-muted-reloo mb-0">Bayar saat serah terima. Waktu dan lokasi serah terima dapat disepakati kembali melalui Chat.</p>
                    <button class="btn btn-primary btn-lg" type="submit" @disabled($meetingPoints->isEmpty())>Buat Pesanan</button>
                </form>
            </section>
        </div>
    </div>
</main>
<script>
    (() => {
        const quantity = document.getElementById('quantity');
        const total = document.getElementById('direct-total');
        const price = {{ (int) $product->price }};
        const update = () => { total.textContent = `Rp${new Intl.NumberFormat('id-ID').format(price * Math.max(1, Number(quantity.value) || 1))}`; };
        quantity.addEventListener('input', update);
    })();
</script>
@endsection
