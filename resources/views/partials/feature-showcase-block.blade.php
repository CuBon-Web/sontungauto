@php
    $fsLink = $block->link ?: route('allProduct');
    if ($block->link && !preg_match('/^https?:\/\//i', $block->link)) {
        $fsLink = url(ltrim($block->link, '/'));
    }
    $fsImage = $block->image;
    if ($fsImage && !preg_match('/^https?:\/\//i', $fsImage)) {
        $fsImage = asset(ltrim($fsImage, '/'));
    }
    $features = is_array($block->features) ? $block->features : (json_decode($block->features, true) ?: []);
    $isRightLayout = $block->layout === 'right';
@endphp
<div class="feature-showcase row gy-4 align-items-center">
    {{-- Mobile: luôn ảnh trước (order-1). Desktop: đổi thứ tự theo layout left/right --}}
    <div class="col-lg-6 order-1 {{ $isRightLayout ? 'order-lg-2' : 'order-lg-1' }} feature-showcase-media-col">
        @include('partials.feature-showcase-media', ['block' => $block, 'fsLink' => $fsLink, 'fsImage' => $fsImage])
    </div>
    <div class="col-lg-6 order-2 {{ $isRightLayout ? 'order-lg-1' : 'order-lg-2' }} feature-showcase-content-col">
        @include('partials.feature-showcase-content', ['block' => $block, 'features' => $features])
    </div>
</div>
