@php
    $editing = $software !== null;
    $submitLabel = $editing ? 'Save changes' : 'Create software';
@endphp
@include('admin.software.form-styles')

<section class="sw-editor">
    @if(session('message'))
        <div class="alert alert-success" role="status">{{ session('message') }}</div>
    @endif
    <form method="post" action="{{ $editing ? route('software.update', $software->id) : route('software.store') }}" enctype="multipart/form-data">
        @csrf
        @if($editing)
            @method('patch')
        @endif
        <header class="sw-heading">
            <a class="sw-back" href="{{ route('software.index') }}" aria-label="Back to Manage Software" title="Manage Software">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
            </a>
            <h1>{{ $editing ? 'Edit Software' : 'Add Software' }}</h1>
            @if($editing)
                <span class="sw-id">ID {{ $software->id }}</span>
            @endif
            <button class="btn sw-submit" type="submit">{{ $submitLabel }}</button>
        </header>
        <div class="sw-body">
            <div class="sw-grid sw-names">
                <div>
                    <label for="short_name" class="form-label">Software short name</label>
                    <input class="form-control" type="text" name="short_name" id="short_name" maxlength="60" value="{{ old('short_name', $software?->short_name) }}" placeholder="e.g. Steps ERP" required>
                </div>
                <div>
                    <label for="name" class="form-label">Full software name</label>
                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name', $software?->name) }}" placeholder="e.g. Steps ERP - Enterprise Resource Planning" required>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
            </div>

            @include('admin.software.home-card', ['product' => $software])

            <h2>Software details</h2>
            @foreach(['featured_description' => 'Featured description', 'more_product_description' => 'More software description'] as $key => $label)
                <div>
                    <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                    @if($editing)
                        <input class="form-control" type="text" name="{{ $key }}" id="{{ $key }}" value="{{ old($key, $software->$key) }}"
                               @if($key === 'featured_description') minlength="70" maxlength="73" required @else minlength="80" maxlength="100" @endif>
                    @else
                        <textarea class="form-control summernote" name="{{ $key }}" id="{{ $key }}">{{ old($key) }}</textarea>
                    @endif
                    <x-input-error :messages="$errors->get($key)" class="mt-2" />
                </div>
            @endforeach

            @foreach(['logo' => 'Software logo', 'image' => 'Cover image'] as $key => $label)
                @php($alt = $key === 'logo' ? 'logo_alt' : 'alt')
                <div class="sw-grid sw-media">
                    <div>
                        <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                        <input class="form-control" type="file" name="{{ $key }}" id="{{ $key }}" data-saved="{{ $software?->$key ? asset($software->$key) : '' }}" @required(!$editing)>
                    </div>
                    <div>
                        <label for="{{ $alt }}" class="form-label">{{ $label }} alt text</label>
                        <input class="form-control" type="text" name="{{ $alt }}" id="{{ $alt }}" value="{{ old($alt, $software?->$alt) }}" required>
                    </div>
                    @if($software?->$key)
                        <img src="{{ asset($software->$key) }}" alt="{{ $software->$alt }}">
                    @endif
                </div>
            @endforeach

            <div>
                <label for="short_description" class="form-label">Short description</label>
                <textarea class="form-control summernote" name="short_description" id="short_description" rows="3">{{ old('short_description', $software?->short_description) }}</textarea>
            </div>
            <div class="sw-grid sw-features">
                @foreach(['feature_one', 'feature_two', 'feature_three'] as $key)
                    <div>
                        <label for="{{ $key }}" class="form-label">Key feature {{ $loop->iteration }}</label>
                        <input class="form-control" type="text" name="{{ $key }}" id="{{ $key }}" value="{{ old($key, $software?->$key) }}" maxlength="35" required>
                    </div>
                @endforeach
            </div>
            <div>
                <label for="editor" class="form-label">Software description</label>
                <textarea class="form-control summernote" name="description" id="editor" rows="10">{{ old('description', $software?->description) }}</textarea>
            </div>
            @include('admin.include.seo-fields', ['seo' => $seo])
        </div>
        <footer class="sw-actions">
            <a href="{{ route('software.index') }}" class="btn btn-light">Cancel</a>
            <button class="btn sw-submit" type="submit">{{ $submitLabel }}</button>
        </footer>
    </form>
</section>
