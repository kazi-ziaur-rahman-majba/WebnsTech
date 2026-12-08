import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';

export default function CareerIndex({
    career_departments = [],
    career_jop_posts = { data: [], links: [] },
}) {
    const [selectedDept, setSelectedDept] = useState('all');

    const jobs = (career_jop_posts?.data || []).filter((job) => {
        if (job.status !== 'Publish') return false;
        if (job.deadline && new Date(job.deadline) < new Date()) return false;
        if (selectedDept !== 'all' && job.career_department?.slug !== selectedDept) {
            return false;
        }
        return true;
    });

    return (
        <FrontendLayout title="Career">
            <section className="py-5">
                {/* Heading */}
                <div className="container-fluid pb-3 mb-2">
                    <div className="row">
                        <div className="col-md-12 p-0 text-center">
                            <div
                                className="top-text"
                                style={{ height: '100px', position: 'relative', overflow: 'hidden' }}
                            >
                                <p className="fw-900 text-uppercase heading-down-style">Career</p>
                                <p className="fw-900 top-contact text-capitalize heading-top-style">
                                    Build your career with us
                                </p>
                                <nav aria-label="breadcrumb">
                                    <ol className="breadcrumb justify-content-center p-0 m-0">
                                        <li className="breadcrumb-item">
                                            <Link
                                                href="/"
                                                style={{
                                                    color: 'var(--ash)',
                                                    fontSize: '14px',
                                                    position: 'relative',
                                                    zIndex: 3,
                                                }}
                                            >
                                                Home
                                            </Link>
                                        </li>
                                        <li className="breadcrumb-item active">
                                            <span
                                                style={{
                                                    fontSize: '14px',
                                                    position: 'relative',
                                                    zIndex: 3,
                                                }}
                                            >
                                                Career
                                            </span>
                                        </li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Jobs & Department Filter */}
                <div className="container">
                    <div className="row career-order">
                        <div className="col-md-8 order-md-1">
                            {jobs.length === 0 ? (
                                <div className="card shadow p-4">
                                    <p className="text-center fs-2 black-text">
                                        No Jobs are Available Right Now
                                    </p>
                                    <p className="text-center text-color">
                                        Currently no jobs are available but, If you are still
                                        interested to build your career with WEBNS Technology Ltd.,
                                        share your CV with us.
                                    </p>
                                    <p className="text-center text-color mb-0">
                                        Email: career@websntech.net
                                    </p>
                                </div>
                            ) : (
                                <div className="jobs" id="jobs">
                                    {jobs.map((job) => (
                                        <div
                                            key={job.id}
                                            className={`card job p-4 mb-3 ${job.career_department?.slug || ''} custom-left-shadow-light`}
                                        >
                                            <div>
                                                <p
                                                    className="fw-500 text-color mb-1"
                                                    style={{ fontSize: '16px' }}
                                                >
                                                    {job.career_department?.name}
                                                </p>
                                                <h4 className="black-text mb-3">{job.job_title}</h4>
                                            </div>
                                            <div className="d-lg-flex justify-content-between">
                                                <p
                                                    className="text-start text-color"
                                                    style={{ fontSize: '14px' }}
                                                >
                                                    Job Type: {job.job_type}
                                                </p>
                                                <p
                                                    className="text-lg-center text-md-start text-sm-start text-color"
                                                    style={{ fontSize: '14px' }}
                                                >
                                                    Experience: {job.experience}
                                                </p>
                                                <p
                                                    className="text-lg-end text-md-start text-sm-start text-color"
                                                    style={{ fontSize: '14px' }}
                                                >
                                                    Salary Range: {job.salary}
                                                </p>
                                            </div>
                                            <div className="mt-2">
                                                <a
                                                    href={`/career/detail/${job.slug_job_title}`}
                                                    className="btn get-demo-btn btn-sm fw-bold"
                                                >
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}

                            {/* Pagination */}
                            {career_jop_posts?.links?.length > 3 && (
                                <nav className="mt-4">
                                    <ul className="pagination">
                                        {career_jop_posts.links.map((link, idx) => (
                                            <li
                                                key={idx}
                                                className={`page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}`}
                                            >
                                                {link.url ? (
                                                    <Link
                                                        className="page-link"
                                                        href={link.url}
                                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                                    />
                                                ) : (
                                                    <span
                                                        className="page-link"
                                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                                    />
                                                )}
                                            </li>
                                        ))}
                                    </ul>
                                </nav>
                            )}
                        </div>

                        {/* Department Sidebar */}
                        <div className="col-md-4 order-md-2 mb-4">
                            <h4 className="fw-bold" style={{ color: 'var(--yellow)' }}>
                                Department
                            </h4>
                            <ul className="list-group list-group-flush">
                                <li
                                    className={`list-group-item tw-cursor-pointer ${selectedDept === 'all' ? 'fw-bold' : ''}`}
                                    style={{
                                        color: selectedDept === 'all' ? 'var(--yellow)' : 'inherit',
                                    }}
                                    onClick={() => setSelectedDept('all')}
                                >
                                    All Departments
                                </li>
                                {career_departments.map((dept) => (
                                    <li
                                        key={dept.id}
                                        className={`list-group-item tw-cursor-pointer ${selectedDept === dept.slug ? 'fw-bold' : ''}`}
                                        style={{
                                            color:
                                                selectedDept === dept.slug
                                                    ? 'var(--yellow)'
                                                    : 'inherit',
                                        }}
                                        onClick={() => setSelectedDept(dept.slug)}
                                    >
                                        {dept.name}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
