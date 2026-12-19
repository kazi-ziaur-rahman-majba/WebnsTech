import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaLifeRing, FaHeadset } from 'react-icons/fa';

export default function SupportIndex() {
    return (
        <FrontendLayout title="Client Area & Support">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="text-center mb-5">
                        <FaLifeRing className="fs-1 text-warning mb-3" />
                        <h1 className="fw-bold black-text">Client Support &amp; Ticket</h1>
                        <p className="text-color">
                            Need assistance with your WEBNS software? Our support team is here to help.
                        </p>
                        <Link
                            href="/contact"
                            className="btn get-demo-btn fw-bold px-4 py-2 mt-2 tw-inline-flex tw-items-center tw-gap-2"
                        >
                            <FaHeadset /> Contact Support
                        </Link>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
