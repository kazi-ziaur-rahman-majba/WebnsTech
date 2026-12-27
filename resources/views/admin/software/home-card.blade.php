@php
    $settings = $product?->home_card ?? \App\Models\Admin\Software\SoftwareCard::defaults($product?->short_name ?? '');
    $icons = \App\Models\Admin\Software\SoftwareCard::ICONS;
    $presetIcon = \App\Models\Admin\Software\SoftwareCard::presetIcon($settings, $product?->short_name ?? '');
    $presetTitleType = \App\Models\Admin\Software\SoftwareCard::presetTitleType($settings);
@endphp
<div id="software-card">
    <style>
        #software-card .sc-panel { padding: 16px; border: 1px solid #dce5f0; background: #f6f8fc; border-radius: 12px; }
        #software-card .sc-head { display: flex; align-items: center; justify-content: space-between; gap: 6px 12px; flex-wrap: wrap; margin-bottom: 14px; }
        #software-card h2 { display: flex; align-items: center; gap: 8px; }
        #software-card h2::before { content: ""; width: 4px; height: 17px; border-radius: 4px; background: #ffa51a; }
        #sc-upload-hint { color: #566a84; font-size: 12px; }
        #software-card .sc-actions { grid-template-columns: minmax(0,1fr) 100px; gap: 10px; }
        #software-card .sc-upload { position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 2px 7px; margin: 8px 0 0; padding: 10px 6px; background: white; color: #254168; border: 1px dashed #a5b6cc; border-radius: 8px; text-align: center; font-size: 13px; font-weight: 600; cursor: pointer; }
        #software-card .sc-upload svg { color: #c26a00; }
        #software-card .sc-upload:hover, #software-card .sc-upload:focus-within { background: #fff9ed; border-color: #e18a00; }
        #software-card .sc-upload:focus-within { outline: 2px solid #274c85; outline-offset: 2px; }
        #software-card .sc-upload input { position: absolute; width: 1px; height: 1px; clip-path: inset(50%); }
        #software-card .sc-upload small { width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #637690; font-size: 12px; font-weight: 400; }
        #software-card .sc-live { display: flex; flex-direction: column; }
        #software-card .sc-preview { flex: 1; display: grid; grid-template-columns: 68px minmax(0, 1fr); align-items: center; gap: 10px; border: 1px solid #dce4ef; border-radius: 10px; background: white; padding: 12px; color: #10233f; }
        #software-card .sc-art-wrap, #software-card .sc-title-wrap { position: relative; }
        #software-card .sc-title-wrap { width: fit-content; max-width: 100%; }
        #software-card .sc-title-wrap:has(.sc-remove:not([hidden])) { padding-right: 23px; }
        #software-card #sc-art > :is(svg, img) { display: block; width: 100%; height: 66px; object-fit: contain; color: #203856; }
        #software-card .sc-remove { position: absolute; top: -6px; right: -5px; width: 26px; height: 26px; padding: 0; background: white; color: #c62828; border: 1px solid #f6bcbc; border-radius: 50%; box-shadow: 0 2px 5px #10233f1a; cursor: pointer; }
        #software-card .sc-remove:not([hidden]) { display: grid; place-items: center; }
        #software-card .sc-remove:hover, #software-card .sc-remove:focus-visible { background: #c62828; border-color: #c62828; color: white; }
        #software-card .sc-preview strong { display: block; font-size: 20px; line-height: 1.25; overflow-wrap: anywhere; }
        #software-card .sc-preview strong img { max-width: 100%; width: auto; height: 28px; object-fit: contain; object-position: left; }
        @include('webns.pages.home.include.software-logo-styles')
        #software-card .sc-preview small { display: block; color: #43556d; font-size: 12px; margin: 4px 0; }
        #software-card .sc-preview b { font-size: 13px; }
        #software-card .sc-preview b::after { content: '→'; display: inline-block; margin-left: 6px; background: #ffbd36; border-radius: 50%; width: 22px; text-align: center; line-height: 22px; }
        @container (min-width: 565px) {
            #software-card .sc-grid { grid-template-columns: 1fr 1fr; }
        }
        @container (min-width: 835px) {
            #software-card .sc-grid { grid-template-columns: 1fr 1.15fr 1.45fr; }
        }
        @container (max-width: 834px) {
            #software-card .sc-live { order: 1; grid-column: 1 / -1; }
            #software-card .sc-preview { max-width: 390px; }
        }
        @container (max-width: 420px) {
            #software-card .sc-panel { padding: 12px; }
            #software-card .sc-actions { grid-template-columns: 1fr; }
            #software-card .sc-preview { padding: 8px; grid-template-columns: 50px minmax(0,1fr); gap: 6px; }
            #software-card .sc-preview strong { font-size: 16px; }
        }
    </style>
    <section class="sc-panel" aria-labelledby="sc-heading">
        <div class="sc-head">
            <h2 id="sc-heading">Homepage software card</h2>
            <small id="sc-upload-hint">PNG, JPG or WebP · Up to 2 MB each</small>
        </div>
        @foreach($errors->get('card.*') as $messages)
            <div class="alert alert-danger py-2" role="alert">{{ implode(' ', $messages) }}</div>
        @endforeach
        <div class="sw-grid sc-grid">
            @foreach(['icon' => 'icon', 'title' => 'title_type'] as $key => $mode)
                @php
                    $selectId = $key === 'icon' ? 'sc-icon' : 'sc-type';
                    $choices = $key === 'icon'
                        ? ['upload' => 'Custom icon'] + array_flip($icons)
                        : ['text' => 'Text', 'logo' => 'Use software logo', 'upload' => 'Custom title image'];
                    $saved = $settings[$key.'_image'] ?? null;
                @endphp
                <div class="sc-choice">
                    <label for="{{ $selectId }}" class="form-label">{{ $key === 'icon' ? 'Card icon' : 'Title format' }}</label>
                    <select class="form-select" name="card[{{ $mode }}]" id="{{ $selectId }}">
                        @foreach($choices as $value => $label)
                            <option value="{{ $value }}" @selected(old('card.'.$mode, $settings[$mode]) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label class="sc-upload" for="sc-{{ $key }}-file">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 15V3m-5 5 5-5 5 5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"/>
                        </svg>
                        {{ $saved ? 'Replace' : 'Upload' }} {{ $key === 'icon' ? 'icon' : 'title image' }}
                        <small>{{ $key === 'icon' ? 'Square icon' : 'Wide image' }}</small>
                        <input type="file" id="sc-{{ $key }}-file" name="card[{{ $key }}_image]" accept="image/png,image/jpeg,image/webp"
                               data-saved="{{ $saved ? asset($saved) : '' }}" aria-describedby="sc-upload-hint">
                    </label>
                </div>
            @endforeach
            <div class="sc-live">
                <div class="form-label">Live preview</div>
                <div class="sc-preview">
                    <div class="sc-art-wrap">
                        <div id="sc-art"></div>
                        @include('admin.software.remove-card-image', [
                            'target' => 'icon', 'preset' => $presetIcon, 'label' => 'Remove custom icon and restore preset',
                        ])
                    </div>
                    <div>
                        <div class="sc-title-wrap">
                            <strong></strong>
                            @include('admin.software.remove-card-image', [
                                'target' => 'title', 'preset' => $presetTitleType, 'label' => 'Remove image from card title',
                            ])
                        </div>
                        <small class="text-truncate"></small>
                        <b></b>
                    </div>
                </div>
                @foreach($icons as $key)
                    <template id="sc-preset-{{ $key }}">@include('webns.pages.home.include.product-art', ['icon' => $key])</template>
                @endforeach
            </div>
            <div>
                <label for="sc-title" class="form-label">Title / image alt text</label>
                <input class="form-control" id="sc-title" name="card[title]" maxlength="80" placeholder="Use software short name"
                       value="{{ old('card.title', $settings['title'] ?? '') }}">
            </div>
            <div>
                <label for="sc-description" class="form-label">Card description</label>
                <input class="form-control" id="sc-description" name="card[description]" maxlength="255" placeholder="Use software full name"
                       value="{{ old('card.description', $settings['description'] ?? '') }}">
            </div>
            <div class="sw-grid sc-actions">
                <div>
                    <label for="sc-button" class="form-label">Link text</label>
                    <input class="form-control" id="sc-button" name="card[button_text]" maxlength="40" placeholder="View details"
                           value="{{ old('card.button_text', $settings['button_text'] ?? 'View details') }}">
                </div>
                <div>
                    <label for="sc-order" class="form-label">Display order</label>
                    <input class="form-control" id="sc-order" type="number" name="card[order]" min="1" max="9999" placeholder="Last"
                           value="{{ old('card.order', $settings['order'] ?? '') }}">
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const panel = document.getElementById('software-card');
        const form = panel.closest('form');
        const preview = panel.querySelector('.sc-preview');
        const field = id => document.getElementById(id);
        const iconSelect = field('sc-icon');
        const titleSelect = field('sc-type');
        const image = (input, alt) => {
            const img = new Image();
            img.alt = alt;
            if (input.files.length) {
                img.src = URL.createObjectURL(input.files[0]);
                img.onload = img.onerror = () => URL.revokeObjectURL(img.src);
            } else if (input.dataset.saved) {
                img.src = input.dataset.saved;
            } else {
                return alt;
            }
            return img;
        };
        for (const [key, select] of [['icon', iconSelect], ['title', titleSelect]]) {
            const file = field('sc-' + key + '-file');
            const remove = field('sc-remove-' + key);
            const caption = file.parentElement.querySelector('small');
            const hint = caption.textContent;
            function syncUpload() {
                if (select.value !== 'upload') file.value = '';
                file.required = select.value === 'upload' && !file.dataset.saved;
                caption.textContent = file.files[0]?.name || hint;
            }
            file.addEventListener('input', () => {
                if (file.files.length) select.value = 'upload';
                syncUpload();
            });
            select.addEventListener('input', syncUpload);
            remove.addEventListener('click', () => {
                select.value = select.value === 'logo' ? 'text' : remove.dataset.preset;
                select.dispatchEvent(new Event('input', { bubbles: true }));
                select.focus({ preventScroll: true });
            });
            syncUpload();
        }
        function render() {
            const icon = iconSelect.value;
            const type = titleSelect.value;
            const short = field('short_name').value.trim();
            const title = field('sc-title').value.trim() || short || 'Software title';
            const full = field('name').value.replace(short + ' - ', '').replace('(' + short + ')', '').trim();
            const art = icon === 'upload' ? image(field('sc-icon-file'), 'Icon')
                : field('sc-preset-' + icon).content.cloneNode(true);
            const heading = type === 'text' ? title : image(field(type === 'logo' ? 'logo' : 'sc-title-file'), title);
            field('sc-art').replaceChildren(art);
            preview.querySelector('strong').replaceChildren(heading);
            field('sc-remove-icon').hidden = !(art instanceof HTMLImageElement);
            field('sc-remove-title').hidden = !(heading instanceof HTMLImageElement);
            preview.querySelector('small').textContent = field('sc-description').value.trim()
                || (full !== short && full) || field('more_product_description').value || field('featured_description').value || 'Software description';
            preview.querySelector('b').textContent = field('sc-button').value.trim() || 'View details';
        }
        form.addEventListener('input', event => {
            if (panel.contains(event.target) || ['short_name', 'name', 'logo', 'more_product_description', 'featured_description'].includes(event.target.id)) {
                render();
            }
        });
        render();
    });
</script>
