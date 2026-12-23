@if($section = $homeSections->get('platform_independent'))
<section class="wn-block wn-soft">
    <div class="wn-wrap wn-split">
        <div>
            <span class="wn-kicker">{{ $section->subtitle }}</span>
            <h2>{{ $section->title }}</h2>
            <p>{{ $section->description }}</p>
        </div>
        @if($section->video)
            <video autoplay muted loop playsinline disablepictureinpicture aria-label="{{ $section->title }}" src="{{ asset($section->video) }}"></video>
        @endif
    </div>
</section>
@endif
