@if($features->isNotEmpty())
@php
    $heading = $homeSections->get('features_header');
    $defaults = collect(\App\Models\Admin\Home\HomeSection::defaultRows())->keyBy('section_key');
    // Refine only the original seed copy. Edits from the CMS take precedence.
    $benefitCopy = [
        'feature_1' => ['One dashboard', 'Track sales, orders and inventory across departments in one place.', 'PanelsTopLeft'],
        'feature_2' => ['Data protection', 'Encryption helps protect your business records and databases.', 'ShieldCheck'],
        'feature_3' => ['Everyday performance', 'Keep routine tasks moving, from posting invoices to checking stock.', 'Gauge'],
        'feature_4' => ['24/7 support', 'Reach our support team day or night when you need help.', 'Headset'],
    ];
@endphp
<section class="wn-block wn-why">
    <div class="wn-wrap wn-why-layout">
        @if($heading)
            <div class="wn-why-intro">
                <span class="wn-kicker">Why WEBNS</span>
                <h2>
                    @if($heading->title === $defaults['features_header']['title'])
                        What you get <br>with <em>WEBNS</em>
                    @else
                        {{ $heading->title }}
                    @endif
                </h2>
                <p>{{ $heading->description === $defaults['features_header']['description']
                    ? 'We’ve helped businesses in Bangladesh manage their day-to-day operations since 2005.'
                    : $heading->description }}</p>
                <a href="{{ route('about') }}" class="wn-link">About WEBNS <x-webns-icon name="ArrowRight" /></a>
            </div>
        @endif
        <div class="wn-benefits">
            @foreach($features as $feature)
                @php
                    $original = $defaults->get($feature->section_key);
                    $copy = $benefitCopy[$feature->section_key] ?? null;
                    $useDefaultCopy = $copy && $original && $feature->title === $original['title'] && $feature->description === $original['description'];
                @endphp
                <article>
                    <div class="wn-tile">
                        @if($feature->image && $feature->image !== ($original['image'] ?? null))
                            <img loading="lazy" src="{{ asset($feature->image) }}" width="28" height="28" alt="">
                        @else
                            <x-webns-icon :name="$copy[2] ?? 'Check'" size="25" />
                        @endif
                    </div>
                    <h3>{{ $useDefaultCopy ? $copy[0] : $feature->title }}</h3>
                    <p>{{ $useDefaultCopy ? $copy[1] : $feature->description }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
