@extends('webns.master')

@section('content')
    @php
        $products = $software->where('status', 'active')
            ->sortBy(fn ($product) => (int) ($product->home_card['order'] ?? PHP_INT_MAX))->values();
        $features = $homeSections->where('group_name', 'features')->where('section_key', '!=', 'features_header');
        $services = $homeSections->where('group_name', 'services')->where('section_key', '!=', 'services_header');
    @endphp

    @include('webns.pages.home.include.styles')
    <main class="wn-home">
        @include('webns.pages.home.include.hero-section')
        @include('webns.pages.home.include.client-logos')
        @include('webns.pages.home.include.product-logos')
        @include('webns.pages.home.include.features')
        @include('webns.pages.home.include.services')
        @include('webns.pages.home.include.platform-independent')
        @include('webns.pages.home.include.company-about')
        @include('webns.pages.home.include.demo-process-flow')
        @include('webns.pages.home.include.contact-us')
    </main>

    <script>
        (() => {
            const home = document.querySelector('.wn-home');
            const dialog = home.querySelector('dialog');
            const player = dialog.querySelector('video');
            home.querySelector('[data-overview]').addEventListener('click', () => {
                dialog.showModal();
                player.play().catch(() => {});
            });
            dialog.addEventListener('close', () => player.pause());
            dialog.addEventListener('click', event => {
                if (event.target === dialog) dialog.close();
            });

            // Explicit playback keeps muted previews running when scrolled out of view.
            home.querySelectorAll('.wn-block video').forEach(video => {
                video.play().catch(() => {
                    // Leave native autoplay enabled if the browser blocks playback.
                });
            });

            const clients = home.querySelector('.wn-logos');
            home.querySelectorAll('[data-scroll]').forEach(button => {
                button.addEventListener('click', () => {
                    const direction = Number(button.dataset.scroll);
                    const end = clients.scrollWidth - clients.clientWidth;
                    const next = clients.scrollLeft + direction * clients.clientWidth;
                    const loop = direction > 0 ? clients.scrollLeft >= end - 2 : clients.scrollLeft <= 2;
                    clients.scrollTo({left: loop ? (direction > 0 ? 0 : end) : next});
                });
            });

            const catalog = home.querySelector('#software');
            if (!catalog) return;
            const more = catalog.querySelector('[data-products]');
            if (more) {
                more.hidden = false;
                const extra = home.querySelectorAll('.wn-product:nth-child(n+10)');
                const toggle = expanded => {
                    extra.forEach(item => item.hidden = !expanded);
                    more.setAttribute('aria-expanded', String(expanded));
                    more.querySelector('span').textContent = expanded ? 'Show fewer products' : 'Show all ' + {{ $products->count() }} + ' products';
                };
                toggle(false);
                more.addEventListener('click', () => {
                    const expand = more.getAttribute('aria-expanded') !== 'true';
                    toggle(expand);
                    if (!expand) catalog.scrollIntoView();
                });
            }

            const cards = [...catalog.querySelectorAll('.wn-product')];
            const results = catalog.querySelector('[data-results]');
            const forms = document.querySelectorAll('#nav .search-box form, #nav .search-container form');
            function filterProducts(query) {
                let count = 0;
                cards.forEach(card => {
                    card.hidden = ![card.textContent, card.dataset.name, card.dataset.description].some(text => text.toLowerCase().includes(query.toLowerCase()));
                    if (!card.hidden) count++;
                });
                results.hidden = !query;
                results.querySelector('span').textContent = count + (count === 1 ? ' result' : ' results') + ' for “' + query + '”';
                if (more) {
                    more.hidden = !!query;
                    more.setAttribute('aria-expanded', 'true');
                    more.querySelector('span').textContent = 'Show fewer products';
                }
                document.getElementById('nav').classList.remove('openSearch');
                catalog.scrollIntoView();
            }
            forms.forEach(form => {
                const field = form.querySelector('input');
                field.placeholder = 'Search software';
                form.addEventListener('submit', event => {
                    event.preventDefault();
                    field.blur();
                    filterProducts(field.value.trim());
                });
            });
            results.querySelector('button').addEventListener('click', () => {
                forms.forEach(form => form.reset());
                filterProducts('');
            });
        })();
    </script>
@endsection
