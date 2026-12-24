@extends('webns.master')

@section('content')
    @php
        $name = $software->short_name ?: $software->name;
        $fullName = trim(str_replace([$name.' - ', '('.$name.')'], '', $software->name ?? ''));
        $features = array_filter([$software->feature_one, $software->feature_two, $software->feature_three]);
        $summary = $software->short_description ?: $software->featured_description;
    @endphp
    @include('webns.pages.all_product.include.detail-styles')
    <main class="ws-detail">
        <section class="ws-hero">
            <div class="ws-wrap">
                <nav class="ws-crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <x-webns-icon name="ArrowRight" size="14" />
                    <a href="{{ route('home.product') }}">Software</a>
                    <x-webns-icon name="ArrowRight" size="14" />
                    <span aria-current="page">{{ $name }}</span>
                </nav>
                <div class="ws-intro">
                    <div>
                        <h1>{{ $name }}</h1>
                        @if($fullName && $fullName !== $name)
                            <p class="ws-title">{{ $fullName }}</p>
                        @endif
                        @if($summary)
                            <p class="ws-summary">{{ html_entity_decode(strip_tags($summary), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</p>
                        @endif
                        <div class="ws-actions">
                            <a class="ws-button" href="{{ route('demo.request') }}">Book a demo <x-webns-icon name="ArrowRight" /></a>
                            <a class="ws-button ws-outline" href="{{ route('contact') }}">Contact us <x-webns-icon name="Mail" /></a>
                        </div>
                    </div>
                    @if($software->image || $features)
                        <div class="ws-preview">
                            @if($software->image)
                                <img src="{{ asset($software->image) }}" alt="{{ str_replace('_', ' ', $software->alt ?: $name) }}" width="1100" height="300" fetchpriority="high">
                            @endif
                            @if($features)
                                <ul aria-label="Key features">
                                    @foreach($features as $feature)
                                        <li><x-webns-icon name="Check" size="19" />{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        @if(trim($description) !== '')
            <div class="ws-wrap ws-layout">
                <nav class="ws-contents" aria-label="On this page" hidden>
                    <button type="button" aria-expanded="false" aria-controls="ws-links">
                        <x-webns-icon name="Menu" /> <span>On this page</span> <x-webns-icon name="ChevronDown" />
                    </button>
                    <strong>On this page</strong>
                    <div id="ws-links"></div>
                </nav>
                <article class="ws-article">
                    <h2 id="overview">About {{ $name }}</h2>
                    <div class="ws-copy">{!! $description !!}</div>
                </article>
            </div>
            @include('webns.pages.all_product.include.detail-navigation')
        @endif

        <section class="ws-contact">
            <div class="ws-wrap">
                <div>
                    <h2>See {{ $name }} in action</h2>
                    <p>Talk to our team about your workflow and get a live demo.</p>
                </div>
                <div class="ws-actions">
                    <a class="ws-button" href="{{ route('demo.request') }}">Request a demo <x-webns-icon name="ArrowRight" /></a>
                    <a class="ws-button ws-outline" href="{{ route('home.product') }}">All software <x-webns-icon name="LayoutGrid" /></a>
                </div>
            </div>
        </section>
    </main>
@endsection
