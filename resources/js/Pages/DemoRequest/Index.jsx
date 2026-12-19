import React from 'react';
import { useForm, usePage } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaCalendarCheck } from 'react-icons/fa';

export default function DemoRequestIndex() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        company: '',
        software: '',
        message: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/demo-request-message', {
            onSuccess: () => reset(),
        });
    };

    return (
        <FrontendLayout title="Request a Demo">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="row justify-content-center">
                        <div className="col-lg-8">
                            <div className="card border-0 shadow-sm p-4 p-md-5">
                                <div className="text-center mb-4">
                                    <h1 className="fw-bold black-text">Request a Demo</h1>
                                    <p className="text-color">
                                        Schedule a live demonstration of our software tailored to your business.
                                    </p>
                                </div>

                                {flash?.success && (
                                    <div className="alert alert-success">{flash.success}</div>
                                )}

                                <form onSubmit={handleSubmit}>
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Full Name</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={data.name}
                                                onChange={(e) => setData('name', e.target.value)}
                                                required
                                            />
                                            {errors.name && (
                                                <div className="text-danger small mt-1">{errors.name}</div>
                                            )}
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Email</label>
                                            <input
                                                type="email"
                                                className="form-control"
                                                value={data.email}
                                                onChange={(e) => setData('email', e.target.value)}
                                                required
                                            />
                                            {errors.email && (
                                                <div className="text-danger small mt-1">{errors.email}</div>
                                            )}
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Phone</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={data.phone}
                                                onChange={(e) => setData('phone', e.target.value)}
                                                required
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Company Name</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={data.company}
                                                onChange={(e) => setData('company', e.target.value)}
                                            />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label fw-semibold">Message / Requirements</label>
                                            <textarea
                                                rows="4"
                                                className="form-control"
                                                value={data.message}
                                                onChange={(e) => setData('message', e.target.value)}
                                            />
                                        </div>
                                        <div className="col-12 text-center mt-4">
                                            <button
                                                type="submit"
                                                disabled={processing}
                                                className="btn get-demo-btn fw-bold px-5 py-2 tw-inline-flex tw-items-center tw-gap-2"
                                            >
                                                <FaCalendarCheck /> {processing ? 'Submitting...' : 'Submit Demo Request'}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
