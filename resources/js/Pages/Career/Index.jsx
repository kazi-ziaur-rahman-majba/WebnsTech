import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { Search, ArrowRight, Mail } from 'lucide-react';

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
            <section
                className="py-5"
                style={{ backgroundColor: '#f8f9fa', minHeight: '75vh', paddingTop: '100px' }}
            >
                <div className="container py-3">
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
                                            className={`card border-0 shadow-sm p-4 ${
                                                job.career_department?.slug || ''
                                            }`}
                                            style={{ borderRadius: '14px' }}
                                        >
                                            <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                                <div className="flex-grow-1">
                                                    {job.career_department?.name && (
                                                        <span
                                                            className="d-inline-block small fw-semibold text-uppercase mb-1"
                                                            style={{
                                                                color: 'var(--warning, #d9a60e)',
                                                                fontSize: '12px',
                                                                letterSpacing: '0.4px',
                                                            }}
                                                        >
                                                            {job.career_department.name}
                                                        </span>
                                                    )}

                                                    <h3
                                                        className="h5 fw-bold mb-2"
                                                        style={{ color: '#111827' }}
                                                    >
                                                        {job.job_title}
                                                    </h3>

                                                    <div className="d-flex flex-wrap align-items-center gap-3 text-muted small">
                                                        {job.job_type && <span>{job.job_type}</span>}
                                                        {job.experience && (
                                                            <span>Exp: {job.experience}</span>
                                                        )}
                                                        {job.salary && <span>{job.salary}</span>}
                                                        {job.deadline && (
                                                            <span>
                                                                Deadline:{' '}
                                                                {formatDeadline(job.deadline)}
                                                            </span>
                                                        )}
                                                    </div>
                                                </div>

                                                <div className="flex-shrink-0">
                                                    <Link
                                                        href={`/career/detail/${job.slug_job_title}`}
                                                        className="btn fw-semibold d-inline-flex align-items-center gap-2 px-3 py-2"
                                                        style={{
                                                            backgroundColor:
                                                                'var(--yellow, #f8c243)',
                                                            color: '#111827',
                                                            borderRadius: '8px',
                                                            fontSize: '14px',
                                                        }}
                                                    >
                                                        <span>View Details</span>
                                                        <ArrowRight size={15} />
                                                    </Link>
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
