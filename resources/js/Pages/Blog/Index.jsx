import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';

export default function BlogIndex({ blogs = [], categories = [] }) {
    const [selectedCategory, setSelectedCategory] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');

    const publishedBlogs = useMemo(() => {
        return blogs
            .filter(
                (blog) =>
                    blog.status === 'Publish' &&
                    blog.category &&
                    blog.category.status === 'active'
            )
            .sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    }, [blogs]);

    const filteredBlogs = useMemo(() => {
        return publishedBlogs.filter((blog) => {
            const matchesCategory =
                selectedCategory === 'all' ||
                blog.category?.category_slug === selectedCategory;
            const q = searchQuery.trim().toLowerCase();
            const matchesSearch =
                !q ||
                blog.title?.toLowerCase().includes(q) ||
                blog.short_description?.toLowerCase().includes(q);
            return matchesCategory && matchesSearch;
        });
    }, [publishedBlogs, selectedCategory, searchQuery]);

    const activeCategories = useMemo(
        () => categories.filter((c) => c.status === 'active'),
        [categories]
    );

    const truncateText = (text, maxLen) => {
        if (!text) return '';
        const plain = text.replace(/<[^>]+>/g, '');
        return plain.length >= maxLen ? `${plain.slice(0, maxLen)}...` : plain;
    };

    const formatDate = (dateStr) => {
        if (!dateStr) return '';
        const date = new Date(dateStr);
        if (Number.isNaN(date.getTime())) return '';
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
        });
    };

    return (
        <FrontendLayout title="Blog | WEBNS Technology Ltd.">
            <style>{`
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
                    font-weight: 700;
                }
                .blog-hero-banner .breadcrumb {
                    font-size: 14px;
                    font-weight: 500;
                    background: transparent !important;
                    padding: 0;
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
            `}</style>

            {/* Top Orange Breadcrumb Banner */}
            <section className="blog-hero-banner">
                <div className="container text-center position-relative" style={{ zIndex: 2 }}>
                    <h1 className="blog-hero-title mb-2">Our Blog</h1>
                    <nav aria-label="breadcrumb" style={{ background: 'transparent', border: 'none' }}>
                        <div
                            className="d-flex justify-content-center align-items-center gap-2"
                            style={{ fontSize: '14px', fontWeight: 500 }}
                        >
                            <Link
                                href="/"
                                style={{ color: 'rgba(255, 255, 255, 0.92)', textDecoration: 'none' }}
                            >
                                Home
                            </Link>
                            <span style={{ color: 'rgba(255, 255, 255, 0.85)', fontSize: '13px' }}>
                                ::
                            </span>
                            <span style={{ color: '#ffffff', fontWeight: 700 }}>Blog</span>
                        </div>
                    </nav>
                </div>
            </section>

            {/* Main Content */}
            <section className="py-5" style={{ backgroundColor: '#f5f6f8', minHeight: '60vh' }}>
                <div className="container">
                    {publishedBlogs.length === 0 ? (
                        <div className="row">
                            <div className="col-md-10 mx-auto">
                                <div className="card shadow-sm border-0 p-4 text-center">
                                    <p className="fs-3 black-text mb-2">
                                        No Blogs are Available Right Now
                                    </p>
                                    <p className="text-color mb-0">
                                        Currently no Blogs are available.
                                    </p>
                                </div>
                            </div>
                        </div>
                    ) : (
                        <>
                            {/* Category Filter Bar & Search slightly above cards */}
                            <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
                                <div className="d-flex flex-wrap align-items-center gap-2">
                                    <button
                                        type="button"
                                        onClick={() => setSelectedCategory('all')}
                                        className="btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0"
                                        style={{
                                            backgroundColor:
                                                selectedCategory === 'all' ? '#ea580c' : '#ffffff',
                                            color:
                                                selectedCategory === 'all' ? '#ffffff' : '#374151',
                                            boxShadow: '0 1px 3px rgba(0,0,0,0.08)',
                                            transition: 'all 0.2s ease',
                                        }}
                                    >
                                        All
                                    </button>
                                    {activeCategories.map((cat) => {
                                        const isSelected = selectedCategory === cat.category_slug;
                                        return (
                                            <button
                                                key={cat.id}
                                                type="button"
                                                onClick={() => setSelectedCategory(cat.category_slug)}
                                                className="btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0"
                                                style={{
                                                    backgroundColor: isSelected ? '#ea580c' : '#ffffff',
                                                    color: isSelected ? '#ffffff' : '#374151',
                                                    boxShadow: '0 1px 3px rgba(0,0,0,0.08)',
                                                    transition: 'all 0.2s ease',
                                                }}
                                            >
                                                {cat.name || cat.category_name}
                                            </button>
                                        );
                                    })}
                                </div>

                                <div style={{ minWidth: '240px', maxWidth: '320px', width: '100%' }}>
                                    <input
                                        type="text"
                                        className="form-control border-0 shadow-sm"
                                        placeholder="Search blogs..."
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        style={{ borderRadius: '999px', padding: '8px 16px', fontSize: '14px' }}
                                    />
                                </div>
                            </div>

                            {/* 3-Column Blog Card Grid */}
                            {filteredBlogs.length === 0 ? (
                                <div className="card shadow-sm border-0 p-5 text-center bg-white">
                                    <p className="mb-0 text-color">
                                        No matching blogs found.
                                    </p>
                                </div>
                            ) : (
                                <div className="row g-4" id="blogs">
                                    {filteredBlogs.map((blog) => (
                                        <div key={blog.id} className="col-lg-4 col-md-6 d-flex">
                                            <article
                                                className="card border-0 shadow-sm w-100 d-flex flex-column overflow-hidden bg-white"
                                                style={{
                                                    borderRadius: '6px',
                                                    transition: 'transform 0.2s ease, box-shadow 0.2s ease',
                                                }}
                                            >
                                                <a
                                                    href={`/blog/${blog.slug}`}
                                                    className="d-block overflow-hidden"
                                                    style={{ height: '215px' }}
                                                >
                                                    <img
                                                        className="w-100 h-100 object-fit-cover"
                                                        src={
                                                            blog.image?.startsWith('http')
                                                                ? blog.image
                                                                : `/${blog.image?.replace(/^\/+/, '')}`
                                                        }
                                                        alt={blog.alt || blog.title}
                                                    />
                                                </a>

                                                <div className="card-body p-3 d-flex flex-column flex-grow-1">
                                                    <div
                                                        className="mb-1 d-flex flex-wrap align-items-center gap-1"
                                                        style={{ fontSize: '12px' }}
                                                    >
                                                        {blog.created_at && (
                                                            <span
                                                                className="fw-semibold"
                                                                style={{ color: '#ea580c' }}
                                                            >
                                                                {formatDate(blog.created_at)}
                                                            </span>
                                                        )}
                                                        {blog.created_at && (
                                                            <span className="text-muted">•</span>
                                                        )}
                                                        <span className="text-muted">
                                                            By {blog.author || 'WEBNS Technology Ltd.'}
                                                        </span>
                                                    </div>

                                                    <h2
                                                        className="fw-bold mb-2"
                                                        style={{
                                                            fontSize: '17px',
                                                            lineHeight: '1.35',
                                                            color: '#111827',
                                                        }}
                                                    >
                                                        <a
                                                            className="text-decoration-none"
                                                            style={{ color: '#111827' }}
                                                            href={`/blog/${blog.slug}`}
                                                        >
                                                            {blog.title?.length >= 85
                                                                ? `${blog.title.slice(0, 82)}...`
                                                                : blog.title}
                                                        </a>
                                                    </h2>

                                                    <p
                                                        className="mb-3 flex-grow-1"
                                                        style={{
                                                            fontSize: '13.5px',
                                                            lineHeight: '1.5',
                                                            color: '#6b7280',
                                                        }}
                                                    >
                                                        {truncateText(blog.short_description, 115)}
                                                    </p>

                                                    <div className="mt-auto">
                                                        <a
                                                            href={`/blog/${blog.slug}`}
                                                            className="text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1"
                                                            style={{
                                                                fontSize: '12px',
                                                                letterSpacing: '0.04em',
                                                                color: '#ea580c',
                                                            }}
                                                        >
                                                            Read More <span aria-hidden="true">→</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </>
                    )}
                </div>
            </section>
        </FrontendLayout>
    );
}
