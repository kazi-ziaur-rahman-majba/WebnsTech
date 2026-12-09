import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import {
    FaArrowLeft,
    FaBriefcase,
    FaCalendarAlt,
    FaClock,
    FaMapMarkerAlt,
    FaMoneyBillWave,
    FaUsers,
} from 'react-icons/fa';

export default function Detail({ career_job_post }) {
    const job = career_job_post;

    const getYouTubeEmbedUrl = (url) => {
        if (!url) return null;
        const regExp = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
        const match = url.match(regExp);
        return match ? `https://www.youtube.com/embed/${match[1]}` : null;
    };

    const embedUrl = getYouTubeEmbedUrl(job?.video_url);

    return (
        <FrontendLayout title={job?.job_title || 'Job Details'}>
            <section className="py-5" style={{ paddingTop: '110px', minHeight: '70vh', backgroundColor: '#f8f9fa' }}>
                <div className="container">
                    <div className="mb-4">
                        <Link
                            href="/career"
                            className="d-inline-flex align-items-center gap-2 text-decoration-none fw-500"
                            style={{ color: '#353842' }}
                        >
                            <FaArrowLeft />
                            <span>Back to Careers</span>
                        </Link>
                    </div>

                    <div className="row g-4">
                        {/* Left Column: Job Summary */}
                        <div className="col-lg-4">
                            <div className="card border-0 shadow-sm p-4 rounded-3">
                                {job.career_department?.name && (
                                    <span
                                        className="badge mb-2 align-self-start"
                                        style={{ backgroundColor: 'var(--yellow, #f5b82e)', color: '#111' }}
                                    >
                                        {job.career_department.name}
                                    </span>
                                )}
                                <h2 className="h4 fw-bold mb-3" style={{ color: '#222' }}>
                                    {job.job_title}
                                </h2>

                                <ul className="list-unstyled d-flex flex-column gap-3 mb-4 text-muted">
                                    {job.job_type && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaBriefcase className="text-warning" />
                                            <span>
                                                <strong>Job Type:</strong> {job.job_type}
                                            </span>
                                        </li>
                                    )}
                                    {job.experience && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaClock className="text-warning" />
                                            <span>
                                                <strong>Experience:</strong> {job.experience}
                                            </span>
                                        </li>
                                    )}
                                    {job.salary && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaMoneyBillWave className="text-warning" />
                                            <span>
                                                <strong>Salary:</strong> {job.salary}
                                            </span>
                                        </li>
                                    )}
                                    {job.location && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaMapMarkerAlt className="text-warning" />
                                            <span>
                                                <strong>Location:</strong> {job.location}
                                            </span>
                                        </li>
                                    )}
                                    {job.vacancy && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaUsers className="text-warning" />
                                            <span>
                                                <strong>Vacancy:</strong> {job.vacancy}
                                            </span>
                                        </li>
                                    )}
                                    {job.deadline && (
                                        <li className="d-flex align-items-center gap-2">
                                            <FaCalendarAlt className="text-warning" />
                                            <span>
                                                <strong>Deadline:</strong>{' '}
                                                {new Date(job.deadline).toLocaleDateString()}
                                            </span>
                                        </li>
                                    )}
                                </ul>

                                <a
                                    href={`/career/job/application/${job.slug_job_title}`}
                                    className="btn get-demo-btn fw-bold w-100 py-2"
                                >
                                    Apply Now
                                </a>
                            </div>
                        </div>

                        {/* Right Column: Job Description */}
                        <div className="col-lg-8">
                            <div className="card border-0 shadow-sm p-4 p-md-5 rounded-3 bg-white">
                                <h3 className="h5 fw-bold mb-3 pb-2 border-bottom">
                                    Job Description
                                </h3>
                                <div
                                    className="job-description-content"
                                    style={{ lineHeight: '1.7', color: '#353842' }}
                                    dangerouslySetInnerHTML={{ __html: job.job_description || '' }}
                                />

                                {job?.image && (
                                    <div className="mt-4">
                                        <img
                                            src={`/${job.image}`}
                                            alt={job.job_title}
                                            className="img-fluid rounded-3 w-100"
                                            style={{ maxHeight: '420px', objectFit: 'cover' }}
                                        />
                                    </div>
                                )}

                                {job?.video_url && (
                                    <div className="mt-4">
                                        {embedUrl ? (
                                            <div className="ratio ratio-16x9 rounded-3 overflow-hidden">
                                                <iframe
                                                    src={embedUrl}
                                                    title={job.job_title}
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowFullScreen
                                                />
                                            </div>
                                        ) : (
                                            <video
                                                src={job.video_url}
                                                controls
                                                className="w-100 rounded-3"
                                                style={{ maxHeight: '420px' }}
                                            />
                                        )}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
