@extends('webns.master')

@section('title', $career_job_post->job_title.' | Careers at WEBNS Technology Ltd.')

@section('content')
    @php
        $job = $career_job_post;
        $applyUrl = route('career.job.application', $job->slug_job_title);
        $deadline = $job->deadline ? \Carbon\Carbon::parse($job->deadline, 'Asia/Dhaka') : null;
        $experience = is_numeric($job->experience)
            ? $job->experience.' '.Str::plural('year', (int) $job->experience)
            : $job->experience;
        // Older postings use standalone bold labels instead of heading tags.
        $jobDescription = preg_replace(
            '~<p\b[^>]*>\s*<(b|strong)\b[^>]*>([^<:]+):\s*</\1>\s*</p>~i',
            '<h2>$2</h2>',
            $job->job_description ?? ''
        );
        $summary = [
            ['MapPin', 'Location', $job->location],
            ['Clock', 'Employment type', $job->job_type],
            ['ChartNoAxesCombined', 'Experience', $experience],
            ['Wallet', 'Salary', $job->salary],
            ['Users', 'Vacancies', $job->vacancy],
            ['CalendarDays', 'Published on', $job->created_at?->timezone('Asia/Dhaka')->format('d M Y')],
        ];
        $networks = [
            'linkedin' => ['LinkedIn', 'LinkedinIn'],
            'facebook' => ['Facebook', 'FacebookF'],
            'whatsapp' => ['WhatsApp', 'Whatsapp'],
            'twitter' => ['X', 'XTwitter'],
            'pinterest' => ['Pinterest', 'PinterestP'],
        ];
    @endphp

    <main class="wn-career">
        <section class="cr-hero cr-detail-hero" aria-labelledby="job-title">
            <div class="cr-wrap">
                <div>
                    <nav aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Home</a>
                        <x-webns-icon name="ChevronDown" size="14" />
                        <a href="{{ route('career') }}#jobs">Careers</a>
                        <x-webns-icon name="ChevronDown" size="14" />
                        <span aria-current="page">Job details</span>
                    </nav>
                    <h1 id="job-title">{{ $job->job_title }}</h1>
                    <ul class="cr-meta">
                        @if($job->career_department?->name)
                            <li><x-webns-icon name="Building2" />{{ $job->career_department->name }}</li>
                        @endif
                        @if($job->location)
                            <li><x-webns-icon name="MapPin" />{{ $job->location }}</li>
                        @endif
                        @if($job->job_type)
                            <li><x-webns-icon name="Clock" />{{ $job->job_type }}</li>
                        @endif
                    </ul>
                    <div class="cr-actions">
                        <a target="_blank" rel="noopener noreferrer" class="cr-button" href="{{ $applyUrl }}">Apply now <x-webns-icon name="ArrowUpRight" /></a>
                        @if($deadline)
                            <p>Apply by <time datetime="{{ $deadline->toDateString() }}">{{ $deadline->format('d M Y') }}</time></p>
                        @endif
                    </div>
                </div>
                @include('webns.pages.career.workspace')
            </div>
        </section>

        <div class="cr-wrap cr-detail">
            <div class="cr-main">
                @include('webns.pages.career.media')
                <article class="cr-description" aria-label="Job description">
                    <div class="cr-copy">{!! $jobDescription !!}</div>
                    <div class="cr-actions">
                        <a href="{{ route('career') }}#jobs"><x-webns-icon name="ArrowLeft" /> All openings</a>
                        <a target="_blank" rel="noopener noreferrer" class="cr-button" href="{{ $applyUrl }}">Apply now <x-webns-icon name="ArrowUpRight" /></a>
                    </div>
                </article>
            </div>

            <aside class="cr-summary" aria-labelledby="summary-title">
                <h2 id="summary-title">Job summary</h2>
                <dl>
                    @foreach($summary as [$icon, $label, $value])
                        @if(filled($value))
                            <div>
                                <dt><x-webns-icon :name="$icon" />{{ $label }}</dt>
                                <dd>{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                    @if($deadline)
                        <div class="cr-deadline">
                            <dt><x-webns-icon name="CalendarDays" />Deadline</dt>
                            <dd><time datetime="{{ $deadline->toDateString() }}">{{ $deadline->format('d M Y') }}</time></dd>
                        </div>
                    @endif
                </dl>
                <div class="cr-share">
                    <span>Share this job</span>
                    @foreach($networks as $provider => [$name, $icon])
                        <a href="{{ $shareLinks[$provider] }}" target="_blank" rel="noopener noreferrer" aria-label="Share on {{ $name }}">
                            <x-webns-icon :name="$icon" size="16" />
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </main>
@endsection


