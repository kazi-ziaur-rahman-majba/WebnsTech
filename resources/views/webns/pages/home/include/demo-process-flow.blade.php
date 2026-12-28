@if($section = $homeSections->get('schedule_demo'))
<section class="wn-block wn-soft">
    <div class="wn-wrap wn-split">
        <div>
            <span class="wn-kicker">See it in action</span>
            <h2>{{ $section->title }}</h2>
            <p>{{ $section->description }}</p>
            <a target="_blank" rel="noopener noreferrer" class="wn-btn" href="{{ $section->button_link && $section->button_link !== '/demo-request' ? $section->button_link : route('demo.request') }}">{{ $section->button_text ?: 'Request a demo' }} <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
        </div>
        @if($section->video)
            <video autoplay muted loop playsinline disablepictureinpicture aria-label="{{ $section->title }}" src="{{ asset($section->video) }}"></video>
        @endif
    </div>
</section>
@endif
