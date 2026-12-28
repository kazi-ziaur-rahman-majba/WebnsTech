@if($products->isNotEmpty())
@php
    $softwareHeading = $homeSections->get('software_header');
@endphp
<section id="software" class="wn-block">
    <div class="wn-wrap">
        <div class="wn-heading">
            <div>
                <span class="wn-kicker">{{ $softwareHeading?->subtitle ?: 'Our software' }}</span>
                <h2>{{ $softwareHeading?->title ?: 'Software for every team' }}</h2>
            </div>
            <a class="wn-link" href="{{ $softwareHeading?->button_link ?: route('home.product') }}">{{ $softwareHeading?->button_text ?: 'View product catalog' }} <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
        </div>
        <div data-results hidden>
            <span role="status"></span>
            <button type="button" class="wn-btn wn-outline">Clear search</button>
        </div>
        <div class="wn-grid" id="wn-products">
            @foreach($products as $product)
                @php
                    $fullName = trim(str_replace([$product->short_name.' - ', '('.$product->short_name.')'], '', $product->name ?? ''));
                    $description = $product->more_product_description ?: $product->featured_description;
                    $card = $product->home_card ?? [];
                    $title = ($card['title'] ?? '') ?: $product->short_name;
                    $titleImage = match ($card['title_type'] ?? 'text') {
                        'logo' => $product->logo,
                        'upload' => $card['title_image'] ?? null,
                        default => null,
                    };
                    $caption = ($card['description'] ?? '') ?: ($fullName && $fullName !== $product->short_name ? $fullName : $description);
                @endphp
                <a target="_blank" rel="noopener noreferrer" class="wn-product" href="{{ $product->productUrl() }}"
                   data-name="{{ $product->short_name }} {{ $title }}" data-description="{{ $description }}">
                    @if(!empty($card['icon_image']))
                        <img class="wn-product-art" src="{{ asset($card['icon_image']) }}" alt="" loading="lazy">
                    @else
                        @include('webns.pages.home.include.product-art', ['icon' => $card['icon'] ?? null])
                    @endif
                    <h3>
                        @if($titleImage)
                            <img class="wn-product-title" src="{{ asset($titleImage) }}" alt="{{ $title }}">
                        @else
                            {{ $title }}
                        @endif
                    </h3>
                    <p>{{ $caption }}</p>
                    <span class="wn-product-arrow">{{ ($card['button_text'] ?? '') ?: 'View details' }} <x-webns-icon name="ArrowRight" size="16" /></span>
                </a>
            @endforeach
        </div>
        @if($products->count() > 9)
            <button hidden type="button" class="wn-btn wn-outline wn-more" data-products aria-controls="wn-products"><span></span><x-webns-icon name="ChevronDown" /></button>
        @endif
    </div>
</section>
@endif
