import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaNewspaper } from 'react-icons/fa';

export default function PressReleaseIndex() {
    return (
        <FrontendLayout title="Press Releases">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="text-center mb-5">
                        <FaNewspaper className="fs-1 text-warning mb-3" />
                        <h1 className="fw-bold black-text">Press Releases</h1>
                        <p className="text-color">Latest news and announcements from WEBNS Technology Ltd.</p>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
