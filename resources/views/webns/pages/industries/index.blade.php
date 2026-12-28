@extends('webns.master')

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
                    @if($setting->hero_badge_top_number || $setting->hero_badge_top_label)
                        <span class="ind-sc-badge b1"><b>{{ $setting->hero_badge_top_number }}</b> {{ $setting->hero_badge_top_label }}</span>
                    @endif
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
                    @if($setting->hero_badge_bottom_number || $setting->hero_badge_bottom_label)
                        <span class="ind-sc-badge b2"><b>{{ $setting->hero_badge_bottom_number }}</b> {{ $setting->hero_badge_bottom_label }}</span>
                    @endif
                </div>
            </div>
        </section>

        {{-- STATS BAR --}}
        @if(!empty($setting->stats))
            <div class="ind-facts">
                <div class="ind-wrap">
                    @foreach($setting->stats as $stat)
                        <div>
                            <b>{{ $stat['number'] ?? '' }}</b>
                            <span>{{ $stat['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- FEATURED LOGO WALL --}}
        <section class="ind-section" id="featured">
            <div class="ind-wrap">
                <h2>{{ $setting->featured_title }}</h2>
                @if($setting->featured_subtitle)
                    <p class="ind-lead">{{ $setting->featured_subtitle }}</p>
                @endif
                <div class="ind-wall">
                    @foreach($featuredClients as $client)
                        <figure>
                            <div class="ind-lg">
                                @if($client->logo_url)
                                    <img src="{{ $client->logo_url }}" alt="{{ $client->name }} logo" loading="lazy">
                                @else
                                    <span style="font-size:1.8rem;font-weight:800;color:var(--ind-ink);">{{ $client->monogram }}</span>
                                @endif
                            </div>
                            <figcaption>
                                <b title="{{ $client->name }}">{{ $client->name }}</b>
                                <small>{{ $client->sector_label }}</small>
                                @if($client->website_url)
                                    <a class="ind-vw" href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer nofollow" aria-label="Visit {{ $client->name }} website (opens in a new tab)">
                                        Visit website
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>
                                        </svg>
                                    </a>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- COMPLETE CLIENT DIRECTORY --}}
        <section class="ind-section ind-soft" id="directory">
            <div class="ind-wrap">
                <h2>{{ $setting->directory_title }}</h2>
                @if($setting->directory_subtitle)
                    <p class="ind-lead">{{ $setting->directory_subtitle }}</p>
                @endif
                <div class="ind-tools">
                    <input id="ind-q" type="search" placeholder="Search clients" aria-label="Search clients">
                    <button type="button" class="ind-tab on" data-f="all" aria-pressed="true">All {{ $sectorCounts['all'] }}</button>
                    <button type="button" class="ind-tab" data-f="pharma" aria-pressed="false">Pharmaceuticals ({{ $sectorCounts['pharma'] }})</button>
                    <button type="button" class="ind-tab" data-f="hosp" aria-pressed="false">Hospitals &amp; Diagnostics ({{ $sectorCounts['hosp'] }})</button>
                    <button type="button" class="ind-tab" data-f="other" aria-pressed="false">Industry &amp; Others ({{ $sectorCounts['other'] }})</button>
                </div>
                <p class="ind-count" id="ind-count" aria-live="polite"></p>
                <ul class="ind-dir" id="ind-dir">
                    @foreach($allClients as $client)
                        <li data-s="{{ $client->sector_slug }}" data-n="{{ mb_strtolower($client->name) }}">
                            <span class="ind-mono">{{ $client->monogram }}</span>
                            <span>
                                <b>{{ $client->name }}</b>
                                <small>{{ $client->sector_label }}</small>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- GROUPS --}}
        @if($groups->isNotEmpty())
            <section class="ind-section" id="groups">
                <div class="ind-wrap">
                    <h2>{{ $setting->groups_title }}</h2>
                    @if($setting->groups_subtitle)
                        <p class="ind-lead">{{ $setting->groups_subtitle }}</p>
                    @endif
                    <div class="ind-fam">
                        @foreach($groups as $group)
                            <article class="ind-card">
                                @if($group->logo_url)
                                    <img src="{{ $group->logo_url }}" alt="{{ $group->name }} logo" loading="lazy">
                                @endif
                                <h3>{{ $group->name }}</h3>
                                <p>{{ $group->display_subtitle }}</p>
                                @if($group->website_url)
                                    <a class="ind-vw" href="{{ $group->website_url }}" target="_blank" rel="noopener noreferrer nofollow" aria-label="Visit {{ $group->name }} website (opens in a new tab)">
                                        Visit website
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($group->entities))
                                    <ul>
                                        @foreach($group->entities as $entity)
                                            <li>{{ $entity }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- SOLUTIONS --}}
        @if($solutions->isNotEmpty())
            <section class="ind-section ind-soft" id="solutions">
                <div class="ind-wrap">
                    <h2>{{ $setting->solutions_title }}</h2>
                    @if($setting->solutions_subtitle)
                        <p class="ind-lead">{{ $setting->solutions_subtitle }}</p>
                    @endif
                    <div class="ind-grid">
                        @foreach($solutions as $solution)
                            <a class="ind-card ind-link" href="{{ $solution->url }}">
                                <span class="ind-code">{{ $solution->badge }}</span>
                                <h3>{{ $solution->title }}</h3>
                                <p>{{ $solution->description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- FAQ --}}
        @if($faqs->isNotEmpty())
            <section class="ind-section" id="faq">
                <div class="ind-wrap">
                    <h2>{{ $setting->faq_title }}</h2>
                    <div class="ind-faq-list">
                        @foreach($faqs as $faq)
                            <details>
                                <summary>{{ $faq->question }}</summary>
                                <p>{{ $faq->answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- CTA & DEMO FORM --}}
        <section class="ind-section ind-cta" id="demo">
            <div class="ind-wrap ind-two">
                <div>
                    <h2>{{ $setting->cta_title }}</h2>
                    @if($setting->cta_subtitle)
                        <p class="ind-lead">{{ $setting->cta_subtitle }}</p>
                    @endif
                    <p class="ind-cta-contact">
                        @if($setting->cta_phone)
                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $setting->cta_phone) }}">{{ $setting->cta_phone }}</a><br>
                        @endif
                        @if($setting->cta_email)
                            <a href="mailto:{{ $setting->cta_email }}">{{ $setting->cta_email }}</a><br>
                        @endif
                        @if($setting->cta_address)
                            {{ $setting->cta_address }}
                        @endif
                    </p>
                </div>

                <form id="ind-lead" action="{{ route('home.industries.demo.store') }}" method="POST">
                    @csrf
                    <label>Name
                        <input name="name" required autocomplete="name" value="{{ old('name') }}">
                    </label>
                    <label>Mobile number
                        <input name="phone" type="tel" required autocomplete="tel" pattern="(\+?88)?01[3-9][0-9]{8}" title="Bangladeshi mobile number, e.g. 01712345678" value="{{ old('phone') }}">
                    </label>
                    <label>Company
                        <input name="company" required autocomplete="organization" value="{{ old('company') }}">
                    </label>
                    <label>Industry
                        <select name="industry" required>
                            <option value="">Select</option>
                            @foreach(['Pharmaceuticals', 'Hospitals & Diagnostics', 'Manufacturing', 'Education', 'Energy', 'Real Estate', 'Non-profit', 'Other'] as $opt)
                                <option value="{{ $opt }}" @selected(old('industry') === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="ind-chk">
                        <input type="checkbox" name="wants_reference" value="yes" @checked(old('wants_reference'))>
                        I would like to speak to a client in my industry
                    </label>
                    <label>What do you want to improve? (optional)
                        <textarea name="message" rows="3">{{ old('message') }}</textarea>
                    </label>
                    <button class="ind-btn" type="submit">Request a Demo</button>
                    <p id="ind-msg" role="status" class="{{ session('message') ? 'ok' : '' }}">{{ session('message') }}</p>
                </form>
            </div>
        </section>
    </div>

    <script>
        (function () {
            var cur = 'all';
            var items = Array.prototype.slice.call(document.querySelectorAll('#ind-dir li'));
            var qi = document.getElementById('ind-q');
            var cnt = document.getElementById('ind-count');

            function apply() {
                if (!qi || !cnt) return;
                var q = qi.value.trim().toLowerCase();
                var n = 0;
                items.forEach(function (li) {
                    var ok = (cur === 'all' || li.dataset.s === cur) && (!q || li.dataset.n.indexOf(q) > -1);
                    li.hidden = !ok;
                    if (ok) n++;
                });
                cnt.textContent = 'Showing ' + n + ' of ' + items.length + ' clients';
            }

            document.querySelectorAll('.ind-tab').forEach(function (t) {
                t.addEventListener('click', function () {
                    cur = t.dataset.f;
                    document.querySelectorAll('.ind-tab').forEach(function (x) {
                        x.classList.toggle('on', x === t);
                        x.setAttribute('aria-pressed', x === t ? 'true' : 'false');
                    });
                    apply();
                });
            });

            if (qi) {
                qi.addEventListener('input', apply);
                apply();
            }

            var form = document.getElementById('ind-lead');
            var msg = document.getElementById('ind-msg');
            if (form && msg) {
                form.addEventListener('submit', function (ev) {
                    ev.preventDefault();
                    var btn = form.querySelector('button[type="submit"]');
                    btn.disabled = true;
                    msg.className = '';
                    msg.textContent = 'Sending...';

                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(form)
                    })
                    .then(function (r) {
                        return r.json().then(function (body) {
                            return { ok: r.ok, body: body };
                        });
                    })
                    .then(function (res) {
                        if (!res.ok) {
                            var firstErr = res.body && res.body.errors ? Object.values(res.body.errors)[0][0] : (res.body.message || 'Could not submit request.');
                            msg.className = 'err';
                            msg.textContent = firstErr;
                            return;
                        }
                        form.reset();
                        msg.className = 'ok';
                        msg.textContent = res.body.message || 'Thank you. Our team will contact you shortly.';
                    })
                    .catch(function () {
                        msg.className = 'err';
                        msg.textContent = 'Could not send. Please call {{ $setting->cta_phone ?: "+88 01988-000800" }}.';
                    })
                    .finally(function () {
                        btn.disabled = false;
                    });
                });
            }
        })();
    </script>
@endsection
