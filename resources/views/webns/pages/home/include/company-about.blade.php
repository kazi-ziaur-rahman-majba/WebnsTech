@if($section = $homeSections->get('who_we_are'))
<section class="wn-block wn-reverse">
    <div class="wn-wrap wn-split">
        <div>
            <span class="wn-kicker">About WEBNS</span>
            <h2>{{ $section->title }}</h2>
            <p>{{ $section->description }}</p>
            <a target="_blank" rel="noopener noreferrer" class="wn-btn" href="{{ $section->button_link && $section->button_link !== '/about' ? $section->button_link : route('about') }}">{{ $section->button_text ?: 'About us' }} <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
        </div>
        @if($section->video)
            <video autoplay muted loop playsinline disablepictureinpicture aria-label="{{ $section->title }}" src="{{ asset($section->video) }}"></video>
        @endif
    </div>
</section>
@endif
