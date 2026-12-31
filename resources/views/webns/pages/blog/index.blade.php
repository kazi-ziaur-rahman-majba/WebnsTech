@extends('webns.master')

@section('meta-info')
    <meta name="author" content="WEBNS Technology Ltd.">
@endsection

@section('title')
    Blog | WEBNS Technology Ltd.
@endsection

@section('content')
    <style>
        .blog-hero-banner {
            background-image: url('/assets/pageBanner.svg');
            background-size: cover;
            background-position: center;
            height: 250px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .blog-hero-title {
            color: #111827;
            font-size: 28px;
            font-weight: 700;
        }
        .blog-layout-container {
            width: min(1440px, 92%);
            max-width: none;
            padding-inline: 0;
        }
        @media (max-width: 767.98px) {
            .blog-hero-title {
                font-size: 20px;
            }
            .blog-hero-banner {
                padding: 32px 0;
                min-height: 110px;
            }
        }
    </style>

    {{-- Left Side Social Icon --}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    {{-- Top Orange Breadcrumb Banner --}}
    <section class="blog-hero-banner">
        <div class="container text-center position-relative" style="z-index: 2;">
            <h1 class="blog-hero-title mb-2">Our Blog</h1>
            <nav aria-label="breadcrumb" style="background: transparent; border: none;">
                <div class="d-flex justify-content-center align-items-center gap-2" style="font-size: 14px; font-weight: 500;">
                    <a href="{{ route('home') }}" style="color: rgba(255, 255, 255, 0.92); text-decoration: none;">
                        Home
                    </a>
                    <span style="color: rgba(255, 255, 255, 0.85); font-size: 13px;">::</span>
                    <span style="color: #ffffff; font-weight: 700;">Blog</span>
                </div>
            </nav>
        </div>
    </section>


    {{-- Main Content --}}
    <section class="py-5" style="background-color: #f5f6f8; min-height: 60vh;">
        <div class="container blog-layout-container">
            <form id="blogSearchForm" action="{{ route('home.blog') }}" method="get" role="search" class="d-flex flex-wrap gap-2 align-items-center mb-4">
                <div id="blogCategoryPills" class="d-flex gap-2 flex-wrap me-auto">
                    <a href="{{ route('home.blog', $search !== '' ? ['q' => $search] : []) }}"
                       class="btn rounded-pill {{ $selectedCategory ? 'btn-outline-secondary' : 'btn-warning' }}">All</a>
                    @foreach($activeCategories as $cat)
                        <a href="{{ route('home.blog', array_filter(['category' => $cat->category_slug, 'q' => $search])) }}"
                           class="btn rounded-pill {{ $selectedCategory === $cat->category_slug ? 'btn-warning' : 'btn-outline-secondary' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
                @if($selectedCategory)
                    <input type="hidden" name="category" id="blogCategoryInput" value="{{ $selectedCategory }}">
                @endif
                <input id="blogSearchInput" type="search" class="form-control rounded-pill w-auto" name="q" value="{{ $search }}" aria-label="Search blogs" placeholder="Search blogs..." maxlength="150" autocomplete="off">
                <button type="submit" class="btn btn-dark rounded-pill">Search</button>
            </form>
            <div id="blogResults" style="transition: opacity 0.15s ease;">
            @if($publishedBlogs->isEmpty())
                <p class="card p-4 text-center">No matching blogs found.</p>
            @else
                {{-- 4-Column Blog Card Grid --}}
                <div class="row g-4" id="blogs">
                    @foreach($publishedBlogs as $blog)
                        @php
                            $plainDesc = strip_tags($blog->short_description ?? '');
                            $shortDesc = mb_strlen($plainDesc) >= 115 ? mb_substr($plainDesc, 0, 115) . '...' : $plainDesc;
                            $shortTitle = mb_strlen($blog->title ?? '') >= 85 ? mb_substr($blog->title, 0, 82) . '...' : $blog->title;
                            $imageUrl = str_starts_with($blog->image ?? '', 'http')
                                ? $blog->image
                                : asset(ltrim($blog->image ?? '', '/'));
                        @endphp
                        <div
                            class="col-lg-3 col-md-6 d-flex blog-card-item"
                            data-category="{{ $blog->category->category_slug }}"
                            data-title="{{ mb_strtolower($blog->title ?? '') }}"
                            data-desc="{{ mb_strtolower($plainDesc) }}"
                        >
                            <article
                                class="card border-0 shadow-sm w-100 d-flex flex-column overflow-hidden bg-white"
                                style="border-radius: 6px; transition: transform 0.2s ease, box-shadow 0.2s ease;"
                            >
                                <a
                                    href="{{ route('blog.single', $blog->slug) }}"
                                    class="d-block overflow-hidden"
                                    style="height: 215px;"
                                >
                                    <img
                                        class="w-100 h-100 object-fit-cover"
                                        src="{{ $imageUrl }}"
                                        alt="{{ $blog->alt ?? $blog->title }}"
                                    />
                                </a>

                                <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                    <div class="mb-1 d-flex flex-wrap align-items-center gap-1" style="font-size: 12px;">
                                        @if($blog->created_at)
                                            <span class="fw-semibold" style="color: #ea580c;">
                                                {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}
                                            </span>
                                            <span class="text-muted">&bull;</span>
                                        @endif
                                        <span class="text-muted">
                                            By {{ $blog->author ?? 'WEBNS Technology Ltd.' }}
                                        </span>
                                    </div>

                                    <h2
                                        class="fw-bold mb-2"
                                        style="font-size: 17px; line-height: 1.35; color: #111827;"
                                    >
                                        <a
                                            class="text-decoration-none"
                                            style="color: #111827;"
                                            href="{{ route('blog.single', $blog->slug) }}"
                                        >
                                            {{ $shortTitle }}
                                        </a>
                                    </h2>

                                    <p
                                        class="mb-3 flex-grow-1"
                                        style="font-size: 13.5px; line-height: 1.5; color: #6b7280;"
                                    >
                                        {{ $shortDesc }}
                                    </p>

                                    <div class="mt-auto">
                                        <a target="_blank" rel="noopener noreferrer"
                                            href="{{ route('blog.single', $blog->slug) }}"
                                            class="text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                            style="font-size: 12px; letter-spacing: 0.04em; color: #ea580c;"
                                        >
                                            Read More <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                {{ $publishedBlogs->links('pagination::bootstrap-5') }}
            @endif
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('blogSearchForm');
            var input = document.getElementById('blogSearchInput');
            var results = document.getElementById('blogResults');
            var pills = document.getElementById('blogCategoryPills');
            if (!form || !input || !results) return;

            var debounceTimer = null;
            var activeController = null;
            var lastQuery = input.value.trim();

            function buildUrl(overrideCategory) {
                var url = new URL(form.action, window.location.origin);
                var q = input.value.trim();
                var categoryInput = document.getElementById('blogCategoryInput');
                var cat = overrideCategory !== undefined ? overrideCategory : (categoryInput ? categoryInput.value : '');
                if (cat) url.searchParams.set('category', cat);
                if (q) url.searchParams.set('q', q);
                return url;
            }

            function fetchBlogs(url) {
                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();
                results.style.opacity = '0.55';
                results.style.pointerEvents = 'none';

                fetch(url.toString(), {
                    signal: activeController.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function (response) {
                    if (!response.ok) throw new Error('Search request failed');
                    return response.text();
                })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var nextResults = doc.getElementById('blogResults');
                    var nextPills = doc.getElementById('blogCategoryPills');
                    if (nextResults) results.innerHTML = nextResults.innerHTML;
                    if (nextPills && pills) pills.innerHTML = nextPills.innerHTML;
                    window.history.replaceState({}, '', url.toString());
                    lastQuery = input.value.trim();
                })
                .catch(function (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = url.toString();
                    }
                })
                .finally(function () {
                    results.style.opacity = '';
                    results.style.pointerEvents = '';
                });
            }

            function scheduleSearch() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    var currentQuery = input.value.trim();
                    if (currentQuery === lastQuery) return;
                    fetchBlogs(buildUrl());
                }, 280);
            }

            input.addEventListener('input', scheduleSearch);
            input.addEventListener('search', function () {
                clearTimeout(debounceTimer);
                var currentQuery = input.value.trim();
                if (currentQuery !== lastQuery) {
                    fetchBlogs(buildUrl());
                }
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchBlogs(buildUrl());
            });
        });
    </script>
@endsection
