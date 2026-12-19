import React from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import { FaArrowLeft } from 'react-icons/fa';

export default function Application({ career_job_post }) {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors, reset } = useForm({
        career_job_post_id: career_job_post?.id || '',
        name: '',
        email: '',
        number: '',
        expected_salary: '',
        portfolio_link: '',
        cv: null,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/career/job/application', {
            forceFormData: true,
            onSuccess: () => reset('name', 'email', 'number', 'expected_salary', 'portfolio_link', 'cv'),
        });
    };

    return (
        <FrontendLayout title={`Apply - ${career_job_post?.job_title || 'Career'}`}>
            <section className="py-5" style={{ paddingTop: '110px', minHeight: '75vh', backgroundColor: '#f8f9fa' }}>
                <div className="container">
                    <div className="text-center mb-4">
                        <h1 className="fw-bold" style={{ color: 'var(--yellow, #f5b82e)' }}>
                            Build Your Career With Us
                        </h1>
                        <nav aria-label="breadcrumb" className="d-flex justify-content-center mt-2">
                            <ol className="breadcrumb mb-0">
                                <li className="breadcrumb-item">
                                    <Link href="/" className="text-decoration-none text-muted">
                                        Home
                                    </Link>
                                </li>
                                <li className="breadcrumb-item">
                                    <Link href="/career" className="text-decoration-none text-muted">
                                        Career
                                    </Link>
                                </li>
                                <li className="breadcrumb-item active" aria-current="page">
                                    {career_job_post?.job_title || 'Application'}
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div className="row justify-content-center">
                        <div className="col-lg-7">
                            <div className="mb-3">
                                <Link
                                    href={career_job_post?.slug_job_title ? `/career/detail/${career_job_post.slug_job_title}` : '/career'}
                                    className="d-inline-flex align-items-center gap-2 text-decoration-none fw-500"
                                    style={{ color: '#353842' }}
                                >
                                    <FaArrowLeft />
                                    <span>Back to Job Details</span>
                                </Link>
                            </div>

                            {flash?.message && (
                                <div className="alert alert-success" role="alert">
                                    {flash.message}
                                </div>
                            )}

                            <div
                                className="card p-4 p-md-5 rounded-3 bg-white shadow-sm"
                                style={{ border: '1px solid var(--yellow, #f5b82e)' }}
                            >
                                <form onSubmit={handleSubmit} className="d-flex flex-column gap-3">
                                    <div>
                                        <label className="form-label fw-500">Full Name *</label>
                                        <input
                                            type="text"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            placeholder="Enter full name"
                                            value={data.name}
                                            onChange={(e) => setData('name', e.target.value)}
                                            required
                                        />
                                        {errors.name && <div className="text-danger small mt-1">{errors.name}</div>}
                                    </div>

                                    <div>
                                        <label className="form-label fw-500">Email *</label>
                                        <input
                                            type="email"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            placeholder="Enter your email"
                                            value={data.email}
                                            onChange={(e) => setData('email', e.target.value)}
                                            required
                                        />
                                        {errors.email && <div className="text-danger small mt-1">{errors.email}</div>}
                                    </div>

                                    <div>
                                        <label className="form-label fw-500">Phone Number *</label>
                                        <input
                                            type="text"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            placeholder="Enter phone number"
                                            value={data.number}
                                            onChange={(e) => setData('number', e.target.value)}
                                            required
                                        />
                                        {errors.number && <div className="text-danger small mt-1">{errors.number}</div>}
                                    </div>

                                    <div>
                                        <label className="form-label fw-500">Expected Salary *</label>
                                        <input
                                            type="text"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            placeholder="Enter expected salary"
                                            value={data.expected_salary}
                                            onChange={(e) => setData('expected_salary', e.target.value)}
                                            required
                                        />
                                        {errors.expected_salary && (
                                            <div className="text-danger small mt-1">{errors.expected_salary}</div>
                                        )}
                                    </div>

                                    <div>
                                        <label className="form-label fw-500">Portfolio / GitHub Link</label>
                                        <input
                                            type="url"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            placeholder="https://..."
                                            value={data.portfolio_link}
                                            onChange={(e) => setData('portfolio_link', e.target.value)}
                                        />
                                        {errors.portfolio_link && (
                                            <div className="text-danger small mt-1">{errors.portfolio_link}</div>
                                        )}
                                    </div>

                                    <div>
                                        <label className="form-label fw-500">Upload CV / Resume (PDF) *</label>
                                        <input
                                            type="file"
                                            className="form-control"
                                            style={{ borderColor: 'var(--yellow, #f5b82e)' }}
                                            accept=".pdf,.doc,.docx"
                                            onChange={(e) => setData('cv', e.target.files[0])}
                                            required
                                        />
                                        {errors.cv && <div className="text-danger small mt-1">{errors.cv}</div>}
                                    </div>

                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="btn get-demo-btn fw-bold py-2 mt-2"
                                    >
                                        {processing ? 'Submitting...' : 'Submit Application'}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
