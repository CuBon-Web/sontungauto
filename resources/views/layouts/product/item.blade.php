@php
    $img = json_decode($pro->images, true) ?? [];
    $productUrl = route('detailProduct', [
        'cate' => $pro->cate_slug,
        'type' => $pro->type_slug ? $pro->type_slug : 'loai',
        'id' => $pro->slug,
    ]);

    $originalPrice = (float) $pro->price;
    $salePrice = (float) $pro->discount;
    $isVariantProduct = (int) ($pro->status_variant ?? 0) === 1;
    $variantFirstPrice = isset($pro->variant_first_price) ? (float) $pro->variant_first_price : null;

    if ($isVariantProduct) {
        if ($variantFirstPrice === null && !isset($pro->variant_first_price)) {
            attachVariantPricesToProducts(collect([$pro]));
            $variantFirstPrice = isset($pro->variant_first_price) ? (float) $pro->variant_first_price : null;
        }
        if ($variantFirstPrice > 0) {
            $salePrice = $variantFirstPrice;
        }
    }

    $discountPercent = 0;
    if ($originalPrice > 0 && $salePrice > 0 && $salePrice < $originalPrice) {
        $discountPercent = 100 - ceil(($salePrice / $originalPrice) * 100);
    }
@endphp

<div class="product-card hover-btn">
    <div class="product-card-img double-img">
        <a href="{{$productUrl}}">
            <img src="{{ $img[0] ?? '' }}" alt="{{$pro->name}}" class="img1" loading="lazy" decoding="async">
            @if (count($img) > 1)
                <img src="{{$img[1]}}" alt="{{$pro->name}}" class="img2" loading="lazy" decoding="async">
            @endif
            @if ($discountPercent > 0)
                <div class="batch">
                    <span>-{{$discountPercent}}%</span>
                </div>
            @endif
        </a>
        <div class="overlay">
            <div class="cart-area">
                <button
                    type="button"
                    class="hover-btn3 add-cart-btn quick-add-cart-btn"
                    data-product-id="{{ $pro->id }}"
                    data-has-variant="{{ (int) $pro->status_variant === 1 ? 1 : 0 }}"
                    data-fallback-price="{{ (int) $salePrice }}"
                    data-product-url="{{ $productUrl }}"
                    data-product-image="{{ $img[0] ?? '' }}"
                    data-quickview-url="{{ route('quickview', ['id' => $pro->id]) }}"
                ><i class="bi bi-bag-check"></i> Thêm giỏ hàng</button>
            </div>
        </div>
        <div class="view-and-favorite-area">
         <ul>
         </ul>
     
     </div>
    </div>
    <div class="product-card-content">
        <h6><a href="{{$productUrl}}" class="hover-underline">{{$pro->name}}</a></h6>
        @if ($salePrice > 0 || $originalPrice > 0)
        <p class="price">
            @if ($salePrice > 0)
                {{number_format($salePrice)}}₫
            @elseif ($originalPrice > 0)
                {{number_format($originalPrice)}}₫
            @endif
            @if ($originalPrice > 0 && $salePrice > 0 && $salePrice < $originalPrice)
                <del>{{number_format($originalPrice)}}₫</del>
            @endif
        </p>
        @endif
    </div>
    <span class="for-border"></span>
</div>
