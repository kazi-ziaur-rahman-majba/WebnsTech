import React from 'react';
import FrontendLayout from '../../Layouts/FrontendLayout';

export default function Privacy() {
    return (
        <FrontendLayout title="Privacy Policy">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="card border-0 shadow-sm p-4 p-md-5">
                        <h1 className="fw-bold black-text mb-4">Privacy Policy</h1>
                        <p className="text-color">
                            WEBNS Technology Ltd. respects your privacy and is committed to protecting
                            your personal information in accordance with applicable data protection laws.
                        </p>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
