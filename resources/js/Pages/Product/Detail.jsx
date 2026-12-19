import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaArrowLeft, FaCalendarCheck } from 'react-icons/fa';

export default function ProductDetail({ software }) {
    return (
        <FrontendLayout title={software?.name || 'Software Detail'}>
            <section className="py-5 bg-light">
                <div className="container">
                    <Link
                        href="/softwares"
                        className="btn btn-outline-dark mb-4 tw-inline-flex tw-items-center tw-gap-2"
                    >
                        <FaArrowLeft /> Back to Softwares
                    </Link>

                    {software ? (
                        <div className="card border-0 shadow-sm p-4 p-md-5">
                            <div className="d-flex align-items-center mb-4">
                                {software.logo && (
                                    <img
                                        src={`/${software.logo}`}
                                        alt={software.logo_alt || software.name}
                                        style={{ height: '56px', width: 'auto' }}
                                        className="me-3"
                                    />
                                )}
                                <h1 className="fw-bold black-text mb-0">{software.name}</h1>
                            </div>
                            <p className="lead text-color mb-4">
                                {software.featured_description || software.short_description}
                            </p>
                            {software.description && (
                                <div
                                    className="text-color mb-4"
                                    dangerouslySetInnerHTML={{ __html: software.description }}
                                />
                            )}
                            <div>
                                <Link
                                    href="/demo-request"
                                    className="btn get-demo-btn fw-bold px-4 py-2 tw-inline-flex tw-items-center tw-gap-2"
                                >
                                    <FaCalendarCheck /> Request Demo
                                </Link>
                            </div>
                        </div>
                    ) : (
                        <div className="alert alert-warning">Software not found.</div>
                    )}
                </div>
            </section>
        </FrontendLayout>
    );
}
