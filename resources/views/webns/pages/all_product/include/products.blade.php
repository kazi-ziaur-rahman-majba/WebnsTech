<div class="pl-catalog-grid">
    @foreach($software as $product)
        <article class="pl-catalog-card" id="{{ $product->software_slug }}" data-name="{{ $product->name }}">
            <div class="pl-card-heading">
                @include('webns.pages.home.include.product-art')
                <h3>{{ $product->short_name }}</h3>
            </div>
            <p>{{ html_entity_decode(strip_tags($product->short_description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</p>
            <ul>
                @foreach(array_filter([$product->feature_one, $product->feature_two, $product->feature_three]) as $feature)
                    <li><x-webns-icon name="Check" size="18" />{{ $feature }}</li>
                @endforeach
            </ul>
            <a target="_blank" rel="noopener noreferrer" href="{{ $product->productUrl() }}" aria-label="Read more about {{ $product->short_name }}">
                Read more <x-webns-icon name="ArrowRight" size="17" />
            </a>
        </article>
    @endforeach
</div>
<p id="productEmpty" role="status" @if($software->isNotEmpty()) hidden @endif>No matching software. Try another name or feature.</p>
<script>
    (() => {
        const catalog = document.querySelector('#catalog');
        const search = catalog.querySelector('.pl-search');
        const field = search.querySelector('input');
        const cards = [...catalog.querySelectorAll('.pl-catalog-card')];
        const count = document.querySelector('#productCount');
        const empty = document.querySelector('#productEmpty');
        search.hidden = false;
        function filter() {
            const query = field.value.trim().toLowerCase();
            let matches = 0;
            cards.forEach(card => {
                const text = [card.dataset.name, card.querySelector('h3').textContent, card.querySelector('p').textContent, card.querySelector('ul').textContent].join(' ');
                card.hidden = !text.toLowerCase().includes(query);
                if (!card.hidden) matches++;
            });
            count.textContent = matches;
            empty.hidden = matches > 0;
        }
        field.value = new URLSearchParams(location.search).get('q') ?? '';
        filter();
        field.addEventListener('input', filter);
        document.querySelectorAll('#nav a[href$="#catalog"]').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelector('#nav').classList.remove('openNav');
                field.value = '';
                filter();
            });
        });
        document.querySelectorAll('#nav .search-box form, #nav .search-container form').forEach(form => {
            form.addEventListener('submit', event => {
                event.preventDefault();
                field.value = form.querySelector('input').value;
                filter();
                document.querySelector('#nav').classList.remove('openSearch');
                catalog.scrollIntoView();
                field.focus({preventScroll: true});
            });
        });
    })();
</script>
