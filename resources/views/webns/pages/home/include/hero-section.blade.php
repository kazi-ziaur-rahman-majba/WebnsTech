<section class="wn-hero">
    <div class="wn-wrap wn-split">
        <div class="wn-copy">
            <span class="wn-kicker">WEBNS Technology Ltd. <span class="wn-since">Since 2005</span></span>
            <h1>Business software<br>built for <span>Bangladesh<svg viewBox="0 0 320 14" preserveAspectRatio="none" aria-hidden="true"><path d="M2 12Q130 -8 317 7Q319 10 315 11Q148 5 2 14Z" fill="currentColor"/></svg></span></h1>
            <p>Manage finance, inventory, sales and HR in one ERP system, with local support from our team in Bangladesh.</p>
            <div class="wn-actions">
                <a class="wn-btn" href="{{ $products->isNotEmpty() ? '#software' : route('home.product') }}">Explore software <span aria-hidden="true"><x-webns-icon name="ArrowDown" /></span></a>
                <a class="wn-btn wn-outline" href="{{ route('demo.request') }}">Book a demo <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
            </div>
        </div>
        <div class="wn-photo">
            <img src="{{ asset('company/images/section/section-images/webns-erp-team.webp') }}" width="1536" height="1024" fetchpriority="high" alt="Colleagues reviewing business software together">
            <button type="button" data-overview aria-haspopup="dialog">
                <svg viewBox="0 0 36 36" width="34" height="34" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#ffc343"/><path d="M14 11v14l12-7z" fill="#161e2c"/></svg>
                Watch overview
            </button>
        </div>
    </div>
    <dialog aria-label="WEBNS software overview">
        <form method="dialog"><button aria-label="Close video"><x-webns-icon name="X" size="22" /></button></form>
        <video controls playsinline muted preload="none" src="{{ asset('company/video/home-page/webns_technology_ltd_featured_video.mp4') }}"></video>
    </dialog>
</section>
