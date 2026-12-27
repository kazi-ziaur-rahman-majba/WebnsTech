@php
    $labels = [
        'icon' => 'Font Awesome icon', 'cat' => 'Filter category', 'desc' => 'Description',
        'num' => 'Number', 'q' => 'Question', 'a' => 'Answer', 'cta_btn' => 'Button text',
        'cta_desc' => 'Call to action description', 'cta_text' => 'Demo button text',
        'primary_btn_text' => 'Demo button text', 'secondary_btn_phone' => 'Phone number',
        'secondary_btn_text' => 'Call button text',
    ];
    $activeTab = collect($errors->keys())->map(fn ($error) => explode('.', $error)[1] ?? $error)
        ->first(fn ($key) => isset($sectionLabels[$key])) ?? 'hero';
@endphp
@foreach($sectionLabels as $key => $label)
    @php
        $section = $sections[$key];
        $submitted = session()->hasOldInput("sections.$key");
    @endphp
    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pane-{{ $key }}" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
            <h5 class="mb-0 fw-semibold">{{ $label }}</h5>
            <label class="form-check form-switch mb-0">
                <input type="hidden" name="sections[{{ $key }}][is_active]" value="0">
                <input class="form-check-input" type="checkbox" name="sections[{{ $key }}][is_active]" value="1"
                       @checked(old("sections.$key.is_active", $section['is_active']))>
                Show on frontend
            </label>
        </div>
        <div class="row g-3 mb-4">
            @foreach(\App\Models\Admin\Software\ProductShowcase::fields($key) as $field)
                @php $value = $section[$field] ?? ''; @endphp
                <label class="{{ $key === 'hero' && in_array($field, ['badge', 'icon']) ? 'col-md-4' : 'col-md-6' }}">
                    <span class="form-label">{{ $labels[$field] ?? \Illuminate\Support\Str::headline($field) }}</span>
                    @if(in_array($field, ['subtitle', 'cta_desc']))
                        <textarea class="form-control" rows="2" name="sections[{{ $key }}][{{ $field }}]">{{ old("sections.$key.$field", $value) }}</textarea>
                    @else
                        <input class="form-control" name="sections[{{ $key }}][{{ $field }}]" value="{{ old("sections.$key.$field", $value) }}">
                    @endif
                </label>
                @if($key === 'hero' && $field === 'icon')
                    <div class="col-md-4">
                        <label class="form-label" for="showcaseIcon">Upload icon (optional)</label>
                        <input class="form-control" id="showcaseIcon" type="file" name="hero_icon_image"
                               accept=".png,.jpg,.jpeg,.webp" aria-describedby="showcaseIconHelp">
                        <div class="form-text" id="showcaseIconHelp">PNG, JPEG or WebP up to 2 MB. The uploaded icon replaces the Font Awesome icon.</div>
                        @if(!empty($section['icon_image']))
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <img src="{{ asset($section['icon_image']) }}" alt="Current hero icon" width="36" height="36" style="object-fit: contain">
                                <label class="mb-0">
                                    <input type="checkbox" name="remove_hero_icon_image" value="1" @checked(old('remove_hero_icon_image'))>
                                    Remove uploaded icon
                                </label>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
            @if($key === 'hero')
                <div class="col-md-6">
                    <label class="form-label" for="showcaseBanner">Hero image (right side)</label>
                    <input class="form-control" id="showcaseBanner" type="file" accept=".png,.jpg,.jpeg,.webp" name="hero_banner_image">
                    <div class="form-text">Upload a single PNG, JPEG or WebP up to 5 MB. Include any text or charts in the image.</div>
                    @if(!empty($section['banner_image']))
                        <img src="{{ asset($section['banner_image']) }}" width="180" class="img-fluid mt-2 me-2" alt="Current hero image">
                        <label><input type="checkbox" value="1" name="remove_hero_banner_image"> Remove image</label>
                    @endif
                </div>
            @endif
        </div>
        @foreach(\App\Models\Admin\Software\ProductShowcase::ROWS[$key] as $list => $columns)
            @php
                $id = $key.'-'.$list;
                $rows = $submitted ? old("sections.$key.$list", []) : $section[$list];
                $heading = \Illuminate\Support\Str::headline($list);
            @endphp
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="mb-0">{{ $heading }}</h6>
                <button class="btn btn-sm btn-outline-primary pl-add-row" type="button" data-target="{{ $id }}" data-template="tpl-{{ $id }}">
                    <i class="fe fe-plus"></i> Add row
                </button>
            </div>
            @if(in_array('image', $columns))
                <p class="text-muted">PNG, JPEG or WebP up to 5 MB. @if($key === 'screens') The first screen is also the default hero preview. @endif</p>
            @endif
            <div id="{{ $id }}" class="mb-4">
                @foreach($rows as $i => $item)
                    @include('admin.product_landing.showcase-row')
                @endforeach
            </div>
            <template id="tpl-{{ $id }}">
                @include('admin.product_landing.showcase-row', ['i' => '__IDX__', 'item' => null])
            </template>
        @endforeach
    </div>
@endforeach
@if($activeTab !== 'hero')
    <script>
        document.addEventListener('DOMContentLoaded', () => document.getElementById('tab-{{ $activeTab }}').click());
    </script>
@endif
