@php
    $poster = $job->image && is_file(public_path($job->image)) ? asset($job->image) : null;
    $video = Str::startsWith($job->video_url ?? '', ['https://', 'http://']) ? $job->video_url : null;
    $youtubeId = $video ? $job->youtubeId() : null;
    $videoFile = $video && preg_match('/\.(mp4|webm|ogg|ogv)$/i', parse_url($video, PHP_URL_PATH) ?? '');
@endphp

@if($poster || $video)
    <div class="cr-media">
        @if($videoFile)
            <video controls playsinline preload="metadata" src="{{ $video }}" @if($poster) poster="{{ $poster }}" @endif
                   aria-label="{{ $job->job_title }} video"></video>
        @elseif($video)
            <a class="cr-video-cover" href="{{ $video }}" target="_blank" rel="noopener noreferrer"
               @if($youtubeId) data-player="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}" @endif>
                @if($poster)
                    <img src="{{ $poster }}" alt="">
                @elseif($youtubeId)
                    <div class="cr-youtube-preview" style="background-image: url('https://i.ytimg.com/vi/{{ $youtubeId }}/hqdefault.jpg')" aria-hidden="true"></div>
                @endif
                <span>
                    <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 3v18l15-9z"/></svg>
                    Watch job video
                </span>
            </a>
        @else
            <a class="cr-poster" href="{{ $poster }}" target="_blank" rel="noopener">
                <img class="cr-poster-backdrop" src="{{ $poster }}" alt="" aria-hidden="true">
                <img src="{{ $poster }}" alt="{{ $job->job_title }} job poster">
                <span>View full poster <x-webns-icon name="ArrowUpRight" size="16" /></span>
            </a>
        @endif
        @if($video && ($poster || $youtubeId || $videoFile))
            <div class="cr-media-links">
                @if($youtubeId || $videoFile)
                    <a href="{{ $video }}" target="_blank" rel="noopener noreferrer">
                        {{ $youtubeId ? 'Open on YouTube' : 'Open video' }} <x-webns-icon name="ArrowUpRight" size="16" />
                    </a>
                @endif
                @if($poster)
                    <a href="{{ $poster }}" target="_blank" rel="noopener">View full poster <x-webns-icon name="ArrowUpRight" size="16" /></a>
                @endif
            </div>
        @endif
    </div>
@endif
@if($youtubeId)
    <script>
        document.querySelector('.cr-video-cover[data-player]').addEventListener('click', function (event) {
            event.preventDefault();
            const frame = document.createElement('iframe');
            frame.title = @js($job->job_title.' video');
            frame.src = this.dataset.player + '?autoplay=1';
            frame.allow = 'autoplay; fullscreen; picture-in-picture';
            this.replaceWith(frame);
            frame.focus();
        });
    </script>
@endif
