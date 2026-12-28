<section class="pl-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="pl-hero-badge"><strong>WEBNS</strong><span>Software catalog</span></div>
                <h1 class="pl-hero-title">Business software for your team</h1>
                <p class="pl-hero-desc">Explore tools for finance, HR, inventory, sales and production. Compare features and find the right fit for your business.</p>
                <div class="pl-actions">
                    <a href="#catalog" class="pl-btn-primary">Browse software <x-webns-icon name="ArrowDown" /></a>
                    <a target="_blank" rel="noopener noreferrer" href="{{ route('demo.request') }}" class="pl-btn-outline">Book a demo <x-webns-icon name="ArrowRight" /></a>
                </div>
            </div>
            @if($software->isNotEmpty())
                <div class="col-lg-6">
                    <div id="productShowcase" class="carousel slide pl-preview" aria-label="Software showcase">
                        <div class="carousel-inner">
                            @foreach($software as $product)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <a href="{{ $product->productUrl() }}">
                                        @if($product->image || $product->logo)
                                            <img class="{{ $product->image ? '' : 'pl-logo' }}" src="{{ asset($product->image ?: $product->logo) }}" alt="">
                                        @endif
                                        <span>{{ $product->short_name }} <x-webns-icon name="ArrowUpRight" size="16" /></span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if($software->count() > 1)
                            <div class="pl-switch">
                                @foreach(['prev' => 'ArrowLeft', 'next' => 'ArrowRight'] as $action => $icon)
                                    <button type="button" data-bs-target="#productShowcase" data-bs-slide="{{ $action }}" aria-label="{{ $action === 'prev' ? 'Previous' : 'Next' }} product">
                                        <x-webns-icon :name="$icon" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
