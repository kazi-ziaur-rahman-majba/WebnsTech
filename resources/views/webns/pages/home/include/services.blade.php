@if($services->isNotEmpty())
<section class="wn-block wn-service-section">
    <div class="wn-wrap">
        @if($heading = $homeSections->get('services_header'))
            <div class="wn-heading">
                <div>
                    <span class="wn-kicker">{{ $heading->subtitle === 'our Exclusive' ? 'Implementation & support' : $heading->subtitle }}</span>
                    <h2>{{ $heading->title === 'Services' ? 'Our services' : $heading->title }}</h2>
                </div>
                <a class="wn-link" href="{{ route('contact') }}">Discuss your project <span aria-hidden="true"><x-webns-icon name="ArrowRight" /></span></a>
            </div>
        @endif
        <div class="wn-grid wn-services">
            @foreach($services as $service)
                <article>
                    @if($service->image)
                        <div class="wn-service-art"><img loading="lazy" src="{{ asset($service->image) }}" alt=""></div>
                    @endif
                    <h3>{{ $service->title === 'Installation & Implement' ? 'Installation & Implementation' : $service->title }}</h3>
                    @php
                        $parts = preg_split('/(?<=\.)\s+/', trim($service->description ?? ''), 2);
                    @endphp
                    <p>{{ $parts[0] }}</p>
                    @if(!empty($parts[1]))
                        <details>
                            <summary>
                                <span>Read more</span><span>Show less</span>
                                <x-webns-icon name="ChevronDown" size="16" />
                            </summary>
                            <p>{{ $parts[1] }}</p>
                        </details>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
