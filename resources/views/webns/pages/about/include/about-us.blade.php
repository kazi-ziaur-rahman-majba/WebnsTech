@php
    $story = $published->firstWhere('header', 'The Story of WEBNS');
    // The existing story stores the founder portrait inside its rich text.
    $portrait = null;
    if ($story && preg_match('~<img\b[^>]*\bsrc="(data:image/(?:jpeg|png|webp);base64,[^"]+)"[^>]*>~i', $story->description ?? '', $match)) {
        $portrait = $match[1];
        $storyBody = str_replace($match[0], '', $story->description);
    }
    $director = $team_members->firstWhere('name', 'Ibrahim Khalil');
@endphp
<section class="wa-hero">
    <div class="wa-wrap">
        <div class="wa-lead">
            <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> <x-webns-icon name="ArrowRight" size="14" /> About us</nav>
            <span class="wa-label">Since 2005</span>
            <h1>WEBNS<br>Technology Ltd.</h1>
            <p>Based in Dhaka, Bangladesh, we build ERP software for finance, inventory and HR teams.</p>
            <div class="wa-actions">
                <a class="wa-button" href="#team">Meet our team <x-webns-icon name="ArrowDown" /></a>
                <a target="_blank" rel="noopener noreferrer" class="wa-button wa-outline" href="{{ route('home.product') }}">Our software <x-webns-icon name="ArrowRight" /></a>
            </div>
        </div>
        @if($portrait)
            <figure>
                <img src="{{ $portrait }}" alt="Ibrahim Khalil" fetchpriority="high">
                <figcaption>
                    <strong>Ibrahim Khalil</strong>
                    <span>{{ $director?->designation ?: 'Founder' }}</span>
                </figcaption>
            </figure>
        @endif
    </div>
</section>
@if($published->isNotEmpty())
<section class="wa-wrap wa-company" aria-label="Company information">
    @foreach($published as $item)
        @php
            $body = $item === $story && $portrait ? $storyBody : $item->description;
            $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($body ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')), ' "');
            $firstSentence = preg_split('/(?<!Ltd)\.(?=\s)/u', $text, 2)[0];
            $summary = mb_strlen($firstSentence) <= 220 ? rtrim($firstSentence, '.').'.' : \Illuminate\Support\Str::words($text, 29, '…');
            $title = $item->header;
            // Two original entries have their mission and vision headings reversed.
            if ($title === 'Vision' && str_starts_with($text, 'At WEBNS Technology Ltd, our mission')) $title = 'Mission';
            if ($title === 'Mission' && str_starts_with($text, 'Our vision at WEBNS')) $title = 'Vision';
            $icon = $item === $story ? 'Building2' : 'LayoutGrid';
        @endphp
        <article>
            <div class="wa-section-title">
                @if($item->image)
                    <img src="{{ asset($item->image) }}" alt="{{ $item->alt }}">
                @else
                    <span><x-webns-icon :name="$icon" size="23" /></span>
                @endif
                <h2>{{ $title }}</h2>
            </div>
            @if(mb_strlen($text) > 230)
                <p class="wa-summary">{{ $summary }}</p>
                <details name="company">
                    <summary><span>Read more</span><span>Show less</span><x-webns-icon name="ChevronDown" size="16" /></summary>
                    <div class="wa-body">{!! $body !!}</div>
                </details>
            @else
                <div class="wa-body">{!! $body !!}</div>
            @endif
        </article>
    @endforeach
</section>
@endif
