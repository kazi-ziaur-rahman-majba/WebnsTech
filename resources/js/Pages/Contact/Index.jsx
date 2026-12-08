import React from 'react';
import { useForm, usePage } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaPhone, FaMapMarkerAlt, FaEnvelope, FaPaperPlane } from 'react-icons/fa';

export default function ContactIndex() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        subject: '',
        message: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/contact-message', {
            onSuccess: () => reset(),
        });
    };

    return (
        <FrontendLayout title="Contact Us">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="text-center mb-5">
                        <h1 className="fw-bold black-text">Contact Us</h1>
                        <p className="text-color">
                            Have a question or need a custom solution? Reach out to our team.
                        </p>
                    </div>

                    <div className="row g-4">
                        <div className="col-lg-5">
                            <div className="card border-0 shadow-sm p-4 h-100">
                                <h4 className="fw-bold black-text mb-4">Get in Touch</h4>
                                <div className="d-flex align-items-start mb-3">
                                    <FaPhone className="text-warning mt-1 me-3 fs-5" />
                                    <div>
                                        <div className="fw-bold black-text">Phone</div>
                                        <div className="text-color">+88 01988-000800-01</div>
                                    </div>
                                </div>
                                <div className="d-flex align-items-start mb-3">
                                    <FaMapMarkerAlt className="text-warning mt-1 me-3 fs-5" />
                                    <div>
                                        <div className="fw-bold black-text">Address</div>
                                        <div className="text-color">
                                            69/1, Chandrashila Suvastu Tower, Suite #7-B,
                                            Panthapath, Dhaka-1205.
                                        </div>
                                    </div>
                                </div>
                                <div className="d-flex align-items-start">
                                    <FaEnvelope className="text-warning mt-1 me-3 fs-5" />
                                    <div>
                                        <div className="fw-bold black-text">Email</div>
                                        <div className="text-color">info@webnstech.com</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="col-lg-7">
                            <div className="card border-0 shadow-sm p-4">
                                <h4 className="fw-bold black-text mb-4">Send a Message</h4>
                                {flash?.success && (
                                    <div className="alert alert-success">{flash.success}</div>
                                )}
                                <form onSubmit={handleSubmit}>
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Name</label>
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
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label fw-semibold">Subject</label>
                                            <input
                                                type="text"
                                                className="form-control"
                                                value={data.subject}
                                                onChange={(e) => setData('subject', e.target.value)}
                                            />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label fw-semibold">Message</label>
                                            <textarea
                                                rows="4"
                                                className="form-control"
                                                value={data.message}
                                                onChange={(e) => setData('message', e.target.value)}
                                                required
                                            />
                                            {errors.message && (
                                                <div className="text-danger small mt-1">{errors.message}</div>
                                            )}
                                        </div>
                                        <div className="col-12">
                                            <button
                                                type="submit"
                                                disabled={processing}
                                                className="btn get-demo-btn fw-bold px-4 py-2 tw-inline-flex tw-items-center tw-gap-2"
                                            >
                                                <FaPaperPlane /> {processing ? 'Sending...' : 'Send Message'}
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
