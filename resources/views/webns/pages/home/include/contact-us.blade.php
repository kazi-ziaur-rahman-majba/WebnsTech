@if($section = $homeSections->get('lets_talk'))
<section class="wn-contact">
    <div class="wn-wrap">
        <div>
            <h2>{{ trim($section->title, '"') }}</h2>
            <p>{{ $section->subtitle }}</p>
        </div>
        <a target="_blank" rel="noopener noreferrer" class="wn-btn" href="{{ $section->button_link && $section->button_link !== '/contact' ? $section->button_link : route('contact') }}">{{ $section->button_text === 'Click Here' ? 'Contact us' : ($section->button_text ?: 'Contact us') }} <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
    </div>
</section>
@endif
