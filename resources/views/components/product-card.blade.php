@php
    $cardImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
    $isSold = $product->stock < 1;
    // Belum ada kolom username, jadi dibentuk dari nama penjual.
    $handle = \Illuminate\Support\Str::slug($product->seller->name, '') ?: 'penjual';
@endphp

<article class="rc">
    <a href="{{ route('products.show', $product) }}" class="product-card-link">
        <span class="rc-photo">
            @if ($cardImage)
                <img src="{{ $cardImage->url() }}" alt="{{ $product->title }}" loading="lazy">
            @else
                <span class="rc-empty">Belum ada foto</span>
            @endif
            @if ($isSold)<span class="rc-sold">Terjual</span>@endif
        </span>
        <span class="rc-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        <span class="rc-title">{{ $product->title }}</span>
        <span class="rc-meta">{{ $product->category->name }} · {{ $product->condition->label() }}</span>
        <span class="rc-seller">
            @include('components.user-avatar', ['user' => $product->seller, 'size' => 'sm'])
            <span>{{ '@'.$handle }}</span>
        </span>
    </a>
    <button type="button" class="rc-wish" disabled title="Wishlist segera hadir" aria-label="Simpan ke wishlist (segera hadir)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M12 20s-8-4.6-8-10.4A4.4 4.4 0 0 1 12 7a4.4 4.4 0 0 1 8 2.6C20 15.4 12 20 12 20Z"/></svg>
    </button>
</article>
