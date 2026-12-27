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
</section>
<script>
    (() => {
        const section = document.querySelector('.wn-clients');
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

        const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
        let visible = false;
        let hovering = section.matches(':hover') && matchMedia('(hover: hover)').matches;
        let touching = false;
        let frame;
        let logoWidth = logos[0].getBoundingClientRect().width;

        function updatePlayback() {
            cancelAnimationFrame(frame);
            if (!visible || !logoWidth || hovering || touching || reducedMotion.matches ||
                section.querySelector(':focus-visible')) return;

            let position = strip.scrollLeft;
            let previous = performance.now();
            const cycle = logos.length * logoWidth;
            function advance(now) {
                // Keep fractional pixels between frames, including on high refresh rate screens.
                const elapsed = Math.min(64, Math.max(0, now - previous));
                previous = now;
                position = (position + elapsed * 36 / 1000) % cycle;
                strip.scrollLeft = position;
                frame = requestAnimationFrame(advance);
            }
            frame = requestAnimationFrame(advance);
        }

        new ResizeObserver(() => {
            logoWidth = logos[0].getBoundingClientRect().width;
            updatePlayback();
        }).observe(strip);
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
        section.addEventListener('focusin', updatePlayback);
        section.addEventListener('focusout', () => requestAnimationFrame(updatePlayback));
        for (const event of ['touchstart', 'touchend', 'touchcancel']) {
            strip.addEventListener(event, e => {
                touching = e.touches.length > 0;
                updatePlayback();
            }, {passive: true});
        }

        section.querySelectorAll('[data-scroll]').forEach(button => {
            button.addEventListener('click', () => {
                const cycle = logos.length * logoWidth;
                strip.scrollLeft = (strip.scrollLeft + Number(button.dataset.scroll) * logoWidth + cycle) % cycle;
                updatePlayback();
            });
        });
    })();
</script>
@endif
