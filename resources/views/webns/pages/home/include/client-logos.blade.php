@if(($heading = $homeSections->get('clients_header')) && isset($clients) && $clients->isNotEmpty())
<section class="wn-clients" aria-label="{{ $heading->title }}">
    <div class="wn-wrap">
        <div class="wn-client-label">
            <strong>{{ $heading->title === 'Clients' ? 'Our clients' : $heading->title }}</strong>
            <div>
                <button type="button" data-scroll="-1" aria-label="Previous clients"><x-webns-icon name="ArrowLeft" /></button>
                <button type="button" data-scroll="1" aria-label="Next clients"><x-webns-icon name="ArrowRight" /></button>
            </div>
        </div>
        <div class="wn-logo-viewport">
            <div class="wn-logos">
                @foreach($clients as $client)
                    @if($client->website_url)
                        <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                        </a>
                    @else
                        <span>
                            <img src="{{ $client->logo_url }}" width="150" height="100" alt="{{ $client->company_logo_alt ?: $client->company_name }}">
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
<script>
    (() => {
        const section = document.querySelector('.wn-clients');
        const viewport = section.querySelector('.wn-logo-viewport');
        const strip = section.querySelector('.wn-logos');
        const logos = [...strip.children];
        if (logos.length < 2) {
            section.querySelector('[data-scroll]').parentElement.hidden = true;
            return;
        }

        // Repeat one desktop viewport so the last logo flows into the first.
        for (let i = 0; i < 6; i++) {
            const copy = logos[i % logos.length].cloneNode(true);
            copy.setAttribute('aria-hidden', 'true');
            if (copy.matches('a')) copy.tabIndex = -1;
            strip.append(copy);
        }

        viewport.classList.add('is-animated');
        const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
        const pixelsPerSecond = 60;
        let visible = false;
        let hovering = section.matches(':hover') && matchMedia('(hover: hover)').matches;
        let touchX = null;
        let animation;
        let duration;

        function updatePlayback() {
            if (!animation) return;
            if (!visible || hovering || touchX !== null || reducedMotion.matches || section.querySelector(':focus-visible')) {
                animation.pause();
            } else {
                animation.play();
            }
        }

        // Animate one layer at subpixel precision and keep the same logo in view on resize.
        new ResizeObserver(([entry]) => {
            const distance = entry.contentRect.width * logos.length;
            if (!distance) return;
            const progress = animation?.effect.getComputedTiming().progress ?? 0;
            animation?.cancel();
            duration = distance * 1000 / pixelsPerSecond;
            animation = strip.animate([
                {transform: 'translate3d(0, 0, 0)'},
                {transform: `translate3d(-${distance}px, 0, 0)`}
            ], {duration, iterations: Infinity, easing: 'linear'});
            animation.currentTime = progress * duration;
            updatePlayback();
        }).observe(logos[0]);

        function seek(delta) {
            if (!animation) return;
            animation.currentTime = ((animation.currentTime + delta) % duration + duration) % duration;
        }

        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            updatePlayback();
        }).observe(section);
        reducedMotion.addEventListener('change', updatePlayback);
        for (const event of ['pointerenter', 'pointerleave']) {
            section.addEventListener(event, e => {
                if (e.pointerType === 'touch') return;
                hovering = e.type === 'pointerenter';
                updatePlayback();
            });
        }
        section.addEventListener('focusin', event => {
            updatePlayback();
            const index = logos.indexOf(event.target);
            if (animation && index >= 0 && event.target.matches(':focus-visible')) {
                const link = event.target.getBoundingClientRect();
                const bounds = viewport.getBoundingClientRect();
                if (link.left < bounds.left || link.right > bounds.right) {
                    animation.currentTime = duration * index / logos.length;
                }
            }
        });
        section.addEventListener('focusout', () => requestAnimationFrame(updatePlayback));
        viewport.addEventListener('touchstart', event => {
            touchX = event.touches[0].clientX;
            updatePlayback();
        }, {passive: true});
        viewport.addEventListener('touchmove', event => {
            const x = event.touches[0].clientX;
            if (touchX !== null && event.touches.length === 1) seek((touchX - x) * 1000 / pixelsPerSecond);
            touchX = x;
        }, {passive: true});
        for (const event of ['touchend', 'touchcancel']) {
            viewport.addEventListener(event, e => {
                touchX = e.touches[0]?.clientX ?? null;
                updatePlayback();
            }, {passive: true});
        }

        section.querySelectorAll('[data-scroll]').forEach(button => {
            button.addEventListener('click', () => {
                seek(Number(button.dataset.scroll) * duration / logos.length);
            });
        });
    })();
</script>
@endif
