@php
    $filters = $filters ?? [];
    $sort = $filters['sort'] ?? 'latest';
    $active = collect($filters)->except('sort')->filter(fn ($v) => filled($v))->all();
    // Outerwear dan Sneakers belum jadi kategori: sementara mencari judul produk.
    $chips = [
        'Semua' => [],
        'Baru dengan Tag' => ['condition' => 'baru_dengan_tag'],
        'Sangat Baik' => ['condition' => 'jarang_dipakai'],
        'Under 100rb' => ['max_price' => '99999'],
        'Outerwear' => ['q' => 'jaket'],
        'Sneakers' => ['q' => 'sneakers'],
    ];
@endphp

<div class="rt">
    <div class="rt-chips" aria-label="Filter cepat">
        @foreach ($chips as $label => $params)
            @php($on = request()->routeIs('catalog.index') && array_map('strval', $active) == $params)
            <a class="rt-chip" href="{{ route('catalog.index', $params + ($sort !== 'latest' ? ['sort' => $sort] : [])) }}" @if ($on) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </div>
    <form method="GET" action="{{ route('catalog.index') }}" class="rt-sort">
        @foreach ($active as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
        <label class="visually-hidden" for="sort">Urutkan</label>
        <select id="sort" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="latest" @selected($sort === 'latest')>Urutkan: Terbaru</option>
            <option value="cheapest" @selected($sort === 'cheapest')>Harga Terendah</option>
            <option value="expensive" @selected($sort === 'expensive')>Harga Tertinggi</option>
        </select>
        <noscript><button type="submit" class="btn btn-sm btn-primary">Urutkan</button></noscript>
    </form>
</div>
