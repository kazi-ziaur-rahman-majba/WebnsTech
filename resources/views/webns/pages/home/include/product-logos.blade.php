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
                @endphp
                <a class="wn-product" href="{{ route('home.software.single', $product->software_slug) }}" data-description="{{ $description }}">
                    @include('webns.pages.home.include.product-art')
                    <h3>{{ $product->short_name }}</h3>
                    <p>{{ $fullName && $fullName !== $product->short_name ? $fullName : $description }}</p>
                    <span class="wn-product-arrow">View details <x-webns-icon name="ArrowRight" size="16" /></span>
                </a>
            @endforeach
        </div>
        @if($products->count() > 9)
            <button hidden type="button" class="wn-btn wn-outline wn-more" data-products aria-controls="wn-products"><span></span><x-webns-icon name="ChevronDown" /></button>
        @endif
    </div>
</section>
@endif
