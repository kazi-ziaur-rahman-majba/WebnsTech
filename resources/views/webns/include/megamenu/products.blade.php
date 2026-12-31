@php
    $logos = [
        'afs' => 'company/images/section/megamenu/steps-afs-logo.png',
        'cashboi' => 'company/images/section/megamenu/cashboi-logo.png',
        'crm' => 'company/images/section/megamenu/steps-crm-logo.png',
        'diary' => 'company/images/section/megamenu/steps-diary-logo.png',
        'dis' => 'company/images/section/megamenu/steps-dis-logo.png',
        'erp' => 'company/images/section/megamenu/steps-erp-logo.png',
        'etender' => 'company/images/section/megamenu/steps-etender-logo.png?v=3',
        'fams' => 'company/images/section/megamenu/steps-fams-logo.png',
        'fms' => 'company/images/section/megamenu/steps-fms-logo.png',
        'hrms' => 'company/images/section/megamenu/steps-hrms-logo.png',
        'ims' => 'company/images/section/megamenu/steps-ims-logo.png',
        'pos' => 'company/images/section/megamenu/steps-pos-logo.png',
        'ppms' => 'company/images/section/megamenu/steps-ppms-logo.png',
        'scm' => 'company/images/section/megamenu/steps-scm-logo.png',
        'sdm' => 'company/images/section/megamenu/steps-sdm-logo.png',
        'srh' => 'company/images/section/megamenu/steps-srh-logo.png',
        'vatbangla' => 'company/images/section/megamenu/vat-bangla-logo.png?v=2',
        'vms' => 'company/images/section/megamenu/steps-vms-logo.png',
    ];
    $products = $navProducts->map(function ($product) {
        $name = trim($product->short_name);
        $label = preg_replace('/^steps/i', 'steps', preg_match('/^steps/i', $name) ? str_replace(' ', '', $name) : $name);
        $slug = $product->software_slug;

        return [
            'name' => preg_match('/^vat\s*bangla$/i', $name) ? 'VATBangla' : $label,
            'url' => $slug ? route('home.product.landing', $slug) : route('home.product'),
            'active' => $slug && request()->route('software_slug') === $slug,
        ];
    })->push(['name' => 'CashBoi', 'url' => route('cashboi.index'), 'external' => true, 'active' => false]);
@endphp

<button class="product-trigger fw-500 black-text" type="button" aria-expanded="false" aria-controls="product-panel" @if(request()->routeIs('home.product.landing')) aria-current="page" @endif>
    Products
    <svg width="13" height="13" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
</button>
<div id="product-panel" hidden>
    <div class="product-surface">
        <ul class="product-grid">
            @foreach($products as $item)
                @php
                    $key = strtolower(preg_replace('/^steps\s*/i', '', $item['name']));
                    $logo = $logos[$key] ?? null;
                @endphp
                <li>
                    <a class="product-link" href="{{ $item['url'] }}"
                       target="_blank" rel="noopener noreferrer"
                       @if($item['active']) aria-current="page" @endif>
                        @if($logo)
                            <img class="product-logo product-logo--{{ $key }}" src="{{ asset($logo) }}" alt="{{ $item['name'] }}">
                        @else
                            <span class="product-name">{{ $item['name'] }}</span>
                        @endif
                        @if($item['active'])
                            <svg class="product-check" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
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
