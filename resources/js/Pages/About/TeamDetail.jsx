import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaArrowLeft } from 'react-icons/fa';

export default function TeamDetail() {
    return (
        <FrontendLayout title="Team Member">
            <section className="py-5 bg-light">
                <div className="container">
                    <Link
                        href="/about-webns-technology-ltd"
                        className="btn btn-outline-dark mb-4 tw-inline-flex tw-items-center tw-gap-2"
                    >
                        <FaArrowLeft /> Back to About
                    </Link>
                    <div className="card border-0 shadow-sm p-4">
                        <h1 className="fw-bold black-text">Team Member Profile</h1>
                        <p className="text-color mb-0">
                            Meet the leadership and engineering talent behind WEBNS Technology Ltd.
                        </p>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
