import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaUsers, FaAward, FaCheckCircle } from 'react-icons/fa';

export default function AboutIndex({ about_details = [], team_members = [] }) {
    return (
        <FrontendLayout title="About Us">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="text-center mb-5">
                        <h1 className="fw-bold black-text">About WEBNS Technology Ltd.</h1>
                        <p className="text-color lead">
                            Delivering innovative software solutions that empower businesses worldwide.
                        </p>
                    </div>

                    {about_details.length > 0 ? (
                        <div className="row g-4">
                            {about_details.map((detail) => (
                                <div key={detail.id} className="col-md-6">
                                    <div className="card border-0 shadow-sm p-4 h-100">
                                        <h4 className="fw-bold black-text mb-3">
                                            {detail.title || 'Our Mission'}
                                        </h4>
                                        <div
                                            className="text-color mb-0"
                                            dangerouslySetInnerHTML={{
                                                __html: detail.description || detail.content || '',
                                            }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <div className="row g-4">
                            <div className="col-md-4">
                                <div className="card border-0 shadow-sm p-4 h-100 text-center">
                                    <FaUsers className="fs-1 text-warning mx-auto mb-3" />
                                    <h5 className="fw-bold black-text">Expert Team</h5>
                                    <p className="text-color small mb-0">
                                        Dedicated engineers, designers, and consultants committed to your success.
                                    </p>
                                </div>
                            </div>
                            <div className="col-md-4">
                                <div className="card border-0 shadow-sm p-4 h-100 text-center">
                                    <FaAward className="fs-1 text-warning mx-auto mb-3" />
                                    <h5 className="fw-bold black-text">Proven Track Record</h5>
                                    <p className="text-color small mb-0">
                                        Trusted by enterprises across multiple industries for mission-critical systems.
                                    </p>
                                </div>
                            </div>
                            <div className="col-md-4">
                                <div className="card border-0 shadow-sm p-4 h-100 text-center">
                                    <FaCheckCircle className="fs-1 text-warning mx-auto mb-3" />
                                    <h5 className="fw-bold black-text">Quality First</h5>
                                    <p className="text-color small mb-0">
                                        Every product is built with clean architecture, security, and scalability in mind.
                                    </p>
                                </div>
                            </div>
                        </div>
                    )}
                    {/* Dynamic Team Section */}
                    <div className="mt-5 pt-4">
                        <div className="text-center mb-4">
                            <h2 className="fw-bold black-text">Our Team</h2>
                            <p className="text-color">
                                Meet the leadership and professionals driving WEBNS Technology Ltd.
                            </p>
                        </div>

                        {team_members.length === 0 ? (
                            <div className="text-center text-color">
                                No team members available yet.
                            </div>
                        ) : (
                            [
                                'Board of Directors',
                                'Management',
                                'Business Development',
                                'Digital Marketing',
                                'Software Development',
                            ].map((dept) => {
                                const members = team_members.filter(
                                    (m) => m.department === dept
                                );
                                if (members.length === 0) return null;
                                return (
                                    <div key={dept} className="mb-5">
                                        <h3 className="fw-bold black-text text-center mb-4">
                                            {dept}
                                        </h3>
                                        <div className="team-area py-120">
                                            <div className="row justify-content-center g-4">
                                                {members.map((member) => (
                                                    <div
                                                        key={member.id}
                                                        className="col-md-6 col-lg-3 mx-3"
                                                    >
                                                    <div className="team-item">
                                                        {member.image ? (
                                                            <img
                                                                className="custom-left-shadow img-fluid w-100"
                                                                style={{
                                                                    height: '320px',
                                                                    objectFit: 'cover',
                                                                    objectPosition: 'top center',
                                                                }}
                                                                src={`/${member.image}`}
                                                                alt={member.name}
                                                                onError={(e) => {
                                                                    e.currentTarget.src =
                                                                        '/company/images/section/team/chairman.jpg';
                                                                }}
                                                            />
                                                        ) : (
                                                            <div
                                                                className="py-5 bg-white text-center d-flex align-items-center justify-content-center"
                                                                style={{ height: '320px' }}
                                                            >
                                                                <FaUsers className="fs-1 text-warning" />
                                                            </div>
                                                        )}
                                                        <div className="team-content back-gradient-yellow">
                                                            <div className="team-bio">
                                                                <h5>{member.name}</h5>
                                                                <p className="mb-0 fw-700" style={{ fontSize: '14px' }}>
                                                                    {member.designation}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                ))}
                                            </div>
                                        </div>
                                    </div>
                                );
                            })
                        )}
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
