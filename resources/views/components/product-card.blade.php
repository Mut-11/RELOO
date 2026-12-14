@php
    $cardImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
@endphp

<article class="card product-card h-100">
    <a href="{{ route('products.show', $product) }}" class="product-card-link">
        <span class="product-card-image">
            @if ($cardImage)
                <img src="{{ $cardImage->url() }}" alt="{{ $product->title }}" loading="lazy">
            @else
                <span class="product-placeholder">RELOO</span>
            @endif
        </span>
        <span class="card-body d-flex flex-column">
            <span class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge rounded-pill text-bg-light border">{{ $product->condition->label() }}</span>
                <span class="small text-muted-reloo text-truncate">{{ $product->category->name }}</span>
            </span>
            <span class="product-card-title">{{ $product->title }}</span>
            <span class="product-card-price fs-5 fw-bold mt-auto">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
            <span class="small text-muted-reloo mt-2">{{ $product->seller->name }}</span>
        </span>
    </a>
</article>
