@php
    // Keep each product icon stable when the CMS order changes.
    $icons = [
        'erp' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'hrms' => 'M13 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM2 21v-2q0-5 7-5t7 5v2M16 5q6 3 0 6m2 4q4 1 4 6',
        'afs' => 'M4 3v17h17M8 16v-4m5 4V8m5 8V4',
        'scm' => 'M12 2 3 7v10l9 5 9-5V7zM3 7l9 5 9-5m-9 5v10M7.5 4.5l9 5',
        'ims' => 'M3 9h18v12H3zM2 4h20v5H2zM9 13h6',
        'ppms' => 'M8 5H5v16h14V5h-3M8 3h8v4H8zM8 14l3 3 5-6',
        'sdm' => 'M3 3h18v6H3zM3 15h18v6H3zM7 6h1m-1 12h1m4-9v6',
        'dis' => 'M3 16V5h11v11H9m5-8h4l3 4v4h-1m-6 0h2M9 17a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm12 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'crm' => 'M21 11a9 8 0 0 1-9 8H8l-5 3 1-7a9 8 0 1 1 17-4ZM8 9h8m-8 4h5',
        'fams' => 'M5 21V3h10v18M15 9h5v12M3 21h19M9 7h2m-2 4h2m-2 4h2',
        'fms' => 'M20 8V5H5a2 2 0 0 0 0 4h16v11H5a2 2 0 0 1-2-2V7m18 6h-5v3h5',
        'vms' => 'M3 17v-5l3-7h12l3 7v5H3zm0-6h18M6 14h1m10 0h1M5 17v3m14-3v3',
        'pos' => 'M2 3h3l3 13h11l3-9H6M11 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm8 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z',
        'vatbangla' => 'M5 3h14v18l-3-2-4 2-4-2-3 2zM9 15l6-7M9 8h.1m5.9 7h.1',
        'cashboi' => 'M5 3h14v15H7a2 2 0 0 0 0 4h12M5 3v17M9 8h6m-6 4h4',
    ];
    $products = $navProducts->map(function ($product) {
        $name = trim($product->short_name);
        $label = preg_replace('/^steps/i', 'steps', preg_match('/^steps/i', $name) ? str_replace(' ', '', $name) : $name);
        $slug = $product->software_slug;

        return [
            'name' => preg_match('/^vat\s*bangla$/i', $name) ? 'VATbangla' : $label,
            'url' => $slug ? route('home.product.landing', $slug) : route('home.product'),
            'active' => $slug && request()->route('software_slug') === $slug,
        ];
    })->push(['name' => 'CashBoi', 'url' => route('cashboi.index'), 'external' => true, 'active' => false]);
@endphp

<button class="product-trigger fw-500 black-text" type="button" aria-expanded="false" aria-controls="product-panel">
    Products
    <svg width="13" height="13" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
</button>
<div id="product-panel" hidden>
    <div class="product-surface">
        <ul class="product-grid">
            @foreach($products as $item)
                @php
                    $key = strtolower(preg_replace('/^steps/i', '', $item['name']));
                    $path = $icons[$key] ?? $icons['erp'];
                @endphp
                <li>
                    <a class="product-link" href="{{ $item['url'] }}"
                       @if($item['active']) aria-current="page" @endif
                       @if(!empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif>
                        <span class="product-symbol">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        </span>
                        <span class="product-name">{{ $item['name'] }}</span>
                        @if($item['active'])
                            <svg class="product-check" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                        @elseif(!empty($item['external']))
                            <svg class="product-external" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18 18 6M7 6h11v11"/></svg>
                        @else
                            <svg class="product-next" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
<script>
    (() => {
        const panel = document.getElementById('product-panel');
        const menu = panel.closest('.product-dropdown');
        const trigger = menu.querySelector('.product-trigger');
        const desktop = matchMedia('(min-width: 993px)');
        let hovered = false;
        let closeTimer;
        const setOpen = (open, fromHover = false) => {
            clearTimeout(closeTimer);
            hovered = fromHover;
            trigger.setAttribute('aria-expanded', String(open));
            panel.hidden = !open;
        };
        menu.addEventListener('pointerenter', event => {
            clearTimeout(closeTimer);
            if (desktop.matches && event.pointerType === 'mouse' && panel.hidden) setOpen(true, true);
        });
        menu.addEventListener('pointerleave', event => {
            if (desktop.matches && event.pointerType === 'mouse' && !panel.contains(document.activeElement)) {
                closeTimer = setTimeout(() => setOpen(false), 120);
            }
        });
        trigger.addEventListener('click', () => setOpen(panel.hidden || hovered));
        document.addEventListener('click', event => {
            if (!menu.contains(event.target)) setOpen(false);
        });
        document.addEventListener('focusin', event => {
            if (!menu.contains(event.target)) setOpen(false);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !panel.hidden) {
                setOpen(false);
                trigger.focus();
            }
        });
        desktop.addEventListener('change', () => setOpen(false));
    })();
</script>
