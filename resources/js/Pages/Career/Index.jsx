import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { Search, ArrowRight, Mail, Image as ImageIcon } from 'lucide-react';

export default function CareerIndex({
    career_departments = [],
    career_jop_posts = { data: [], links: [] },
}) {
    const [selectedDept, setSelectedDept] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');

    const publishedJobs = useMemo(() => {
        const now = new Date();
        return (career_jop_posts?.data || []).filter((job) => {
            if (job.status !== 'Publish') return false;
            if (job.deadline && new Date(job.deadline) < now) return false;
            return true;
        });
    }, [career_jop_posts]);

    const filteredJobs = useMemo(() => {
        return publishedJobs.filter((job) => {
            if (selectedDept !== 'all' && job.career_department?.slug !== selectedDept) {
                return false;
            }
            if (searchQuery.trim() !== '') {
                const q = searchQuery.toLowerCase();
                const titleMatch = job.job_title?.toLowerCase().includes(q);
                const deptMatch = job.career_department?.name?.toLowerCase().includes(q);
                const typeMatch = job.job_type?.toLowerCase().includes(q);
                if (!titleMatch && !deptMatch && !typeMatch) return false;
            }
            return true;
        });
    }, [publishedJobs, selectedDept, searchQuery]);

    const deptCounts = useMemo(() => {
        const counts = { all: publishedJobs.length };
        publishedJobs.forEach((job) => {
            const slug = job.career_department?.slug;
            if (slug) {
                counts[slug] = (counts[slug] || 0) + 1;
            }
        });
        return counts;
    }, [publishedJobs]);

    const formatDeadline = (deadline) => {
        if (!deadline) return null;
        const date = new Date(deadline);
        if (Number.isNaN(date.getTime())) return deadline;
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    };

    return (
        <FrontendLayout title="Career">
            {/* Top Breadcrumb Banner */}
            <section
                style={{
                    backgroundImage: "url('/assets/pageBanner.svg')",
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    height: '250px',
                    display: 'flex',
                    alignItems: 'center',
                    position: 'relative',
                    overflow: 'hidden',
                }}
            >
                <div className="container text-center position-relative" style={{ zIndex: 2 }}>
                    <h1
                        className="mb-2"
                        style={{ color: '#111827', fontSize: '28px', fontWeight: 700 }}
                    >
                        Build Your Career With Us
                    </h1>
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
                            <span style={{ color: '#ffffff', fontWeight: 700 }}>Career</span>
                        </div>
                    </nav>
                </div>
            </section>

            <section
                className="py-4"
                style={{ backgroundColor: '#f8f9fa', minHeight: '75vh' }}
            >
                <div className="container">
                    {/* Top Bar: Title + Search */}
                    <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
                        <div>
                            <h1 className="h3 fw-bold mb-1" style={{ color: '#111827' }}>
                                Current Openings
                            </h1>
                            <p className="small text-muted mb-0">
                                Showing {filteredJobs.length}{' '}
                                {filteredJobs.length === 1 ? 'role' : 'roles'}
                                {selectedDept !== 'all' ? ' in selected department' : ''}
                            </p>
                        </div>

                        <div className="position-relative" style={{ width: '100%', maxWidth: '280px' }}>
                            <Search
                                size={16}
                                className="position-absolute top-50 translate-middle-y text-muted"
                                style={{ left: '14px', pointerEvents: 'none' }}
                            />
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Search job title or type..."
                                className="form-control ps-5 bg-white"
                                style={{
                                    borderRadius: '10px',
                                    borderColor: '#e5e7eb',
                                    fontSize: '14px',
                                    height: '42px',
                                }}
                            />
                        </div>
                    </div>

                    <div className="row g-4">
                        {/* Job Cards List */}
                        <div className="col-lg-8 order-2 order-lg-1">
                            {filteredJobs.length === 0 ? (
                                <div
                                    className="card border-0 shadow-sm p-4 p-md-5 text-center"
                                    style={{ borderRadius: '14px' }}
                                >
                                    <h3 className="h5 fw-bold mb-2" style={{ color: '#111827' }}>
                                        No Jobs Available Right Now
                                    </h3>
                                    <p
                                        className="text-muted small mx-auto mb-4"
                                        style={{ maxWidth: '420px' }}
                                    >
                                        {searchQuery || selectedDept !== 'all'
                                            ? 'No open positions match your current filter. Try clearing your search or selecting another department.'
                                            : 'Currently no jobs are available, but if you are interested in building your career with WEBNS Technology Ltd., share your CV with us.'}
                                    </p>
                                    {searchQuery || selectedDept !== 'all' ? (
                                        <div>
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setSelectedDept('all');
                                                    setSearchQuery('');
                                                }}
                                                className="btn fw-semibold px-4"
                                                style={{
                                                    backgroundColor: 'var(--yellow, #f8c243)',
                                                    color: '#111827',
                                                    borderRadius: '8px',
                                                }}
                                            >
                                                Reset Filters
                                            </button>
                                        </div>
                                    ) : (
                                        <div>
                                            <a
                                                href="mailto:career@websntech.net"
                                                className="btn fw-semibold px-4 d-inline-flex align-items-center gap-2"
                                                style={{
                                                    backgroundColor: 'rgba(248, 194, 67, 0.18)',
                                                    color: '#111827',
                                                    borderRadius: '8px',
                                                }}
                                            >
                                                <Mail size={16} />
                                                career@websntech.net
                                            </a>
                                        </div>
                                    )}
                                </div>
                            ) : (
                                <div className="d-flex flex-column gap-3" id="jobs">
                                    {filteredJobs.map((job) => (
                                        <div
                                            key={job.id}
                                            className={`card border-0 job p-3 mb-2 ${
                                                job.career_department?.slug || ''
                                            }`}
                                            style={{ boxShadow: '0 2px 6px rgba(0, 0, 0, 0.05)' }}
                                        >
                                            <div className="d-flex flex-column flex-sm-row align-items-start gap-3">
                                                <div className="flex-shrink-0">
                                                    {job.image ? (
                                                        <img
                                                            src={`/${job.image}`}
                                                            alt={job.job_title}
                                                            className="rounded-2"
                                                            style={{
                                                                width: '100px',
                                                                height: '100px',
                                                                objectFit: 'cover',
                                                            }}
                                                        />
                                                    ) : (
                                                        <div
                                                            className="rounded-2 d-flex align-items-center justify-content-center"
                                                            style={{
                                                                width: '100px',
                                                                height: '100px',
                                                                backgroundColor: '#f1f5f9',
                                                            }}
                                                        >
                                                            <ImageIcon size={36} className="text-muted" />
                                                        </div>
                                                    )}
                                                </div>

                                                <div className="flex-grow-1 w-100">
                                                    <div className="mb-2">
                                                        <h4 className="black-text mb-0">
                                                            {job.job_title}
                                                        </h4>
                                                    </div>

                                                    <div className="d-lg-flex justify-content-between mb-2">
                                                        <p
                                                            className="text-start text-color mb-1 mb-lg-0"
                                                            style={{ fontSize: '14px' }}
                                                        >
                                                            Job Type: {job.job_type}
                                                        </p>
                                                        <p
                                                            className="text-lg-center text-md-start text-sm-start text-color mb-1 mb-lg-0"
                                                            style={{ fontSize: '14px' }}
                                                        >
                                                            Experience: {job.experience}
                                                        </p>
                                                        <p
                                                            className="text-lg-end text-md-start text-sm-start text-color mb-0"
                                                            style={{ fontSize: '14px' }}
                                                        >
                                                            Salary Range: {job.salary}
                                                        </p>
                                                    </div>

                                                    <div className="d-flex justify-content-between align-items-center">
                                                        <Link
                                                            href={`/career/detail/${job.slug_job_title}`}
                                                            className="btn px-3 text-white back-gradient-yellow py-1 fs-6"
                                                            style={{ borderRadius: '6px' }}
                                                        >
                                                            View Job Details
                                                        </Link>
                                                        {job.deadline && (
                                                            <p className="my-auto career-last-date fw-bold black-text">
                                                                Last Date: {formatDeadline(job.deadline)}
                                                            </p>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}

                            {/* Pagination */}
                            {career_jop_posts?.links?.length > 3 && (
                                <nav aria-label="Career pagination" className="mt-4">
                                    <ul className="pagination justify-content-center mb-0">
                                        {career_jop_posts.links.map((link, idx) => (
                                            <li
                                                key={idx}
                                                className={`page-item ${link.active ? 'active' : ''} ${
                                                    !link.url ? 'disabled' : ''
                                                }`}
                                            >
                                                {link.url ? (
                                                    <Link
                                                        className="page-link"
                                                        href={link.url}
                                                        style={
                                                            link.active
                                                                ? {
                                                                      backgroundColor:
                                                                          'var(--yellow, #f8c243)',
                                                                      borderColor:
                                                                          'var(--yellow, #f8c243)',
                                                                      color: '#111827',
                                                                      fontWeight: 600,
                                                                  }
                                                                : { color: '#515151' }
                                                        }
                                                        dangerouslySetInnerHTML={{
                                                            __html: link.label,
                                                        }}
                                                    />
                                                ) : (
                                                    <span
                                                        className="page-link"
                                                        dangerouslySetInnerHTML={{
                                                            __html: link.label,
                                                        }}
                                                    />
                                                )}
                                            </li>
                                        ))}
                                    </ul>
                                </nav>
                            )}
                        </div>

                        {/* Department Sidebar */}
                        <aside className="col-lg-4 order-1 order-lg-2">
                            <div
                                className="card border-0 shadow-sm p-4"
                                style={{ borderRadius: '14px' }}
                            >
                                <h3
                                    className="h6 fw-bold text-uppercase pb-3 mb-3 border-bottom"
                                    style={{ color: '#111827', letterSpacing: '0.5px' }}
                                >
                                    Departments
                                </h3>

                                <div className="d-flex flex-column gap-1">
                                    <button
                                        type="button"
                                        onClick={() => setSelectedDept('all')}
                                        className="btn d-flex align-items-center justify-content-between text-start px-3 py-2 border-0"
                                        style={{
                                            backgroundColor:
                                                selectedDept === 'all'
                                                    ? 'rgba(248, 194, 67, 0.18)'
                                                    : 'transparent',
                                            color: selectedDept === 'all' ? '#111827' : '#515151',
                                            fontWeight: selectedDept === 'all' ? 600 : 400,
                                            borderRadius: '8px',
                                            fontSize: '14px',
                                        }}
                                    >
                                        <span>All Departments</span>
                                        <span
                                            className="badge rounded-pill"
                                            style={{
                                                backgroundColor:
                                                    selectedDept === 'all'
                                                        ? 'var(--yellow, #f8c243)'
                                                        : '#e9ecef',
                                                color: selectedDept === 'all' ? '#111827' : '#495057',
                                            }}
                                        >
                                            {deptCounts.all || 0}
                                        </span>
                                    </button>

                                    {career_departments.map((dept) => {
                                        const isActive = selectedDept === dept.slug;
                                        const count = deptCounts[dept.slug] || 0;
                                        return (
                                            <button
                                                type="button"
                                                key={dept.id}
                                                onClick={() => setSelectedDept(dept.slug)}
                                                className="btn d-flex align-items-center justify-content-between text-start px-3 py-2 border-0"
                                                style={{
                                                    backgroundColor: isActive
                                                        ? 'rgba(248, 194, 67, 0.18)'
                                                        : 'transparent',
                                                    color: isActive ? '#111827' : '#515151',
                                                    fontWeight: isActive ? 600 : 400,
                                                    borderRadius: '8px',
                                                    fontSize: '14px',
                                                }}
                                            >
                                                <span className="text-truncate pe-2">{dept.name}</span>
                                                <span
                                                    className="badge rounded-pill"
                                                    style={{
                                                        backgroundColor: isActive
                                                            ? 'var(--yellow, #f8c243)'
                                                            : '#e9ecef',
                                                        color: isActive ? '#111827' : '#495057',
                                                    }}
                                                >
                                                    {count}
                                                </span>
                                            </button>
                                        );
                                    })}
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
