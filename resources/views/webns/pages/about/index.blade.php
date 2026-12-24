@extends('webns.master')

@section('title', 'About Us | WEBNS Technology Ltd.')

@section('content')
    @php
        $published = $about_details->where('status', 'Publish')->values();
        $groupedMembers = $team_members->groupBy('department');
        $departmentOrder = array_flip([
            'board-of-directors', 'operations', 'operation', 'management',
            'business-development', 'software-development', 'digital-marketing',
        ]);
        $activeDepartments = $team_departments
            ->filter(fn($department) => $groupedMembers->has($department->name))
            ->sortBy(fn($department) => $departmentOrder[$department->slug] ?? PHP_INT_MAX);
    @endphp
    @include('webns.pages.about.include.styles')
    <main class="wa">
        @include('webns.pages.about.include.about-us')
        @include('webns.pages.about.include.team')
        <section class="wa-contact">
            <div class="wa-wrap">
                <h2>Talk to our team</h2>
                <a class="wa-button" href="{{ route('contact') }}">Contact us <x-webns-icon name="ArrowRight" /></a>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('.wa-company details').forEach(section => {
            section.addEventListener('toggle', () => {
                if (section.open) section.closest('article').scrollIntoView({block: 'start'});
            });
        });
    </script>
@endsection
