@extends('webns.master')

@php
    // Admin > Blog > Meta Title / Meta Description, falling back to the post itself.
    $seoTitle = $blog->meta_title ?: $blog->title;
    $seoDescription = $blog->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($blog->description)))), 160);
@endphp

@section('meta-info')
    <meta name="keywords" content="{{ $blog->tags->pluck('name')->implode(', ') }}">
    <meta name="author" content="WEBNS Technology Ltd.">
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDescription }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="blog">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ asset($blog->image) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="WEBNS Technology Ltd.">
    <meta name="robots" content="index, follow">


@endsection

@section('title')
    {{ $seoTitle }}
@endsection

@section('content')

    {{--    Left Side Social Icon--}}
    <section class="left-social-icons">
        @include('webns.include.left-side-social-icon')
    </section>

    {{-- Top Orange Breadcrumb Banner --}}
    <section class="blog-hero-banner">
        <div class="container text-center position-relative" style="z-index: 2;">
            <h1 class="blog-hero-title mb-2">{{ $blog->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('home.blog') }}">Blog</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $blog->title }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5 blog-detail-section">
        <div class="container">
            <div class="row g-4">
                {{-- Left Column: Main Blog Content --}}
                <div class="col-lg-8">
                    @if($blog->status == 'Publish')
                        <article class="blog-article-card">
                            {{-- Featured Image --}}
                            @if($blog->image)
                                <div class="blog-featured-img-wrap mb-4">
                                    <img
                                        src="{{ asset($blog->image) }}"
                                        srcset="{{ asset($blog->image) }}"
                                        alt="{{ $blog->alt ?? $blog->title }}"
                                        class="img-fluid w-100 blog-featured-img"
                                    />
                                </div>
                            @endif

                            {{-- Meta Info & Share --}}
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 blog-meta-row">
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    @if($blog->category)
                                        <span class="blog-meta-item">
                                            <i class="fa-solid fa-folder-open text-orange me-1"></i>
                                            {{ $blog->category->name }}
                                        </span>
                                    @endif
                                    <span class="blog-meta-item">
                                        <i class="fa-regular fa-calendar text-orange me-1"></i>
                                        {{ $blog->created_at->format('d F, Y') }}
                                    </span>
                                </div>
                                <div class="social d-flex align-items-center">
                                    {!! $shareButtons !!}
                                    <button class="copyUrlButton btn bg-transparent border-0 p-0 ms-1" data-bs-placement="top" title="URL Copied">
                                        <i class="fa-solid fa-link"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Blog Title --}}
                            <h1 class="blog-main-title mb-4">
                                {{ $blog->title }}
                            </h1>

                            {{-- Blog Body --}}
                            <div class="blog-article-body">
                                {!! $blog->description !!}
                            </div>

                            {{-- Bottom Share --}}
                            <div class="blog-share-footer mt-5 pt-4 border-top d-flex flex-wrap align-items-center gap-3">
                                <span class="fw-bold text-dark" style="font-size: 18px;">Share:</span>
                                <div class="social d-flex align-items-center">
                                    {!! $shareButtons !!}
                                    <button class="copyUrlButton btn bg-transparent border-0 p-0 ms-1" data-bs-placement="top" title="URL Copied">
                                        <i class="fa-solid fa-link"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>

                {{-- Right Column: Sidebar --}}
                <div class="col-lg-4">
                    <aside class="blog-sidebar-card">
                        <h3 class="blog-sidebar-title">Recent Blog Posts</h3>
                        <div class="blog-sidebar-list">
                            @php
                                $sidebarBlogs = $blogs->where('status', 'Publish')->where('id', '!=', $blog->id)->sortByDesc('created_at')->take(6);
                            @endphp
                            @forelse($sidebarBlogs as $recentBlog)
                                <a href="{{ route('blog.single', $recentBlog->slug) }}" class="blog-sidebar-item">
                                    <div class="blog-sidebar-thumb">
                                        <img
                                            src="{{ asset($recentBlog->image) }}"
                                            alt="{{ $recentBlog->alt ?? $recentBlog->title }}"
                                        />
                                    </div>
                                    <div class="blog-sidebar-info">
                                        <h5 class="blog-sidebar-item-title">
                                            {{ \Illuminate\Support\Str::limit($recentBlog->title, 65) }}
                                        </h5>
                                        <span class="blog-sidebar-item-meta">
                                            {{ $recentBlog->created_at->format('M d, Y') }}
                                            @if($recentBlog->category)
                                                · {{ $recentBlog->category->name }}
                                            @endif
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <p class="text-muted small mb-0">No other blog posts available.</p>
                            @endforelse
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips for all buttons with the class 'copyUrlButton'
            var copyButtons = document.querySelectorAll('.copyUrlButton');
            copyButtons.forEach(function(button) {
                var tooltip = new bootstrap.Tooltip(button, {
                    trigger: 'manual'
                });

                button.addEventListener('click', function() {
                    // Get the current URL using PHP
                    var currentUrl = "{{ url()->current() }}";

                    // Create a temporary input element
                    var tempInput = document.createElement('input');
                    tempInput.value = currentUrl;
                    document.body.appendChild(tempInput);

                    // Select the URL text
                    tempInput.select();
                    tempInput.setSelectionRange(0, 99999); /* For mobile devices */

                    // Copy the URL to the clipboard
                    document.execCommand('copy');

                    // Remove the temporary input
                    document.body.removeChild(tempInput);

                    // Show the tooltip
                    tooltip.show();

                    // Hide the tooltip after 2 seconds
                    setTimeout(function() {
                        tooltip.hide();
                    }, 2000);
                });
            });
        });
    </script>

    <style>
        /* Orange Breadcrumb Banner */
        .blog-hero-banner {
            background-color: #ea580c;
            background-image:
                linear-gradient(135deg, rgba(234, 88, 12, 0.92) 0%, rgba(249, 115, 22, 0.88) 50%, rgba(245, 158, 11, 0.92) 100%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cpolygon fill='%23ffffff' fill-opacity='0.08' points='0,0 80,0 40,70'/%3E%3Cpolygon fill='%23000000' fill-opacity='0.06' points='80,0 160,0 120,70'/%3E%3Cpolygon fill='%23ffffff' fill-opacity='0.05' points='40,70 120,70 80,140'/%3E%3Cpolygon fill='%23000000' fill-opacity='0.05' points='0,80 40,160 0,160'/%3E%3Cpolygon fill='%23ffffff' fill-opacity='0.07' points='160,80 160,160 120,160'/%3E%3C/svg%3E");
            background-size: cover, 160px 160px;
            padding: 44px 0;
            min-height: 140px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .blog-hero-title {
            color: #111827;
            font-size: 28px;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }
        .blog-hero-banner .breadcrumb {
            font-size: 14px;
            font-weight: 500;
        }
        .blog-hero-banner .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.92) !important;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .blog-hero-banner .breadcrumb-item a:hover {
            color: #ffffff !important;
            text-decoration: underline;
        }
        .blog-hero-banner .breadcrumb-item.active {
            color: #ffffff !important;
            font-weight: 700;
        }
        .blog-hero-banner .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.85);
            content: "::";
            font-size: 13px;
            padding-right: 8px;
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

        .text-orange {
            color: #f97316 !important;
        }

        /* Main Article Card */
        .blog-article-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            border: 1px solid #eef0f3;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }
        .blog-featured-img-wrap {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f3e8dd;
            background: #fffaf5;
            box-shadow: 0 8px 24px rgba(249, 115, 22, 0.08);
            position: relative;
            padding-top: 5px;
        }
        .blog-featured-img-wrap::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ea580c 0%, #f97316 50%, #f59e0b 100%);
        }
        .blog-featured-img {
            max-height: 440px;
            object-fit: cover;
            display: block;
        }
        .blog-meta-row {
            font-size: 14px;
            color: #6b7280;
        }
        .blog-meta-item {
            display: inline-flex;
            align-items: center;
            font-weight: 500;
        }
        .blog-main-title {
            font-size: 28px;
            font-weight: 800;
            color: #111827;
            line-height: 1.35;
        }

        /* Article Body Typography */
        .blog-article-body {
            font-size: 16px;
            line-height: 1.8;
            color: #374151;
        }
        .blog-article-body p {
            margin-bottom: 1.15rem;
        }
        .blog-article-body h2,
        .blog-article-body h3,
        .blog-article-body h4 {
            color: #111827;
            font-weight: 700;
            margin-top: 1.8rem;
            margin-bottom: 0.85rem;
            line-height: 1.35;
        }
        .blog-article-body h2 { font-size: 22px; }
        .blog-article-body h3 { font-size: 19px; }
        .blog-article-body h4 { font-size: 17px; }
        .blog-article-body ul,
        .blog-article-body ol {
            padding-left: 1.4rem;
            margin-bottom: 1.25rem;
        }
        .blog-article-body li {
            margin-bottom: 0.45rem;
        }
        .blog-article-body img {
            max-width: 100%;
            height: auto !important;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .blog-article-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            font-size: 14px;
            border: 1px solid #e5e7eb;
        }
        .blog-article-body table th {
            background-color: #f9fafb;
            color: #111827;
            font-weight: 700;
            text-align: left;
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
        }
        .blog-article-body table td {
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .blog-article-body table tr:nth-child(even) td {
            background-color: #fcfcfd;
        }

        /* Sidebar */
        .blog-sidebar-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 22px;
            border: 1px solid #eef0f3;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 90px;
        }
        .blog-sidebar-title {
            font-size: 18px;
            font-weight: 700;
            color: #f97316;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 2px solid #f3f4f6;
        }
        .blog-sidebar-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .blog-sidebar-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            text-decoration: none;
            padding-bottom: 14px;
            border-bottom: 1px solid #f3f4f6;
            transition: transform 0.15s ease;
        }
        .blog-sidebar-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .blog-sidebar-item:hover .blog-sidebar-item-title {
            color: #f97316;
        }
        .blog-sidebar-thumb {
            width: 84px;
            height: 62px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
            background: #f3f4f6;
        }
        .blog-sidebar-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .blog-sidebar-info {
            flex: 1;
            min-width: 0;
        }
        .blog-sidebar-item-title {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            line-height: 1.4;
            margin: 0 0 4px 0;
            transition: color 0.2s ease;
        }
        .blog-sidebar-item-meta {
            font-size: 12px;
            color: #9ca3af;
            display: block;
        }

        /* Social Share */
        .social ul {
            display: flex !important;
            margin: 0 !important;
            padding: 0 !important;
            list-style: none;
            align-items: center;
        }
        .social ul > li {
            text-decoration: none !important;
            display: flex !important;
        }
        .social a span {
            color: #f97316;
            margin: 0 10px 0 0 !important;
            font-size: 18px !important;
            transition: color 0.2s ease;
        }
        .social a span:hover {
            color: var(--ash, #374151);
        }
        .social .copyUrlButton i {
            color: #f97316;
            font-size: 18px;
        }
        .social .copyUrlButton i:hover {
            color: var(--ash, #374151);
        }
        .tooltip-inner {
            background-color: var(--yellow, #f97316) !important;
            color: #ffffff;
        }
        .tooltip-arrow::before {
            border-bottom-color: var(--yellow, #f97316) !important;
            border-top-color: var(--yellow, #f97316) !important;
        }

        @media (max-width: 767.98px) {
            .blog-article-card {
                padding: 18px;
            }
            .blog-main-title {
                font-size: 22px;
            }
        }
    </style>

@endsection
