@php
    $img = json_decode($pro->images, true) ?? [];
    $productUrl = route('detailProduct', [
        'cate' => $pro->cate_slug,
        'type' => $pro->type_slug ? $pro->type_slug : 'loai',
        'id' => $pro->slug,
    ]);
    $originalPrice = (float) $pro->price;
    $salePrice = (float) $pro->discount;
    if ((int) ($pro->status_variant ?? 0) === 1 && isset($pro->variant_first_price) && (float) $pro->variant_first_price > 0) {
        $salePrice = (float) $pro->variant_first_price;
    }
@endphp

<a href="{{ $productUrl }}" class="buy-together-card">
    <div class="buy-together-card__img">
        <img src="{{ $img[0] ?? '' }}" alt="{{ $pro->name }}" loading="lazy" decoding="async">
    </div>
    <div class="buy-together-card__body">
        <p class="buy-together-card__name">{{ $pro->name }}</p>
        @if ($salePrice > 0 || $originalPrice > 0)
            <p class="buy-together-card__price">
                @if ($salePrice > 0)
                    {{ number_format($salePrice) }}₫
                @elseif ($originalPrice > 0)
                    {{ number_format($originalPrice) }}₫
                @endif
            </p>
        @endif
    </div>
</a>
