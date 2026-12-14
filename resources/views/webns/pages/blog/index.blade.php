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

    @php
        $publishedBlogs = $blogs->filter(function ($blog) {
            return $blog->status === 'Publish' && $blog->category && $blog->category->status === 'active';
        })->sortByDesc('created_at');

        $activeCategories = $categories->filter(function ($cat) {
            return $cat->status === 'active';
        });
    @endphp

    {{-- Main Content --}}
    <section class="py-5" style="background-color: #f5f6f8; min-height: 60vh;">
        <div class="container">
            @if($publishedBlogs->isEmpty())
                <div class="row">
                    <div class="col-md-10 mx-auto">
                        <div class="card shadow-sm border-0 p-4 text-center">
                            <p class="fs-3 black-text mb-2">
                                No Blogs are Available Right Now
                            </p>
                            <p class="text-color mb-0">
                                Currently no Blogs are available.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                {{-- Category Filter Bar & Search --}}
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-2" id="blog-category-filters">
                        <button
                            type="button"
                            data-category="all"
                            class="btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0 blog-cat-btn active"
                            style="background-color: #ea580c; color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: all 0.2s ease;"
                        >
                            All
                        </button>
                        @foreach($activeCategories as $cat)
                            <button
                                type="button"
                                data-category="{{ $cat->category_slug }}"
                                class="btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0 blog-cat-btn"
                                style="background-color: #ffffff; color: #374151; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: all 0.2s ease;"
                            >
                                {{ $cat->name ?? $cat->category_name }}
                            </button>
                        @endforeach
                    </div>

                    <div style="min-width: 240px; max-width: 320px; width: 100%;">
                        <input
                            type="text"
                            id="blog-search-input"
                            class="form-control shadow-sm"
                            placeholder="Search blogs..."
                            style="border-radius: 999px; padding: 8px 16px; font-size: 14px; border: 1px solid #ea580c;"
                        />
                    </div>
                </div>

                {{-- Empty Search State --}}
                <div id="blog-empty-state" class="card shadow-sm border-0 p-5 text-center bg-white d-none">
                    <p class="mb-0 text-color">No matching blogs found.</p>
                </div>

                {{-- 3-Column Blog Card Grid --}}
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
                            class="col-lg-4 col-md-6 d-flex blog-card-item"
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
                                        <a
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
            @endif
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterBtns = document.querySelectorAll('.blog-cat-btn');
            const searchInput = document.getElementById('blog-search-input');
            const cards = document.querySelectorAll('.blog-card-item');
            const emptyState = document.getElementById('blog-empty-state');
            let selectedCategory = 'all';

            function applyFilters() {
                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const cat = card.getAttribute('data-category') || '';
                    const title = card.getAttribute('data-title') || '';
                    const desc = card.getAttribute('data-desc') || '';

                    const matchesCategory = selectedCategory === 'all' || cat === selectedCategory;
                    const matchesSearch = !query || title.includes(query) || desc.includes(query);

                    if (matchesCategory && matchesSearch) {
                        card.classList.remove('d-none');
                        card.classList.add('d-flex');
                        visibleCount++;
                    } else {
                        card.classList.add('d-none');
                        card.classList.remove('d-flex');
                    }
                });

                if (emptyState) {
                    if (visibleCount === 0) {
                        emptyState.classList.remove('d-none');
                    } else {
                        emptyState.classList.add('d-none');
                    }
                }
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectedCategory = btn.getAttribute('data-category');
                    filterBtns.forEach(function (b) {
                        b.style.backgroundColor = '#ffffff';
                        b.style.color = '#374151';
                    });
                    btn.style.backgroundColor = '#ea580c';
                    btn.style.color = '#ffffff';
                    applyFilters();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }
        });
    </script>
@endsection
