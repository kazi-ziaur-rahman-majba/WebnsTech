@if(!request()->routeIs('home', 'contact'))
    @php
        $letsTalk = \App\Models\Admin\Home\HomeSection::where('section_key', 'lets_talk')
            ->where('status', 'active')
            ->first();
        $ltTitle = $letsTalk ? trim($letsTalk->title, '"') : "Let's Talk";
        $ltSubtitle = $letsTalk?->subtitle ?: 'Together, we can unlock new ideas and insights.';
        $ltBtnText = $letsTalk?->button_text === 'Click Here'
            ? 'Contact us'
            : ($letsTalk?->button_text ?: 'Contact us');
        $ltBtnLink = ($letsTalk?->button_link && $letsTalk->button_link !== '/contact')
            ? $letsTalk->button_link
            : route('contact');
    @endphp
    <section class="wn-global-cta" aria-label="{{ $ltTitle }}">
        <div class="wn-global-cta__wrap">
            <div>
                <h2>{{ $ltTitle }}</h2>
                <p>{{ $ltSubtitle }}</p>
            </div>
            <a target="_blank" rel="noopener noreferrer" class="wn-global-cta__btn" href="{{ $ltBtnLink }}">
                {{ $ltBtnText }}
                <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span>
            </a>
        </div>
    </section>
    <style>
        .wn-global-cta {
            padding: 29px 0;
            background:
                repeating-radial-gradient(circle at 83% 140%, transparent 0 32px, #ffffff26 33px, transparent 34px),
                linear-gradient(108deg, #ffcf64, #ffbc2b);
            color: #111f33;
        }
        .wn-global-cta,
        .wn-global-cta :is(h2, p, a, span) {
            font-family: Inter, "Segoe UI", sans-serif !important;
        }
        .wn-global-cta__wrap {
            width: min(1440px, 92%);
            margin-inline: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .wn-global-cta h2 {
            margin: 0;
            color: #111f33;
            font-size: clamp(28px, 2.65vw, 40px);
            font-weight: 720;
            letter-spacing: -.04em;
            line-height: 1.15;
            text-transform: none;
        }
        .wn-global-cta p {
            margin: 7px 0 0;
            color: #111f33;
            font-size: 15px;
            line-height: 1.6;
        }
        .wn-global-cta__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 44px;
            padding: 11px 18px;
            border-radius: 9px;
            background: #111f33;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 640;
            text-decoration: none !important;
            transition: background .18s ease, color .18s ease;
        }
        .wn-global-cta__btn:hover {
            background: #ffffff;
            color: #111f33 !important;
        }
        .wn-global-cta__btn span {
            display: inline-flex;
            align-items: center;
        }
        @media (max-width: 640px) {
            .wn-global-cta {
                padding: 24px 0;
            }
            .wn-global-cta__wrap {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }
        }
    </style>
@endif
