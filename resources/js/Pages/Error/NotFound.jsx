import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaExclamationTriangle, FaHome } from 'react-icons/fa';

export default function NotFound() {
    return (
        <FrontendLayout title="404 - Page Not Found">
            <section className="py-5 bg-light text-center">
                <div className="container py-5">
                    <FaExclamationTriangle className="fs-1 text-warning mb-3" />
                    <h1 className="display-4 fw-bold black-text">404</h1>
                    <p className="lead text-color mb-4">
                        The page you are looking for could not be found.
                    </p>
                    <Link
                        href="/"
                        className="btn get-demo-btn fw-bold px-4 py-2 tw-inline-flex tw-items-center tw-gap-2"
                    >
                        <FaHome /> Back to Home
                    </Link>
                </div>
            </section>
        </FrontendLayout>
    );
}
