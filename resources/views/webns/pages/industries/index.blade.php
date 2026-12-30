@extends('webns.master')

@section('og-image', asset('company/images/clients-page/1920web1.png'))

@section('meta-info')
    <meta name="title" content="{{ $setting->meta_title ?: 'Our Prestigious Clients | WEBNS Technology Ltd.' }}">
    <meta name="description" content="{{ $setting->meta_description ?: $setting->hero_subtitle }}">
    @if($setting->meta_keywords)
        <meta name="keywords" content="{{ $setting->meta_keywords }}">
    @endif
    <meta name="author" content="WEBNS Technology Ltd.">
    <link rel="stylesheet" href="{{ asset('company/css/industry-page.css') }}?v={{ filemtime(public_path('company/css/industry-page.css')) }}">
    @if($faqs->isNotEmpty())
        @php
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq->answer,
                    ],
                ])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endsection

@section('title')
    {{ $setting->meta_title ?: 'Industries & Clients | WEBNS Technology Ltd.' }}
@endsection

@section('content')
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    <div class="industry-page" id="ind-top">
        {{-- HERO --}}
        <section class="ind-hero">
            <div class="ind-wrap ind-two">
                <div class="ind-hero-copy">
                    <span class="ind-eyebrow">{{ $setting->eyebrow }}</span>
                    <h1>{{ $setting->hero_title }}</h1>
                    <p>{{ $setting->hero_subtitle }}</p>
                    <div class="ind-row">
                        <a class="ind-btn" href="{{ $setting->hero_primary_cta_url }}">{{ $setting->hero_primary_cta_label }}</a>
                        <a class="ind-btn ind-ghost" href="{{ $setting->hero_secondary_cta_url }}">{{ $setting->hero_secondary_cta_label }}</a>
                    </div>
                </div>

                <div class="ind-showcase" role="group" aria-label="Selected clients">
                    <div class="ind-sc-grid">
                        @foreach($heroClients as $client)
                            <div class="ind-sc-t">
                                @if($client->logo_url)
                                    <img src="{{ $client->logo_url }}" alt="{{ $client->display_short_name }} logo" loading="eager">
                                @else
                                    <div class="ind-mono" style="margin:auto 0;font-weight:800;color:var(--ind-ink);font-size:1.1rem;">{{ $client->monogram }}</div>
                                @endif
                                <span>{{ $client->display_short_name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- FEATURED LOGO WALL --}}
        <section class="ind-section ind-logo-wall-sec" id="featured">
            <div class="ind-wrap">
                <div class="ind-feat-head">
                    <h2>{{ $setting->featured_title }}</h2>
                    @if($setting->featured_subtitle)
                        <p class="ind-lead">{{ $setting->featured_subtitle }}</p>
                    @endif
                </div>
                <div class="ind-wall">
                    @foreach($featuredClients as $client)
                        <figure>
                            <span class="ind-sector-tag">{{ $client->sector_label }}</span>
                            <div class="ind-lg">
                                @if($client->logo_url)
                                    <img src="{{ $client->logo_url }}" alt="{{ $client->name }} logo" loading="lazy">
                                @else
                                    <span class="ind-wall-mono">{{ $client->monogram }}</span>
                                @endif
                            </div>
                            <figcaption>
                                <b title="{{ $client->name }}">{{ $client->name }}</b>
                                @if($client->website_url)
                                    <a class="ind-vw" href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer nofollow" aria-label="Visit {{ $client->name }} website (opens in a new tab)">
                                        <span>Visit</span>
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 17 17 7M9 7h8v8"/>
                                        </svg>
                                    </a>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach

                    @php
                        $gridRemainder = $featuredClients->count() % 4;
                        $moreSpan = $gridRemainder === 0 ? 4 : (4 - $gridRemainder);
                    @endphp
                    <figure class="ind-wall-more ind-span-{{ $moreSpan }}">
                        <span class="ind-more-badge">Growing Every Day</span>
                        <div class="ind-more-body">
                            <span class="ind-more-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 8v8M8 12h8"/>
                                </svg>
                            </span>
                            <h3>And many more...</h3>
                            <p>Trusted by leading organisations across Bangladesh &amp; beyond.</p>
                            <a href="{{ route('demo.request') }}" class="ind-more-btn">
                                <span>Book a Demo</span>
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        {{-- FAQ --}}
        @if($faqs->isNotEmpty())
            <section class="ind-section ind-soft" id="faq">
                <div class="ind-wrap">
                    <div class="ind-faq-layout">
                        <div class="ind-faq-aside">
                            <h2>{{ $setting->faq_title }}</h2>
                            <p class="ind-faq-sub">Everything buyers usually want to know before getting started.</p>
                            <div class="ind-faq-card">
                                <h3>Need more details?</h3>
                                <p>Tell us about your industry and our team will be happy to guide you.</p>
                                <a target="_blank" rel="noopener noreferrer" href="{{ route('contact') }}" class="ind-btn">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                    Contact Us
                                </a>
                            </div>
                        </div>
                        <div class="ind-faq-list">
                            @foreach($faqs as $idx => $faq)
                                <details @if($idx === 0) open @endif>
                                    <summary>{{ $faq->question }}</summary>
                                    <p>{{ $faq->answer }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

    </div>
@endsection
