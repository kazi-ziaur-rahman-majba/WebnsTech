import React from 'react';
import FrontendLayout from '../../Layouts/FrontendLayout';

export default function Cookies() {
    return (
        <FrontendLayout title="Cookies Policy">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="card border-0 shadow-sm p-4 p-md-5">
                        <h1 className="fw-bold black-text mb-4">Cookies Policy</h1>
                        <p className="text-color">
                            We use cookies to enhance your browsing experience, analyze site traffic,
                            and personalize content.
                        </p>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
