@extends('layouts.main.master')
@section('title')
    {{ $product->seo_title ? $product->seo_title : $product->name }}
@endsection
@section('description')
    {{ $product->meta_description ? $product->meta_description : languageName($product->description) }}
@endsection
@section('image')
    @php
        $img = json_decode($product->images);
        $ungdung = json_decode($product->preserve);
    @endphp
    {{ url('' . $img[0]) }}
@endsection
@section('schema')
    @php
        $cleanText = function ($value) {
            $text = (string) $value;
            // Remove zero-width chars that usually appear from copy/paste.
            return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $text);
        };
        $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $toAbsoluteUrl = function ($path) {
            $value = trim((string) $path);
            if ($value === '') {
                return null;
            }
            if (preg_match('/^https?:\/\//i', $value)) {
                return $value;
            }
            return url($value);
        };

        $productUrl = url()->current();
        $homeUrl = route('home');
        $siteUrl = url('/');
        $categoryUrl = !empty($product->cate_slug) ? route('allListProCate', ['danhmuc' => $product->cate_slug]) : null;
        $siteName = $cleanText(config('app.name', 'Website'));
        $productName = $cleanText($product->name ?? '');
        $productDescription = $cleanText($product->meta_description ?: strip_tags(languageName($product->description)));
        $categoryName = $cleanText(optional($product->cate)->name ?? '');
        $sku = $cleanText($product->sku ?? '');
        $allImages = array_values(array_filter(array_map($toAbsoluteUrl, (array) $img)));
        $primaryImage = $allImages[0] ?? null;

        $price = (float) ($product->price ?? 0);
        $discount = (float) ($product->discount ?? 0);
        $offerPrice = $discount > 0 && $discount < $price ? $discount : $price;
        if ($offerPrice <= 0) {
            $offerPrice = $discount > 0 ? $discount : $price;
        }

        $schemaGraph = [
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '#website',
                'url' => $siteUrl,
                'name' => $siteName,
                'inLanguage' => 'vi-VN',
            ],
            [
                '@type' => 'Organization',
                '@id' => $siteUrl . '#organization',
                'name' => $siteName,
                'url' => $siteUrl,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $productUrl . '#breadcrumb',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Trang chủ',
                        'item' => $homeUrl,
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $categoryName !== '' ? $categoryName : 'Sản phẩm',
                        'item' => $categoryUrl ?: route('allProduct'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $productName,
                        'item' => $productUrl,
                    ],
                ],
            ],
            [
                '@type' => 'Product',
                '@id' => $productUrl . '#product',
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $productUrl,
                ],
                'name' => $productName,
                'description' => $productDescription,
                'url' => $productUrl,
                'sku' => $sku !== '' ? $sku : null,
                'category' => $categoryName !== '' ? $categoryName : null,
                'image' => $allImages,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $siteName,
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $productUrl,
                    'priceCurrency' => 'VND',
                    'price' => $offerPrice > 0 ? number_format($offerPrice, 0, '.', '') : null,
                    'availability' => 'https://schema.org/InStock',
                    'itemCondition' => 'https://schema.org/NewCondition',
                    'seller' => [
                        '@type' => 'Organization',
                        '@id' => $siteUrl . '#organization',
                    ],
                ],
            ],
        ];

        if (!empty($primaryImage)) {
            $schemaGraph[1]['logo'] = [
                '@type' => 'ImageObject',
                'url' => $primaryImage,
            ];
        }

        if (empty($schemaGraph[3]['image'])) {
            unset($schemaGraph[3]['image']);
        }
        if (empty($schemaGraph[3]['sku'])) {
            unset($schemaGraph[3]['sku']);
        }
        if (empty($schemaGraph[3]['category'])) {
            unset($schemaGraph[3]['category']);
        }
        if (empty($schemaGraph[3]['offers']['price'])) {
            unset($schemaGraph[3]['offers']);
        }
    @endphp
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $schemaGraph], $jsonFlags) !!}</script>
@endsection
@section('css')
@endsection
@section('js')
    <script src="{{ asset('frontend/js/quickview-cart.js') }}"></script>
    <script>
        (function($) {
            "use strict";

            function showDetailNotify(message, type) {
                var toastId = "detail-mini-notify";
                var $oldToast = $("#" + toastId);
                if ($oldToast.length) {
                    $oldToast.remove();
                }

                var bgColor = type === "error" ? "#dc3545" : "#198754";
                var $toast = $(
                    '<div id="' +
                    toastId +
                    '" style="position:fixed;top:18px;right:18px;z-index:99999;background:' +
                    bgColor +
                    ';color:#fff;padding:8px 12px;border-radius:6px;font-size:13px;line-height:1.3;box-shadow:0 4px 14px rgba(0,0,0,.18);max-width:260px;">' +
                    message +
                    "</div>"
                );

                $("body").append($toast);
                setTimeout(function() {
                    $toast.fadeOut(180, function() {
                        $(this).remove();
                    });
                }, 1600);
            }

            function getCsrfToken() {
                return $('meta[name="csrf-token"]').attr("content") || "";
            }

            function getDetailPayload() {
                var $actions = $("#detail-product-actions");
                var $content = $actions.closest(".shop-details-content");
                var quantity = parseInt($content.find(".quantity__input").first().val(), 10);
                var safeQuantity = Number.isNaN(quantity) || quantity < 1 ? 1 : quantity;
                var hasVariant = Number($actions.data("has-variant")) === 1;
                var variant = hasVariant ? String($("#detail-selected-variant").val() || "") : "";
                var price = hasVariant ? Number($actions.data("variant-price") || 0) : 0;

                return {
                    product_id: Number($actions.data("product-id") || 0),
                    quantity: safeQuantity,
                    variant: variant,
                    price: price,
                };
            }

            function postDetailAddToCart(payload, done) {
                var addCartUrl = $("#detail-product-actions").data("add-cart-url");
                if (!addCartUrl || !payload.product_id) {
                    if (typeof done === "function") {
                        done({
                            status: 422
                        });
                    }
                    return;
                }

                $.ajax({
                    url: addCartUrl,
                    method: "POST",
                    dataType: "json",
                    headers: {
                        "X-CSRF-TOKEN": getCsrfToken(),
                    },
                    data: payload,
                    success: function(res) {
                        if (window.MiniCartDomUpdater && typeof window.MiniCartDomUpdater.setCart ===
                            "function") {
                            window.MiniCartDomUpdater.setCart(res);
                        }
                        if (typeof done === "function") {
                            done(null, res);
                        }
                    },
                    error: function(xhr) {
                        if (typeof done === "function") {
                            done(xhr);
                        }
                    },
                });
            }

            $(document).on("click", "#detail-add-cart-btn", function(e) {
                e.preventDefault();
                var payload = getDetailPayload();
                postDetailAddToCart(payload, function(err) {
                    if (err) {
                        showDetailNotify("Thêm vào giỏ hàng thất bại", "error");
                        return;
                    }
                    showDetailNotify("Đã thêm vào giỏ hàng", "success");
                });
            });

            $(document).on("click", "#detail-buy-now-btn", function(e) {
                e.preventDefault();
                var checkoutUrl = $("#detail-product-actions").data("checkout-url");
                var payload = getDetailPayload();

                postDetailAddToCart(payload, function(err) {
                    if (err) {
                        showDetailNotify("Mua ngay thất bại", "error");
                        return;
                    }
                    showDetailNotify("Đã thêm sản phẩm, chuyển tới thanh toán", "success");
                    if (checkoutUrl) {
                        window.location.href = checkoutUrl;
                    }
                });
            });

            $(document).on("click", ".detail-variant-option", function() {
                var $actions = $("#detail-product-actions");
                if (Number($actions.data("has-variant")) !== 1) {
                    return;
                }

                var variantMap = $("#detail-variant-wrap").data("price-map") || {};
                var variantKey = String($("#detail-selected-variant").val() || "");
                var nextPrice = variantMap[variantKey];
                if (typeof nextPrice === "undefined") {
                    nextPrice = Number($actions.data("variant-price") || 0);
                }
                $actions.data("variant-price", Number(nextPrice || 0));
            });
        })(jQuery);
    </script>
