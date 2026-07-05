<div class="fs-content">
    <h2 class="fs-title">{{ $block->section_title }}</h2>
    <ul class="fs-list">
        @foreach($features as $feat)
        <li class="fs-item">
            <span class="fs-icon{{ !empty($feat['image']) ? ' has-image' : '' }}">
                @if(!empty($feat['image']))
                    @php
                        $iconImg = $feat['image'];
                        if (!preg_match('/^https?:\/\//i', $iconImg)) {
                            $iconImg = asset(ltrim($iconImg, '/'));
                        }
                    @endphp
                    <img src="{{ $iconImg }}" alt="{{ $feat['title'] ?? '' }}" loading="lazy">
                @else
                    @include('partials.feature-showcase-icon', ['icon' => (int) ($feat['icon'] ?? 1)])
                @endif
            </span>
            <div class="fs-text">
                <h4>{{ $feat['title'] ?? '' }}</h4>
                <p>{{ $feat['description'] ?? '' }}</p>
            </div>
        </li>
        @endforeach
    </ul>
</div>
