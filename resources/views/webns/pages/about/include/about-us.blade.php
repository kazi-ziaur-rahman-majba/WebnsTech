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
            <!-- <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> <x-webns-icon name="ArrowRight" size="14" /> About us</nav> -->
            <span class="wa-label">Since 2005</span>
            <h1>WEBNS Technology Ltd.</h1>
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
<section class="wa-company-section" aria-label="Company information">
    <div class="wa-wrap wa-company">
        @foreach($published as $item)
            @php
                $body = $item === $story && $portrait ? $storyBody : $item->description;
                $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($body ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')), " \t\n\r\0\x0B\"“”");
                $firstSentence = preg_split('/(?<!Ltd)\.(?=\s)/u', $text, 2)[0];
                $summary = mb_strlen($firstSentence) <= 190 ? rtrim($firstSentence, '.').'.' : \Illuminate\Support\Str::words($text, 26, '…');
                $title = $item->header;
                $isSwapped = false;
                // Two original entries have their mission and vision headings reversed.
                if ($title === 'Vision' && str_starts_with($text, 'At WEBNS Technology Ltd, our mission')) {
                    $title = 'Mission';
                    $isSwapped = true;
                } elseif ($title === 'Mission' && str_starts_with($text, 'Our vision at WEBNS')) {
                    $title = 'Vision';
                    $isSwapped = true;
                }

                $lowerTitle = mb_strtolower($title);
                if (str_contains($lowerTitle, 'story')) {
                    $icon = 'Landmark';
                } elseif (str_contains($lowerTitle, 'mission')) {
                    $icon = 'Gauge';
                } elseif (str_contains($lowerTitle, 'vision')) {
                    $icon = 'ChartNoAxesCombined';
                } else {
                    $icon = 'Building2';
                }

                $isLong = mb_strlen($text) > 220;

                // Cleanly split legacy <br><br> or <p> tags into uniform paragraphs.
                $rawParagraphs = preg_split('/(?:<br\s*\/?>\s*){2,}|<\/p>\s*<p[^>]*>/iu', $body ?? '');
                $paragraphs = collect($rawParagraphs)
                    ->map(fn ($p) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($p), ENT_QUOTES | ENT_HTML5, 'UTF-8')), " \t\n\r\0\x0B\"“”"))
                    ->filter()
                    ->values();

                // Match Mission/Vision image accurately when headings were swapped.
                $cardImage = $item->image;
                if ($isSwapped) {
                    $partner = $published->first(fn ($other) => $other->id !== $item->id && in_array($other->header, ['Mission', 'Vision'], true));
                    if ($partner && $partner->image) {
                        $cardImage = $partner->image;
                    }
                }
            @endphp
            <article class="wa-card">
                <div class="wa-card-head">
                    <span class="wa-card-icon">
                        @if($cardImage)
                            <img src="{{ asset($cardImage) }}" alt="{{ $title }}">
                        @else
                            <x-webns-icon :name="$icon" size="20" />
                        @endif
                    </span>
                    <h2>{{ $title }}</h2>
                    @if($isLong)
                        <button type="button" class="wa-close-inline" data-wa-close aria-label="Show less for {{ $title }}">
                            <span>Show less</span>
                            <x-webns-icon name="X" size="14" />
                        </button>
                    @endif
                </div>

                @if($isLong)
                    <p class="wa-summary">{{ $summary }}</p>
                    <details name="company">
                        <summary class="wa-read-toggle">
                            <span class="wa-btn-more">Read more</span>
                            <span class="wa-btn-less">Show less</span>
                            <x-webns-icon name="ChevronDown" size="15" />
                        </summary>
                        <div class="wa-body {{ $paragraphs->count() >= 4 ? 'wa-body--columns' : '' }}">
                            @if($paragraphs->isNotEmpty())
                                @foreach($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            @else
                                {!! $body !!}
                            @endif
                        </div>
                    </details>
                @else
                    <div class="wa-body wa-body--compact">
                        @if($paragraphs->isNotEmpty())
                            @foreach($paragraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        @else
                            {!! $body !!}
                        @endif
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</section>
@endif