@endsection
@section('content')
    <!-- Start Breadcrumb Section -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ languageName($product->cate->name) }}</li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $product->seo_title ? $product->seo_title : $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb Section section -->

    <!-- Start Shop Details top section -->
    <div class="shop-details-top-section mt-60 mb-25">
        <div class="container-xl container-fluid-lg container">
            <div class="row gy-5">
                <div class="col-lg-6">
                    <div class="shop-details-img detail-gallery-h">
                        <div class="tab-content" id="v-pills-tabContent">
                            @forelse ($img as $index => $image)
                                <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                                    id="v-pills-img{{ $index + 1 }}" role="tabpanel"
                                    aria-labelledby="v-pills-img{{ $index + 1 }}-tab">
                                    <div class="shop-details-tab-img product-img--main"
                                        >
                                        <img src="{{ $image }}" alt="{{ $product->name }}">
                                    </div>
                                </div>
                            @empty
                                <div class="tab-pane fade show active" id="v-pills-img1" role="tabpanel"
                                    aria-labelledby="v-pills-img1-tab">
                                    <div class="shop-details-tab-img product-img--main" data-scale="1.4" data-image="">
                                        <img src="" alt="{{ $product->name }}">
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        @if (count($img) > 0)
                            <div class="detail-thumb-nav-wrap">
                                <button type="button" class="detail-thumb-arrow detail-thumb-prev"
                                    aria-label="Xem ảnh trước">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <div class="detail-thumb-nav-viewport">
                                    <div class="nav nav-pills detail-thumb-nav" id="v-pills-tab" role="tablist">
                                        @foreach ($img as $index => $image)
                                            <button class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                                id="v-pills-img{{ $index + 1 }}-tab" data-bs-toggle="pill"
                                                data-bs-target="#v-pills-img{{ $index + 1 }}" type="button"
                                                role="tab" aria-controls="v-pills-img{{ $index + 1 }}"
                                                aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                                                <img src="{{ $image }}" alt="{{ $product->name }}">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="button" class="detail-thumb-arrow detail-thumb-next"
                                    aria-label="Xem ảnh tiếp theo">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <a href="#reviews" class="detail-review-btn">
                                    <span class="detail-review-icon"><i class="bi bi-star-fill"></i></span>
                                    <span class="detail-review-text">Customer Reviews</span>
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="san-pham-mua-cung">
                        @if(!empty($buyTogetherProducts) && count($buyTogetherProducts))
                        <div class="buy-together-wrap">
                            <div class="buy-together-header">
                                <h4 class="buy-together-title">Mua cùng</h4>
                                <div class="buy-together-nav">
                                    <button type="button" class="buy-together-prev" aria-label="Trước">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button type="button" class="buy-together-next" aria-label="Sau">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="swiper buy-together-slider">
                                <div class="swiper-wrapper">
                                    @foreach ($buyTogetherProducts as $item)
                                    <div class="swiper-slide">
                                        @include('layouts.product.item-compact', ['pro' => $item])
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="shop-details-content">
                        @php
                            $originalPrice = (float) $product->price;
                            $salePrice = (float) $product->discount;
                            $variantOptions = [];
                            $variantPriceMap = [];
                            $variantSkuMap = [];
                            $selectedVariantValues = [];
                            $selectedVariantKey = '';
                            $selectedVariantPrice = null;
                            $selectedVariantSku = $product->sku;

                            if ((int) $product->status_variant === 1) {
                                $variantRows = \App\models\VariantSkuValue::where('product_id', $product->id)
                                    ->orderBy('id', 'ASC')
                                    ->get(['version', 'price', 'sku']);

                                foreach ($variantRows as $row) {
                                    $variantPriceMap[$row->version] = (float) $row->price;
                                    $variantSkuMap[$row->version] = (string) ($row->sku ?? '');
                                }

                                $rawVariant = json_decode((string) $product->variant, true);
                                if (is_array($rawVariant)) {
                                    foreach ($rawVariant as $opt) {
                                        $values = [];
                                        foreach ($opt['option_values'] ?? [] as $val) {
                                            if (is_string($val)) {
                                                $label = trim($val);
                                            } else {
                                                $label = trim((string) ($val['label'] ?? ''));
                                            }
                                            if ($label === '') {
                                                continue;
                                            }
                                            $values[] = [
                                                'label' => $label,
                                                'image' => is_array($val) ? trim((string) ($val['image'] ?? '')) : '',
                                            ];
                                        }
                                        if (!empty($opt['display_name']) && count($values) > 0) {
                                            $variantOptions[] = [
                                                'name' => $opt['display_name'],
                                                'values' => $values,
                                            ];
                                            $selectedVariantValues[] = (string) $values[0]['label'];
                                        }
                                    }
                                }

                                $selectedVariantKey = implode(' - ', $selectedVariantValues);
                                if (!empty($selectedVariantKey) && isset($variantPriceMap[$selectedVariantKey])) {
                                    $selectedVariantPrice = (float) $variantPriceMap[$selectedVariantKey];
                                } elseif ($variantRows->count() > 0) {
                                    $selectedVariantPrice = (float) $variantRows->min('price');
                                }

                                if (!empty($selectedVariantKey) && !empty($variantSkuMap[$selectedVariantKey])) {
                                    $selectedVariantSku = $variantSkuMap[$selectedVariantKey];
                                }
                            }
                        @endphp
                        @php
                            $seedReviews = [];
                            if (!empty($product->seed_reviews)) {
                                $decodedReviews = json_decode($product->seed_reviews, true);
                                if (is_array($decodedReviews)) {
                                    $seedReviews = array_values(array_filter($decodedReviews, function ($row) {
                                        return !empty($row['customer_name']) || !empty($row['content']) || !empty($row['vehicle_name']);
                                    }));
                                }
                            }
                            $reviewCount = count($seedReviews);
                            $avgRating = $reviewCount > 0
                                ? round(collect($seedReviews)->avg(function ($row) {
                                    return max(1, min(5, (int) ($row['rating'] ?? 5)));
                                }), 1)
                                : 0;
                            $displayRating = $reviewCount > 0 ? $avgRating : 0;
                            $formatReviewDate = function ($value) {
                                if (empty($value)) {
                                    return '';
                                }
                                try {
                                    return \Carbon\Carbon::parse($value)->format('d/m/Y H:i');
                                } catch (\Exception $e) {
                                    return $value;
                                }
                            };
                            $formatReviewDateModal = function ($value) {
                                if (empty($value)) {
                                    return '';
                                }
                                try {
                                    return \Carbon\Carbon::parse($value)->format('M j, Y');
                                } catch (\Exception $e) {
                                    return $value;
                                }
                            };
                            $reviewModalTitle = function ($content) {
                                $text = trim(strip_tags((string) $content));
                                if ($text === '') {
                                    return 'Customer Review';
                                }
                                if (preg_match('/^([^.!?\\n]+[.!?]?)/u', $text, $matches)) {
                                    $title = trim($matches[1]);
                                    return mb_strlen($title) > 72 ? mb_substr($title, 0, 69) . '...' : $title;
                                }
                                return mb_strlen($text) > 72 ? mb_substr($text, 0, 69) . '...' : $text;
                            };
                            $reviewImageUrl = function ($path) {
                                $value = trim((string) $path);
                                if ($value === '') {
                                    return null;
                                }
                                if (preg_match('/^https?:\/\//i', $value)) {
                                    return $value;
                                }
                                return url($value);
                            };
                        @endphp
                        <h1>{{ $product->name }}</h1>
                        @if ($reviewCount > 0)
                        <div class="product-rating">
                            <div class="rating-stars">
                                @for ($star = 1; $star <= 5; $star++)
                                    @if ($star <= floor($displayRating))
                                        <i class="bi bi-star-fill"></i>
                                    @elseif ($star - 0.5 <= $displayRating)
                                        <i class="bi bi-star-half"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="rating-text">
                                <span class="rating-value">{{ number_format($displayRating, 1) }}</span>
                                <span class="rating-count">({{ $reviewCount }} reviews)</span>
                            </div>
                        </div>
                        @endif
                        {{-- <p>{{ languageName($product->description) }}</p> --}}
                        <div class="price-area">
                            @if (!is_null($selectedVariantPrice))
                                <p class="price" id="detail-product-price">{{ number_format($selectedVariantPrice) }}₫
                                    <del>{{ number_format($originalPrice) }}₫</del></p>
                            @elseif ($salePrice > 0 && $salePrice < $originalPrice)
                                <p class="price" id="detail-product-price">{{ number_format($salePrice) }}₫
                                    <del>{{ number_format($originalPrice) }}₫</del></p>
                            @else
                                <p class="price" id="detail-product-price">{{ number_format($originalPrice) }}₫</p>
                            @endif
                        </div>
                        <div class="quantity-color-area">
                            
                            @if (count($variantOptions) > 0)
                                <div id="detail-variant-wrap" data-price-map='@json($variantPriceMap)'
                                    data-sku-map='@json($variantSkuMap)' data-base-sku="{{ $product->sku }}"
                                    data-original-price="{{ number_format($originalPrice) }}₫"
                                    data-fallback-price="{{ !is_null($selectedVariantPrice) ? $selectedVariantPrice : $salePrice }}">
                                    @foreach ($variantOptions as $groupIndex => $option)
                                        <div class="quantity-color detail-variant-group"
                                            data-group-index="{{ $groupIndex }}">
                                            <h6 class="widget-title">{{ $option['name'] }}: <span
                                                    class="detail-selected-value">{{ $option['values'][0]['label'] ?? '' }}</span></h6>
                                            <ul class="color-list detail-variant-list">
                                                @foreach ($option['values'] as $valueIndex => $valueItem)
                                                    @php
                                                        $valueLabel = $valueItem['label'] ?? '';
                                                        $valueImage = $valueItem['image'] ?? '';
                                                    @endphp
                                                    <li class="select-wrap detail-variant-option {{ $valueIndex === 0 ? 'selected' : '' }}{{ !empty($valueImage) ? ' detail-variant-option--image' : '' }}"
                                                        data-group-index="{{ $groupIndex }}"
                                                        data-value="{{ $valueLabel }}"
                                                        title="{{ $valueLabel }}">
                                                        @if (!empty($valueImage))
                                                            <img src="{{ $valueImage }}" alt="{{ $valueLabel }}" class="detail-variant-thumb" loading="lazy" decoding="async">
                                                        @else
                                                            <span>{{ $valueLabel }}</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                    <input type="hidden" id="detail-selected-variant" value="{{ $selectedVariantKey }}">
                                </div>
                            @endif
                            <div class="quantity-color d-flex align-items-center gap-2">
                                <h6 class="widget-title">Số lượng:</h6>
                                <div class="quantity-counter">
                                    <a href="#" class="quantity__minus"><i class='bx bx-minus'></i></a>
                                    <input name="quantity" type="text" class="quantity__input" value="1">
                                    <a href="#" class="quantity__plus"><i class='bx bx-plus'></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="shop-details-btn" id="detail-product-actions" data-product-id="{{ $product->id }}"
                            data-add-cart-url="{{ route('add.to.cart') }}" data-checkout-url="{{ route('checkout') }}"
                            data-has-variant="{{ (int) $product->status_variant === 1 ? 1 : 0 }}"
                            data-variant-price="{{ !is_null($selectedVariantPrice) ? $selectedVariantPrice : 0 }}">
                            <a href="#" class="primary-btn1 hover-btn3" id="detail-add-cart-btn">Thêm giỏ
                                hàng</a>
                            <a href="{{ route('checkout') }}" class="primary-btn1 style-3 hover-btn4"
                                id="detail-buy-now-btn">Mua ngay</a>
                        </div>
                        @php
                            $accSpecs = [];
                            if (!empty($product->size)) {
                                $decodedAccSpecs = json_decode($product->size, true);
                                if (is_array($decodedAccSpecs)) {
                                    $accSpecs = collect($decodedAccSpecs)
                                        ->map(function ($item) {
                                            return [
                                                'title' => trim((string) data_get($item, 'title', '')),
                                                'detail' => trim((string) data_get($item, 'detail', '')),
                                            ];
                                        })
                                        ->filter(function ($item) {
                                            return $item['title'] !== '' || $item['detail'] !== '';
                                        })
                                        ->values()
                                        ->all();
                                }
                            }
                            $accDescription = trim((string) languageName($product->description));
                        @endphp
                        <div class="product-accordion accordion" id="productAccordion">
                            <div class="pa-item">
                                <button class="pa-header collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pa-benefits" aria-expanded="false" aria-controls="pa-benefits">
                                    <span class="pa-title">Lợi ích</span>
                                    <span class="pa-icon"></span>
                                </button>
                                <div id="pa-benefits" class="collapse" data-bs-parent="#productAccordion">
                                    <div class="pa-body">
                                        <ul class="pa-benefits-list">
                                            <li class="pa-benefit-item">
                                                <span class="pa-benefit-icon" aria-hidden="true"><i
                                                        class="bi bi-check"></i></span>
                                                <div class="pa-benefit-content">
                                                    <a href="#" class="pa-benefit-title">Miễn phí vận chuyển toàn quốc</a>
                                                    <p class="pa-benefit-sub">Giao hàng nhanh: 3-7 ngày làm việc</p>
                                                </div>
                                            </li>
                                            <li class="pa-benefit-item">
                                                <span class="pa-benefit-icon" aria-hidden="true"><i
                                                        class="bi bi-check"></i></span>
                                                <div class="pa-benefit-content">
                                                    <a href="#" class="pa-benefit-title">Hoàn tiền trong 30 ngày</a>
                                                    <p class="pa-benefit-sub">Nếu sản phẩm không phù hợp với yêu cầu</p>
                                                </div>
                                            </li>
                                            <li class="pa-benefit-item">
                                                <span class="pa-benefit-icon" aria-hidden="true"><i
                                                        class="bi bi-check"></i></span>
                                                <div class="pa-benefit-content">
                                                    <span class="pa-benefit-title">Hỗ trợ kỹ thuật nuôi 24/7</span>
                                                    <p class="pa-benefit-sub">Nhân viên của Sơn Tùng Auto sẽ hỗ trợ bạn trong suốt quá trình sử dụng.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="pa-item">
                                <button class="pa-header collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pa-description" aria-expanded="false"
                                    aria-controls="pa-description">
                                    <span class="pa-title">Mô tả sản phẩm</span>
                                    <span class="pa-icon"></span>
                                </button>
                                <div id="pa-description" class="collapse" data-bs-parent="#productAccordion">
                                    <div class="pa-body">
                                        @if ($accDescription !== '')
                                            <div class="content-post">{!! $accDescription !!}</div>
                                        @else
                                            <div class="content-post">{!! languageName($product->content) !!}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if (trim((string) languageName($product->includes)) !== '')
                            <div class="pa-item">
                                <button class="pa-header collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pa-includes" aria-expanded="false" aria-controls="pa-includes">
                                    <span class="pa-title">Bao gồm</span>
                                    <span class="pa-icon"></span>
                                </button>
                                <div id="pa-includes" class="collapse" data-bs-parent="#productAccordion">
                                    <div class="pa-body">
                                        <div class="content-post">{!! languageName($product->includes) !!}</div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div class="pa-item">
                                <button class="pa-header collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pa-specifications" aria-expanded="false"
                                    aria-controls="pa-specifications">
                                    <span class="pa-title">Thông số kỹ thuật</span>
                                    <span class="pa-icon"></span>
                                </button>
                                <div id="pa-specifications" class="collapse" data-bs-parent="#productAccordion">
                                    <div class="pa-body">
                                        <ul class="pa-spec-list">
                                            @foreach ($accSpecs as $spec)
                                                <li><span
                                                        class="pa-spec-key">{{ $spec['title'] !== '' ? $spec['title'] : 'Thông số' }}</span><span
                                                        class="pa-spec-val">{{ $spec['detail'] !== '' ? $spec['detail'] : '-' }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="pa-item">
                                <button class="pa-header collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pa-support" aria-expanded="false" aria-controls="pa-support">
                                    <span class="pa-title">Hỗ trợ</span>
                                    <span class="pa-icon"></span>
                                </button>
                                <div id="pa-support" class="collapse" data-bs-parent="#productAccordion">
                                    <div class="pa-body">
                                        <ul class="pa-list">
                                            <li>Địa chỉ: {{$setting->address1}}</li>
                                            <li>Email: {{$setting->email}}</li>
                                            <li>Hotline tư vấn: <a href="tel:0792589789">0792589789</a>.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php $legacyShippingBlock = false; @endphp
                        @if ($legacyShippingBlock)
                        <ul class="product-shipping-delivers d-none">
                            <li class="product-shipping">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                    viewBox="0 0 55 32">
                                    <path
                                        d="M14.9999 27.4286H10.4285C10.1254 27.4286 9.83471 27.3082 9.62038 27.0938C9.40605 26.8795 9.28564 26.5888 9.28564 26.2857C9.28564 25.9826 9.40605 25.6919 9.62038 25.4776C9.83471 25.2633 10.1254 25.1429 10.4285 25.1429H14.9999C15.303 25.1429 15.5937 25.2633 15.8081 25.4776C16.0224 25.6919 16.1428 25.9826 16.1428 26.2857C16.1428 26.5888 16.0224 26.8795 15.8081 27.0938C15.5937 27.3082 15.303 27.4286 14.9999 27.4286ZM52.1428 27.4286H49.2857C48.9825 27.4286 48.6919 27.3082 48.4775 27.0938C48.2632 26.8795 48.1428 26.5888 48.1428 26.2857C48.1428 25.9826 48.2632 25.6919 48.4775 25.4776C48.6919 25.2633 48.9825 25.1429 49.2857 25.1429H51.1942L52.7348 16.9326C52.7142 12.7314 49.1256 9.14286 44.7142 9.14286H37.2102L33.5736 25.1429H40.1428C40.4459 25.1429 40.7366 25.2633 40.9509 25.4776C41.1652 25.6919 41.2856 25.9826 41.2856 26.2857C41.2856 26.5888 41.1652 26.8795 40.9509 27.0938C40.7366 27.3082 40.4459 27.4286 40.1428 27.4286H32.1428C31.9713 27.4287 31.802 27.3902 31.6474 27.3159C31.4928 27.2417 31.3569 27.1336 31.2498 26.9997C31.1427 26.8657 31.067 26.7094 31.0285 26.5423C30.99 26.3752 30.9896 26.2016 31.0274 26.0343L35.1828 7.74858C35.2399 7.49542 35.3814 7.26924 35.5842 7.10723C35.7869 6.94521 36.0387 6.85702 36.2982 6.85715H44.7142C50.3851 6.85715 54.9999 11.472 54.9999 17.1429L53.2651 26.496C53.2165 26.7581 53.0776 26.9949 52.8726 27.1652C52.6676 27.3356 52.4094 27.4288 52.1428 27.4286Z"
                                        fill="#222222"></path>
                                    <path
                                        d="M44.7142 32C41.5645 32 39 29.4377 39 26.2857C39 23.1337 41.5645 20.5714 44.7142 20.5714C47.864 20.5714 50.4285 23.1337 50.4285 26.2857C50.4285 29.4377 47.864 32 44.7142 32ZM44.7142 22.8572C42.824 22.8572 41.2857 24.3954 41.2857 26.2857C41.2857 28.176 42.824 29.7143 44.7142 29.7143C46.6045 29.7143 48.1428 28.176 48.1428 26.2857C48.1428 24.3954 46.6045 22.8572 44.7142 22.8572ZM19.5714 32C16.4217 32 13.8571 29.4377 13.8571 26.2857C13.8571 23.1337 16.4217 20.5714 19.5714 20.5714C22.7211 20.5714 25.2857 23.1337 25.2857 26.2857C25.2857 29.4377 22.7211 32 19.5714 32ZM19.5714 22.8572C17.6811 22.8572 16.1428 24.3954 16.1428 26.2857C16.1428 28.176 17.6811 29.7143 19.5714 29.7143C21.4617 29.7143 23 28.176 23 26.2857C23 24.3954 21.4617 22.8572 19.5714 22.8572ZM15 6.85716H5.85711C5.554 6.85716 5.26331 6.73675 5.04899 6.52242C4.83466 6.30809 4.71425 6.0174 4.71425 5.7143C4.71425 5.41119 4.83466 5.1205 5.04899 4.90618C5.26331 4.69185 5.554 4.57144 5.85711 4.57144H15C15.3031 4.57144 15.5938 4.69185 15.8081 4.90618C16.0224 5.1205 16.1428 5.41119 16.1428 5.7143C16.1428 6.0174 16.0224 6.30809 15.8081 6.52242C15.5938 6.73675 15.3031 6.85716 15 6.85716ZM15 13.7143H3.57139C3.26829 13.7143 2.9776 13.5939 2.76327 13.3796C2.54894 13.1652 2.42854 12.8745 2.42854 12.5714C2.42854 12.2683 2.54894 11.9776 2.76327 11.7633C2.9776 11.549 3.26829 11.4286 3.57139 11.4286H15C15.3031 11.4286 15.5938 11.549 15.8081 11.7633C16.0224 11.9776 16.1428 12.2683 16.1428 12.5714C16.1428 12.8745 16.0224 13.1652 15.8081 13.3796C15.5938 13.5939 15.3031 13.7143 15 13.7143ZM15 20.5714H1.28568C0.982575 20.5714 0.691885 20.451 0.477557 20.2367C0.26323 20.0224 0.142822 19.7317 0.142822 19.4286C0.142822 19.1255 0.26323 18.8348 0.477557 18.6205C0.691885 18.4061 0.982575 18.2857 1.28568 18.2857H15C15.3031 18.2857 15.5938 18.4061 15.8081 18.6205C16.0224 18.8348 16.1428 19.1255 16.1428 19.4286C16.1428 19.7317 16.0224 20.0224 15.8081 20.2367C15.5938 20.451 15.3031 20.5714 15 20.5714Z">
                                    </path>
                                    <path
                                        d="M32.1428 27.4286H24.1428C23.8397 27.4286 23.549 27.3082 23.3347 27.0938C23.1203 26.8795 22.9999 26.5888 22.9999 26.2857C22.9999 25.9826 23.1203 25.6919 23.3347 25.4776C23.549 25.2633 23.8397 25.1429 24.1428 25.1429H31.2308L36.4239 2.28571H10.4285C10.1254 2.28571 9.83471 2.16531 9.62038 1.95098C9.40605 1.73665 9.28564 1.44596 9.28564 1.14286C9.28564 0.839753 9.40605 0.549063 9.62038 0.334735C9.83471 0.120408 10.1254 1.4297e-07 10.4285 1.4297e-07H37.8571C38.0286 -8.56294e-05 38.1979 0.0384228 38.3525 0.112672C38.507 0.186921 38.6429 0.295008 38.7501 0.42892C38.8572 0.562832 38.9328 0.719137 38.9713 0.886249C39.0098 1.05336 39.0102 1.227 38.9725 1.39429L33.2582 26.5371C33.2011 26.7903 33.0596 27.0165 32.8569 27.1785C32.6541 27.3405 32.4023 27.4287 32.1428 27.4286Z">
                                    </path>
                                </svg>
                                Miễn phí vận chuyển toàn quốc trên tất cả đơn hàng trên 300.000đ
                            </li>
                            <li class="product-delivers">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="20"
                                    viewBox="0 0 40 40">
                                    <g clip-path="url(#clip0_1190_20361)">
                                        <path
                                            d="M38.6593 8.87148L38.662 7.15148C38.6386 6.55948 38.75 5.78082 38.4873 5.21082C38.31 4.59815 37.6713 4.10148 37.2633 3.65548L36.038 2.44882L34.7853 1.22348C33.8306 0.334817 32.4386 -0.0358499 31.174 0.0541501C30.096 0.0594834 27.1206 0.0888167 26.0146 0.0934834C23.5433 0.108817 11.0073 0.212817 8.8173 0.22415C7.75197 0.263483 6.24064 0.0961501 5.2573 0.603483C4.19464 0.995484 3.33664 2.18015 2.53264 2.91148L1.3253 4.13615C0.85597 4.56815 0.417304 5.11148 0.33197 5.76748L0.418637 33.3448C0.40797 34.6082 1.31464 35.8115 2.53797 36.1335C3.03997 36.3075 3.81064 36.2202 4.3153 36.2448C11.5406 36.2215 19.384 36.2455 26.5873 36.2868C27.0313 36.7815 27.4806 37.2715 27.9373 37.7508L28.6673 38.4808C29.2053 39.1922 30.4013 39.4048 31.0973 38.7242C35.184 34.7582 39.554 29.9882 39.93 23.9995C39.9793 22.1542 39.4766 20.4335 38.6 18.9535C38.6666 15.6988 38.6413 12.1282 38.6586 8.87082L38.6593 8.87148ZM19.156 14.4008L15.8266 16.4768C15.938 12.8995 16.0846 9.32015 15.94 5.74348C17.1346 5.70682 18.2786 5.67482 19.336 5.65348C20.476 5.63482 21.616 5.62482 22.756 5.61548C22.8826 7.33348 22.944 9.66148 23.0006 11.3335C23.058 13.1688 23.066 15.0042 23.0706 16.8395L19.51 14.4008C19.4576 14.3651 19.3957 14.346 19.3323 14.346C19.2689 14.346 19.207 14.3651 19.1546 14.4008H19.156ZM15.938 4.24415C16.0526 3.11215 16.9726 2.25082 17.19 1.17282L21.6966 1.20748C22.0686 1.77615 22.2626 2.41148 22.36 3.08815C22.4566 3.73082 22.3653 4.43748 22.5633 5.06082C20.3305 5.02501 18.098 4.97234 15.866 4.90282C15.872 4.67815 15.8993 4.45948 15.938 4.24415ZM23.6653 11.3335C23.7093 9.66282 23.794 7.31415 23.912 5.60282C28.3753 5.58015 32.8373 5.65482 37.2973 5.90682C37.3726 6.31348 37.3253 6.77282 37.338 7.15215L37.3406 8.87215C37.3366 11.5875 37.348 14.5248 37.3793 17.3148C35.12 14.8488 31.6506 13.5102 28.1446 14.2675C26.3713 14.6082 24.8353 15.4295 23.5966 16.5495C23.6013 14.8108 23.6106 13.0722 23.6653 11.3335ZM29.454 1.26682C30.324 1.30948 31.9193 1.17215 32.6873 1.44882C33.6006 1.67282 34.4726 2.73948 35.1146 3.37148C35.404 3.66215 36.056 4.33015 36.528 4.80548C33.878 4.94282 31.228 5.01282 28.578 5.05148C27.0493 5.08748 25.4813 5.08682 23.8993 5.07415C23.8646 4.27282 23.2806 3.62482 22.9733 2.91282C22.732 2.36348 22.5686 1.80215 22.5413 1.21415L29.454 1.26682ZM4.31397 2.26082C5.0553 1.47815 6.02664 1.06748 7.0973 1.09748L8.8173 1.11015L15.8366 1.16282C15.7173 1.72882 15.7786 2.34548 15.6933 2.91282C15.5913 3.62282 15.38 4.28748 14.9693 4.87748C10.5113 4.74548 6.05864 4.62548 1.82064 4.72082C2.60864 3.90948 3.62397 2.96815 4.31397 2.26082ZM4.3153 35.7555H3.4553C2.10997 35.8388 0.896637 34.6842 0.916637 33.3428L0.93797 19.5855C0.955303 17.3242 0.994637 11.4555 1.01197 9.26682L1.02397 7.54682C1.0633 7.04882 0.97997 6.45815 1.06064 5.93682C5.00197 6.09482 10.1393 5.92415 14.72 5.78015C14.6386 7.63082 14.6513 9.48149 14.698 11.3328C14.74 13.3328 14.7926 15.3328 14.8673 17.3328C14.8473 17.6988 15.2966 17.9442 15.5926 17.7208L19.342 15.0528L22.8346 17.3182C20.452 20.0128 19.5693 23.9715 20.9786 27.5482C22.0893 30.6282 23.9646 33.2802 26.084 35.7162C19.012 35.7708 11.3833 35.7588 4.31597 35.7548L4.3153 35.7555ZM36.5646 30.9608C36.4806 30.6693 36.3722 30.3855 36.2406 30.1122C36.0546 29.7122 35.826 29.3008 35.62 28.9982C35.414 28.6948 35.23 28.5002 35.134 28.5342C35.0877 28.5436 35.0471 28.571 35.021 28.6104C34.9949 28.6498 34.9854 28.6978 34.9946 28.7442C35.1778 29.4733 35.4787 30.1678 35.8853 30.8002C36.0146 31.0015 36.1573 31.1955 36.3086 31.3848C36.1426 31.6602 35.9713 31.9328 35.7933 32.2028C35.7347 32.0585 35.6668 31.9183 35.59 31.7828C35.5166 31.6508 35.44 31.5128 35.358 31.3795C35.2013 31.1248 35.0466 30.8868 34.9606 30.7482C34.8006 30.4888 34.6133 30.2535 34.442 30.0342C34.236 29.7702 34.0406 29.5482 33.8613 29.4242C33.8444 29.4123 33.8248 29.4049 33.8043 29.4027C33.7838 29.4005 33.763 29.4035 33.744 29.4115C33.674 29.4408 33.63 29.5042 33.634 29.5715C33.6357 29.6036 33.6422 29.6353 33.6533 29.6655C33.8593 30.1942 34.1144 30.7024 34.4153 31.1835C34.7139 31.6692 35.0534 32.1287 35.43 32.5568C35.4653 32.5802 35.494 32.5922 35.524 32.6075C35.3453 32.8682 35.162 33.1248 34.9753 33.3802C34.9127 33.2669 34.846 33.1559 34.7753 33.0475C34.6731 32.8896 34.5678 32.7338 34.4593 32.5802C34.2246 32.2508 34.006 31.9562 33.9326 31.8468C33.728 31.5422 33.4786 31.2728 33.248 31.0035C32.9993 30.7122 32.7526 30.4455 32.4993 30.2395C32.4771 30.2213 32.45 30.2101 32.4214 30.2073C32.3928 30.2044 32.364 30.2101 32.3386 30.2235C32.2626 30.2628 32.226 30.3482 32.2533 30.4228C32.2653 30.4555 32.2793 30.4895 32.2966 30.5228C32.6369 31.1752 33.0298 31.7988 33.4713 32.3875C33.7954 32.825 34.1447 33.2432 34.5173 33.6402C34.584 33.6948 34.6366 33.7288 34.6913 33.7668C34.5046 34.0135 34.3153 34.2582 34.1226 34.4982C34.07 34.4182 34.0157 34.3393 33.96 34.2615C33.54 33.6742 32.9773 33.0175 32.904 32.8955C32.6226 32.5695 32.344 32.2408 32.0533 31.9222C31.764 31.6002 31.458 31.2935 31.1366 31.0035C31.1059 30.9751 31.0659 30.9588 31.0241 30.9576C30.9822 30.9563 30.9413 30.9703 30.909 30.9969C30.8767 31.0235 30.855 31.0608 30.8481 31.1021C30.8412 31.1434 30.8494 31.1858 30.8713 31.2215C31.5626 32.3176 32.3561 33.3457 33.2413 34.2922C33.4266 34.4902 33.6233 34.6788 33.8166 34.8695C33.568 35.1708 33.3166 35.4668 33.062 35.7575C32.9814 35.6345 32.8965 35.5144 32.8073 35.3975C32.5542 35.0695 32.2916 34.749 32.02 34.4362C31.8773 34.2695 31.7646 34.1322 31.7026 34.0608C31.4186 33.7315 31.1166 33.4182 30.826 33.1148C30.7495 33.0347 30.6721 32.9553 30.594 32.8768C30.3709 32.6509 30.1397 32.4332 29.9006 32.2242C29.838 32.1702 29.7666 32.1548 29.7113 32.1722C29.6106 32.2035 29.56 32.2748 29.5906 32.3495C29.79 32.8395 30.3146 33.4675 30.8646 34.1102C31.3022 34.6226 31.7592 35.118 32.2346 35.5955C32.4286 35.7882 32.6026 35.9522 32.7626 36.0995C32.5 36.3928 32.236 36.6822 31.9706 36.9635C31.8718 36.8161 31.7666 36.6731 31.6553 36.5348C31.3925 36.212 31.1197 35.8974 30.8373 35.5915C30.708 35.4495 30.5926 35.3208 30.5026 35.2262C30.1336 34.8372 29.7561 34.4562 29.3706 34.0835C29.0973 33.8222 28.8526 33.6002 28.666 33.4448C28.596 33.3862 28.5306 33.3535 28.4913 33.3608C28.37 33.3835 28.302 33.4082 28.3106 33.4775C28.3573 33.8368 28.9686 34.5388 29.6373 35.2662C30.1018 35.7713 30.5818 36.262 31.0766 36.7375C31.3086 36.9575 31.51 37.1402 31.6686 37.2782C31.394 37.5648 31.12 37.8442 30.8473 38.1168C30.604 37.7608 30.1553 37.2615 29.6546 36.7475C29.1513 36.2315 28.596 35.7015 28.146 35.2908C27.696 34.8802 27.352 34.5888 27.2713 34.5502C26.6033 34.4115 27.4026 35.3895 28.4093 36.4222C28.8986 36.9216 29.4017 37.4073 29.918 37.8788C30.1686 38.1075 30.3793 38.2922 30.5373 38.4242C30.01 38.7322 29.4753 38.5635 29.0566 38.0828L28.3286 37.3695C25.5026 34.5048 22.8993 31.1688 21.5846 27.3502C19.7066 22.1688 22.8873 16.3188 28.36 15.4095C33.56 14.3875 38.74 18.7282 38.736 24.0042C38.684 26.4115 37.828 28.7662 36.564 30.9648L36.5646 30.9608Z">
                                        </path>
                                        <path
                                            d="M15.3333 23.4033L4.552 23.7007C3.71733 23.7613 3.02667 24.5213 3.054 25.3513L3.05933 26.024C3.07333 27.5887 3.076 29.8167 3.04333 31.404C2.89333 32.5133 3.43067 33.6213 4.668 33.6533L15.4687 33.9067C16.1153 33.8773 16.7293 33.4867 17.0427 32.9147C17.3307 32.4573 17.2787 31.8187 17.2967 31.31C17.34 29.2833 17.3653 27.2487 17.302 25.2213C17.2553 24.2167 16.332 23.3693 15.3347 23.4033H15.3333ZM15.3867 32.7507L4.66667 33.0133C4.14267 33.0367 3.65733 32.586 3.634 32.0593L3.624 31.404C3.61267 29.8247 3.57333 27.58 3.60733 26.024L3.61267 25.3513C3.60067 24.8107 4.05533 24.314 4.594 24.3093L15.3333 24.5973C15.706 24.608 16.0253 24.9247 16.0247 25.294L16.0133 25.93C15.9973 26.8267 15.988 27.7233 15.9967 28.62C15.9967 29.5167 16.0247 30.4133 16.0373 31.31L16.0493 31.9827C16.0581 32.1713 15.9942 32.3561 15.8708 32.4989C15.7474 32.6418 15.5745 32.7319 15.3867 32.7507Z">
                                        </path>
                                        <path
                                            d="M14 28L5.99996 28.1234C5.29929 28.136 5.30263 29.1974 5.99996 29.21L14 29.3334C14.8913 29.33 14.8873 28.0027 14 28ZM30 18.0874C24.9653 18.154 22.438 24.4747 26.0413 27.9587C29.572 31.4994 35.838 29.0654 35.93 24C36.1166 20.7847 33.1946 17.9287 30 18.0874ZM26.4166 27.584C23.32 24.4854 25.6406 19.09 30 19.2467C32.5386 19.2854 34.67 21.5054 34.7366 24.0007C34.918 28.3327 29.4726 30.7434 26.4166 27.584Z">
                                        </path>
                                    </g>
                                </svg>
                                <p>Giao hàng trong: 3-7 ngày làm việc <a href="#">Vận chuyển &amp; Trả hàng</a></p>
                            </li>
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Shop Details top section -->

    <!-- Start Shop Details description section -->
    <div class="shop-details-description" id="reviews">
        <div class="container-xl container-lg-fluid container">
            <div class="row">
                <div class="col-12">
                    <div class="shop-details-description-nav mb-20">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-description-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-description" type="button" role="tab"
                                    aria-controls="nav-description" aria-selected="true">Chi tiết sản phẩm</button>
                                <button class="nav-link" id="nav-add-info-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-review" type="button" role="tab"
                                    aria-controls="nav-review" aria-selected="false">Review khách hàng</button>
                                <button class="nav-link" id="nav-video-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-video" type="button" role="tab"
                                aria-controls="nav-video" aria-selected="false">Video</button>
                                <button class="nav-link" id="nav-qa-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-qa" type="button" role="tab"
                                aria-controls="nav-qa" aria-selected="false">Q&A</button>
                            </div>
                        </nav>
                    </div>
                    <div class="shop-details-description-tab">
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-description" role="tabpanel"
                                aria-labelledby="nav-description-tab">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="content-post">
                                            {!! languageName($product->content) !!}
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nav-review" role="tabpanel" aria-labelledby="nav-review-tab">
                                <div class="review-area">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="comment-section style-2">
                                                <div class="comment-title">
                                                    <h3>Thực tế đánh giá của khách hàng</h3>
                                                    @if ($reviewCount > 0)
                                                        <div class="product-rating-tab">
                                                            <div class="rating-stars">
                                                                @for ($star = 1; $star <= 5; $star++)
                                                                    @if ($star <= floor($displayRating))
                                                                        <i class="bi bi-star-fill"></i>
                                                                    @elseif ($star - 0.5 <= $displayRating)
                                                                        <i class="bi bi-star-half"></i>
                                                                    @else
                                                                        <i class="bi bi-star"></i>
                                                                    @endif
                                                                @endfor
                                                            </div>
                                                            <div class="rating-text">
                                                                <span class="rating-value">{{ number_format($displayRating, 1) }}</span>
                                                                <span class="rating-count">({{ $reviewCount }} reviews)</span>
                                                            </div>
                                                        </div>
                                                        @endif
                                                </div>
                                                @if ($reviewCount > 0)
                                                <ul class="author-comment mb-100">
                                                    @foreach ($seedReviews as $review)
                                                        @php
                                                            $reviewRating = max(1, min(5, (int) ($review['rating'] ?? 5)));
                                                            $reviewImages = array_values(array_filter(array_map($reviewImageUrl, (array) ($review['images'] ?? []))));
                                                        @endphp
                                                    <li>
                                                        <div class="comment-content">
                                                            <div class="author-post style-2">
                                                                <div class="author-info">
                                                                    <h5>
                                                                        {{ $review['customer_name'] ?? 'Khách hàng' }}
                                                                        @if (!empty($review['vehicle_name']))
                                                                            <span class="review-vehicle-name"> — {{ $review['vehicle_name'] }}</span>
                                                                        @endif
                                                                        @if (!empty($review['reviewed_at']))
                                                                            <span> {{ $formatReviewDate($review['reviewed_at']) }}</span>
                                                                        @endif
                                                                    </h5>
                                                                </div>
                                                                <ul class="rating">
                                                                    @for ($star = 1; $star <= 5; $star++)
                                                                        <li><i class="bi {{ $star <= $reviewRating ? 'bi-star-fill' : 'bi-star' }}"></i></li>
                                                                    @endfor
                                                                </ul>
                                                            </div>
                                                            @if (!empty($review['content']))
                                                                <p>{{ $review['content'] }}</p>
                                                            @endif
                                                            @if (count($reviewImages) > 0)
                                                                @php
                                                                    $reviewModalPayload = [
                                                                        'title' => $reviewModalTitle($review['content'] ?? ''),
                                                                        'customer_name' => $review['customer_name'] ?? 'Khách hàng',
                                                                        'vehicle_name' => $review['vehicle_name'] ?? '',
                                                                        'rating' => $reviewRating,
                                                                        'content' => $review['content'] ?? '',
                                                                        'reviewed_at' => $formatReviewDateModal($review['reviewed_at'] ?? ''),
                                                                        'images' => $reviewImages,
                                                                    ];
                                                                @endphp
                                                                <div class="review-feedback-gallery" data-review='@json($reviewModalPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)'>
                                                                    @foreach ($reviewImages as $imgIndex => $imageUrl)
                                                                        <button
                                                                            type="button"
                                                                            class="review-gallery-trigger"
                                                                            data-index="{{ $imgIndex }}"
                                                                            aria-label="Xem ảnh feedback {{ $imgIndex + 1 }}"
                                                                        >
                                                                            <img src="{{ $imageUrl }}" alt="Feedback {{ $review['customer_name'] ?? '' }}">
                                                                        </button>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                                @else
                                                <p class="review-empty-note">Chưa có đánh giá nào cho sản phẩm này.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="nav-video" role="tabpanel" aria-labelledby="nav-video-tab">
                                @php
                                    $productVideos = collect(json_decode($product->product_videos ?? '[]', true) ?: [])
                                        ->filter(function ($item) {
                                            return !empty($item['link']);
                                        })
                                        ->values();
                                @endphp
                                <section class="video-section mb-60">
                                    <div class="container">
                                       <div class="section-title style-2 text-center">
                                          <h3>Video sản phẩm</h3>
                                       </div>
                                       @if($productVideos->count())
                                       <div class="video-slider-wrap">
                                          <div class="swiper video-slider">
                                             <div class="swiper-wrapper">
                                                @foreach ($productVideos as $item)
                                                <div class="swiper-slide">
                                                   <div class="video-card" data-video="{{ $item['link'] }}">
                                                      <div class="video-card-thumb">
                                                         <button type="button" class="video-play-btn" aria-label="Phát video">
                                                            <svg viewBox="0 0 68 48" width="68" height="48">
                                                               <path class="yt-shape" d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55c-2.93.78-4.63 3.26-5.42 6.19C.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z" fill="#f00"></path>
                                                               <path d="M45 24 27 14v20" fill="#fff"></path>
                                                            </svg>
                                                         </button>
                                                      </div>
                                                      @if(!empty($item['title']))
                                                      <div class="video-card-caption">{{ $item['title'] }}</div>
                                                      @endif
                                                   </div>
                                                </div>
                                                @endforeach
                                             </div>
                                             <div class="swiper-pagination video-pagination"></div>
                                          </div>
                                          <div class="video-prev-btn" aria-label="Trước"><i class='bx bxs-chevron-left'></i></div>
                                          <div class="video-next-btn" aria-label="Sau"><i class='bx bxs-chevron-right'></i></div>
                                       </div>
                                       @else
                                       <p class="text-center text-muted mb-0">Chưa có video cho sản phẩm này.</p>
                                       @endif
                                    </div>
                                 </section>
                            </div>
                            <div class="tab-pane fade" id="nav-qa" role="tabpanel" aria-labelledby="nav-qa-tab">
                                @php
                                    $productQa = collect(json_decode($product->product_qa ?? '[]', true) ?: [])
                                        ->filter(function ($item) {
                                            return !empty($item['question']) || !empty($item['answer']);
                                        })
                                        ->values();
                                @endphp
                                <section class="product-qa-section mb-60">
                                    <div class="section-title style-2 text-center mb-4">
                                        <h3>Câu hỏi thường gặp</h3>
                                    </div>
                                    @if($productQa->count())
                                    <div class="accordion product-qa-accordion" id="productQaAccordion">
                                        @foreach ($productQa as $qaIndex => $qaItem)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="productQaHeading{{ $qaIndex }}">
                                                <button
                                                    class="accordion-button {{ $qaIndex > 0 ? 'collapsed' : '' }}"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#productQaCollapse{{ $qaIndex }}"
                                                    aria-expanded="{{ $qaIndex === 0 ? 'true' : 'false' }}"
                                                    aria-controls="productQaCollapse{{ $qaIndex }}"
                                                >
                                                    {{ $qaItem['question'] ?? 'Câu hỏi' }}
                                                </button>
                                            </h2>
                                            <div
                                                id="productQaCollapse{{ $qaIndex }}"
                                                class="accordion-collapse collapse {{ $qaIndex === 0 ? 'show' : '' }}"
                                                aria-labelledby="productQaHeading{{ $qaIndex }}"
                                                data-bs-parent="#productQaAccordion"
                                            >
                                                <div class="accordion-body">
                                                    {!! nl2br(e($qaItem['answer'] ?? '')) !!}
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">Chưa có câu hỏi thường gặp cho sản phẩm này.</p>
                                    @endif
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Shop Details description section -->
    <div class="newest-product-section mb-110 mt-60">
        <div class="container">
            <div class="section-title2 style-2">
                <h3>Sản phẩm tương tự</h3>
                <div class="slider-btn">
                    <div class="prev-btn">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                    <div class="next-btn">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="swiper newest-slider">
                        <div class="swiper-wrapper">
							@foreach ($productlq as $item)
							<div class="swiper-slide">
                                @include('layouts.product.item',['pro'=>$item])
                            </div>
							@endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="review-photo-modal" id="reviewPhotoModal" aria-hidden="true">
        <div class="review-photo-modal__backdrop" data-review-modal-close></div>
        <div class="review-photo-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="reviewPhotoModalTitle">
            <div class="review-photo-modal__header">
                <button type="button" class="review-photo-modal__back" data-review-modal-close aria-label="Đóng">
                    <i class="bi bi-arrow-left"></i>
                    <span>All Photos</span>
                </button>
                <button type="button" class="review-photo-modal__close" data-review-modal-close aria-label="Đóng">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="review-photo-modal__body">
                <div class="review-photo-modal__media">
                    <button type="button" class="review-photo-modal__nav review-photo-modal__nav--prev" aria-label="Ảnh trước">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <div class="review-photo-modal__image-wrap">
                        <img class="review-photo-modal__image" src="" alt="">
                    </div>
                    <button type="button" class="review-photo-modal__nav review-photo-modal__nav--next" aria-label="Ảnh tiếp">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
                <div class="review-photo-modal__detail">
                    <h3 class="review-photo-modal__title" id="reviewPhotoModalTitle"></h3>
                    <div class="review-photo-modal__meta">
                        <div class="review-photo-modal__stars"></div>
                        <span class="review-photo-modal__date"></span>
                    </div>
                    <div class="review-photo-modal__badges">
                        <span class="review-photo-modal__badge">Verified Purchase</span>
                        <span class="review-photo-modal__badge review-photo-modal__badge--green">
                            <i class="bi bi-check-circle-fill"></i> Would recommend
                        </span>
                    </div>
                    <p class="review-photo-modal__vehicle"></p>
                    <div class="review-photo-modal__content-wrap">
                        <p class="review-photo-modal__content"></p>
                        <button type="button" class="review-photo-modal__more">
                            More <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>
                    <div class="review-photo-modal__footer">
                        <p class="review-photo-modal__author"></p>
                    </div>
                    <div class="review-photo-modal__thumbs"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
