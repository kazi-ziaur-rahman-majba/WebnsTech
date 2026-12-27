<div class="container-fluid pb-3 my-2">
    <div class="row">
        <div class="col-md-12 p-0 text-center">
            <div class="top-text" style="height: 100px; position: relative; overflow: hidden;">
                <p class="fw-900 text-uppercase heading-down-style">View Our</p>
                <p class="fw-900 top-contact text-capitalize heading-top-style">Events</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center p-0 m-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" style="color: var(--ash)!important; font-size: 14px; position: relative; z-index: 3;">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a class="black-text fw-700" style="font-size: 14px; position: relative; z-index: 3;">Event</a>
                        </li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        @if($events->isEmpty() || $events->every(function($event) { return $event->status != 'Publish'; }) )
            <div class="col-md-10 mx-auto">
                <div class="card shadow p-3">
                    <p class="text-center fs-2 black-text">No Events are Available Right Now</p>
                    <p class="text-center text-color">Currently no event are available but, If you are still Interested to view our event stay with WEBNS Technology Ltd.</p>
                </div>
            </div>
        @else

        <div class="col-md-9">

            @foreach($events as $event)
                <article class="entry col-12 mb-4 ">
                    <div class="grid-inner bg-white row g-0 p-3 border-0 custom-left-shadow-light all-ts" style="border-radius: 10px;">
                        <div class="col-md-5 mb-md-0 mt-md-3">
                            <a href="{{ route('events.detail', $event->event_slug) }}" class="entry-image mb-0 h-100">
                                <img src="{{ asset($event->image) }}" alt="{{ $event->alt }}" class="rounded-2" style="height: 270px; width: 430px;">
                                <div class="bg-overlay">
                                    <div class="bg-overlay-content justify-content-start align-items-start">
                                        <div class="badge bg-light black-text rounded-pill">{{ $event->event_status }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-7 p-3" >
                            <div style="margin-left: 30px;">
                                <div class="entry-meta no-separator mb-1 mt-0">
                                    <p href="#" class="text-uppercase fw-medium" style="color: #99999C;">{{$event->created_at->setTimezone('Asia/Dhaka')->format('M d, Y, h:ia') }}</p>
                                </div>

                                <div class="">
                                    <h3>
                                        <a class="black-text fw-700" href="{{ route('events.detail', $event->event_slug) }}">
                                            {{ $event->title }}
                                        </a>
                                    </h3>
                                </div>
                                <div class="my-3">
                                    <div class="mb-0 text-color text-justify event-description">{!! $event->short_description !!}</div>
                                </div>

                                <div class="entry-meta no-separator">
                                    <p class="fw-500" style="color: #99999C;"><i class="uil uil-map-marker"  style="color: #F8C243;"></i> {{$event->location}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="col-md-3">
            <div class="row">
                <div class="career-category">
                    <div class="p-3">
                        <h4 class="fw-700" style="color: var(--yellow);">
                            Event
                        </h4>
                        <ul class="navbar-nav jobFilter">
                            <li class="activeFilter">
                                <a href="#" class="nav-link fw-bold fw-700 py-2" data-filter="all" style="color: var(--ash); font-size: 16px !important;">All Event</a>
                            </li>
                            <div class="department-line-name" style="color: var(--ash);"></div>
                            @foreach($event_categories->sortByDesc('created_at') as $category)
                                <li class="nav-item">
                                    <a href="{{ route('home.events.category', $category->event_cat) }}" class="nav-link fw-bold fw-700 py-2" style="color: var(--ash);font-size: 16px !important;">{{ $category->name }} </a>
                                </li>
                                <div class="department-line-name" style="color: var(--ash);"></div>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="pagination-simple col-md-12 pt-5">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>
