@php
    $hero = $homeSections->get('hero');
    $heroTitle = $hero?->title ?: 'Business software built for Bangladesh';
    $heroSubtitle = $hero?->subtitle ?: 'WEBNS Technology Ltd. Since 2005';
    $heroDesc = $hero?->description ?: 'Manage finance, inventory, sales and HR in one ERP system, with local support from our team in Bangladesh.';
    $heroBtnText = $hero?->button_text ?: 'Explore software';
    $heroBtnLink = $hero?->button_link ?: ($products->isNotEmpty() ? '#software' : route('home.product'));
    $heroImage = $hero?->image ?: 'company/images/section/section-images/webns-erp-team.webp';
    $heroVideo = $hero?->video ?: 'company/video/home-page/webns_technology_ltd_featured_video.mp4';
    $isDefaultTitle = trim($heroTitle) === 'Business software built for Bangladesh';
    $hasSince = preg_match('/^(.*?)\s*(Since\s+\d{4})$/i', trim($heroSubtitle), $kickerParts);
@endphp
<section class="wn-hero">
    <div class="wn-wrap wn-split">
        <div class="wn-copy">
            <span class="wn-kicker">
                @if($hasSince)
                    {{ trim($kickerParts[1]) }} <span class="wn-since">{{ trim($kickerParts[2]) }}</span>
                @else
                    {{ $heroSubtitle }}
                @endif
            </span>
            <h1>
                @if($isDefaultTitle)
                    Business software<br>built for <span>Bangladesh<svg viewBox="0 0 320 14" preserveAspectRatio="none" aria-hidden="true"><path d="M2 12Q130 -8 317 7Q319 10 315 11Q148 5 2 14Z" fill="currentColor"/></svg></span>
                @else
                    {!! nl2br(e($heroTitle)) !!}
                @endif
            </h1>
            <p>{{ $heroDesc }}</p>
            <div class="wn-actions">
                <a target="_blank" rel="noopener noreferrer" class="wn-btn" href="{{ $heroBtnLink }}">{{ $heroBtnText }} <span aria-hidden="true"><x-webns-icon name="ArrowDown" /></span></a>
                <a target="_blank" rel="noopener noreferrer" class="wn-btn wn-outline" href="{{ route('demo.request') }}">Book a demo <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
            </div>
        </div>
        <div class="wn-photo">
            <img src="{{ asset($heroImage) }}" width="1536" height="1024" fetchpriority="high" alt="Colleagues reviewing business software together">
            @if($heroVideo)
                <button type="button" data-overview aria-haspopup="dialog">
                    <svg viewBox="0 0 36 36" width="34" height="34" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#ffc343"/><path d="M14 11v14l12-7z" fill="#161e2c"/></svg>
                    Watch overview
                </button>
            @endif
        </div>
    </div>
    @if($heroVideo)
        <dialog aria-label="WEBNS software overview">
            <form method="dialog"><button aria-label="Close video"><x-webns-icon name="X" size="22" /></button></form>
            <video controls playsinline muted preload="none" src="{{ asset($heroVideo) }}"></video>
        </dialog>
    @endif
</section>
