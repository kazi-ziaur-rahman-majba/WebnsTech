import React from 'react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaDatabase, FaCheckSquare } from 'react-icons/fa';

export default function ToolsIndex() {
    return (
        <FrontendLayout title="Tools & Platform">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="text-center mb-5">
                        <h1 className="fw-bold black-text">Tools &amp; Platform</h1>
                        <p className="text-color lead">
                            Modern technologies and enterprise database platforms powering our solutions.
                        </p>
                    </div>
                    <div className="row g-4">
                        <div className="col-md-6">
                            <div className="card border-0 shadow-sm p-4 h-100">
                                <h4 className="fw-bold black-text mb-3 tw-flex tw-items-center tw-gap-2">
                                    <FaDatabase className="text-warning" /> Database Language
                                </h4>
                                <ul className="list-unstyled mb-0">
                                    <li className="mb-2 tw-flex tw-items-center tw-gap-2">
                                        <FaCheckSquare className="text-warning" /> Oracle Database 10g
                                    </li>
                                    <li className="tw-flex tw-items-center tw-gap-2">
                                        <FaCheckSquare className="text-warning" /> Oracle Database 12c
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
