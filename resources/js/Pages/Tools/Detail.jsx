import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaArrowLeft } from 'react-icons/fa';

export default function ToolsDetail() {
    return (
        <FrontendLayout title="Tools & Platform Detail">
            <section className="py-5 bg-light">
                <div className="container">
                    <Link
                        href="/tools-and-platform"
                        className="btn btn-outline-dark mb-4 tw-inline-flex tw-items-center tw-gap-2"
                    >
                        <FaArrowLeft /> Back to Tools &amp; Platform
                    </Link>
                    <div className="card border-0 shadow-sm p-4">
                        <h1 className="fw-bold black-text">Tools &amp; Platform Detail</h1>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
