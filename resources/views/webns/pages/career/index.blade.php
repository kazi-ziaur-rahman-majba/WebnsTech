@extends('webns.master')

@section('title', 'Careers | WEBNS Technology Ltd.')

@section('content')
    <main class="wn-career">
        <section class="cr-hero">
            <div class="cr-wrap">
                <div>
                    <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a> <x-webns-icon name="ChevronDown" size="14" /> <span aria-current="page">Careers</span></nav>
                    <h1>Build your career<br>at WebNS</h1>
                    <p>Help businesses manage their accounts, teams and daily operations with software you build and support.</p>
                    <div class="cr-actions">
                        @if($jobs->total())
                            <a class="cr-button" href="#jobs">View openings <x-webns-icon name="ArrowDown" /></a>
                        @endif
                        <a href="{{ route('about') }}#team"><x-webns-icon name="Users" /> Meet the team</a>
                    </div>
                </div>
                <div class="cr-photo">
                    <img src="{{ asset('company/images/section/section-images/webns-erp-team.webp') }}"
                     alt="Colleagues reviewing business software together" width="1536" height="1024" fetchpriority="high">
                </div>
            </div>
        </section>

        <section class="cr-wrap" id="jobs" aria-labelledby="cr-title">
            <div class="cr-head">
                <h2 id="cr-title">Open positions <span>{{ $jobs->total() }}</span></h2>
                @if($departments->isNotEmpty())
                    <nav aria-label="Filter by department">
                        <a href="{{ route('career') }}#jobs" @unless($selected) aria-current="true" @endunless>All departments</a>
                        @foreach($departments as $department)
                            <a href="{{ route('career', ['department' => $department->slug]) }}#jobs"
                               @if($department->is($selected)) aria-current="true" @endif>{{ $department->name }}</a>
                        @endforeach
                    </nav>
                @endif
            </div>
            @forelse($jobs as $job)
                <article class="cr-job">
                    <div class="cr-role">
                        <svg class="cr-symbol" viewBox="0 0 56 56" fill="none" aria-hidden="true">
                            <circle cx="28" cy="28" r="28" fill="#fff3d3"/>
                            @switch($job->career_department?->slug)
                                @case('it')
                                    <rect x="8" y="14" width="40" height="28" rx="4" fill="#172e4a"/>
                                    <path d="M22 22l-6 6 6 6m12-12 6 6-6 6" stroke="white" stroke-width="2.5" stroke-linejoin="round"/>
                                    <path d="M30 20l-4 16M8 44h40" stroke="#ffbc24" stroke-width="3" stroke-linecap="round"/>
                                    @break
                                @case('hr-administration')
                                    <g fill="#ffbc24">
                                        <circle cx="15" cy="23" r="6"/><circle cx="41" cy="23" r="6"/>
                                        <path d="M5 40a10 10 0 0 1 20 0zm26 0a10 10 0 0 1 20 0z"/>
                                    </g>
                                    <g fill="#172e4a" stroke="#fff3d3" stroke-width="2">
                                        <circle cx="28" cy="19" r="9"/><path d="M12 45a16 16 0 0 1 32 0z"/>
                                    </g>
                                    @break
                                @default
                                    <path d="M21 18v-5h14v5" stroke="#172e4a" stroke-width="3"/>
                                    <rect x="8" y="18" width="40" height="26" rx="4" fill="#172e4a"/>
                                    <path d="M8 28l20 5 20-5" stroke="#ffbc24" stroke-width="3"/>
                                    <rect x="25" y="29" width="6" height="8" rx="1" fill="white"/>
                            @endswitch
                        </svg>
                        <div class="cr-name">
                            @if($job->career_department)
                                <span class="cr-tag">{{ $job->career_department->name }}</span>
                            @endif
                            <h3>{{ $job->job_title }}</h3>
                        </div>
                        <ul>
                            @if($job->location)
                                <li><x-webns-icon name="MapPin" />{{ $job->location }}</li>
                            @endif
                            @if($job->job_type)
                                <li><x-webns-icon name="Clock" />{{ $job->job_type }}</li>
                            @endif
                            @if($job->experience)
                                <li><x-webns-icon name="ChartNoAxesCombined" />{{ $job->experience }}{{ is_numeric($job->experience) ? ' '.Str::plural('year', (int) $job->experience) : '' }} experience</li>
                            @endif
                            @if($job->salary)
                                <li><x-webns-icon name="Wallet" /><span class="visually-hidden">Salary</span>{{ $job->salary }}</li>
                            @endif
                        </ul>
                    </div>
                    <div class="cr-end">
                        <p>Apply by <time datetime="{{ $job->deadline }}">{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</time></p>
                        <a target="_blank" rel="noopener noreferrer" href="{{ route('career.detail', $job->slug_job_title) }}" class="cr-button" aria-label="View details for {{ $job->job_title }}">View details <x-webns-icon name="ArrowRight" /></a>
                    </div>
                </article>
            @empty
                <div class="cr-job">
                    @if($jobs->total())
                        <h3>No positions on this page</h3>
                        <a target="_blank" rel="noopener noreferrer" class="cr-button" href="{{ $jobs->url(1) }}">First page <x-webns-icon name="ArrowRight" /></a>
                    @else
                        <div>
                            <h3>No open positions right now</h3>
                            <p>Check back for new roles or contact our team about future opportunities.</p>
                        </div>
                        <a target="_blank" rel="noopener noreferrer" class="cr-button" href="{{ route('contact') }}"><x-webns-icon name="Mail" /> Contact us</a>
                    @endif
                </div>
            @endforelse
            {{ $jobs->links('pagination::bootstrap-5') }}
        </section>
    </main>
@endsection
