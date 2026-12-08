import React from 'react';
import FrontendLayout from '../../Layouts/FrontendLayout';

export default function Terms() {
    return (
        <FrontendLayout title="Terms of Use">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="card border-0 shadow-sm p-4 p-md-5">
                        <h1 className="fw-bold black-text mb-4">Terms of Use</h1>
                        <p className="text-color">
                            By accessing and using WEBNS Technology Ltd. services and website, you agree
                            to comply with and be bound by these Terms of Use.
                        </p>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
