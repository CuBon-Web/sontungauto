<a href="{{ $fsLink }}" class="fs-media hover-img">
    <img src="{{ $fsImage }}" alt="{{ $block->image_title }}" loading="lazy">
    <div class="fs-media-overlay">
        <h3>{{ $block->image_title }}</h3>
        <span class="fs-shop-now">{{ $block->shop_now_text ?: 'Mua ngay' }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
        </span>
    </div>
</a>
