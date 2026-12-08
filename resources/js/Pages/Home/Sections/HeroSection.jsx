import React from 'react';
import { Link } from '@inertiajs/react';

export default function HeroSection() {
    return (
        <div
            className="bg-transparent hero-section-full border-0"
            style={{ overflow: 'hidden' }}
        >
            <div className="hero-section-full-video" style={{ overflow: 'hidden' }}>
                <video
                    className="img-fluid"
                    style={{ overflow: 'hidden' }}
                    poster="/company/video/home-page/webns_technology_ltd_product_featuress_video2.mp4"
                    preload="auto"
                    loop
                    autoPlay
                    muted
                    playsInline
                >
                    <source
                        style={{ overflow: 'hidden' }}
                        src="/company/video/home-page/webns_technology_ltd_featured_video.mp4"
                        type="video/mp4"
                    />
                </video>
            </div>
            <div
                className="container hero-section-full-text bg-transparent justify-content-start"
                style={{ minHeight: '350px', maxHeight: '650px', overflow: 'hidden' }}
            >
                <div className="row">
                    <div className="col-md-12 hero-section-text">
                        <p className="fw-900 small-text black-text">
                            <b className="fw-900 big-text">A</b> Renowned Software <br /> Company In Bangladesh
                        </p>
                        <p className="fw-500 bottom-small-text text-color">
                            Providing industry-specific software solutions to
                            <br />
                            businesses across various sectors.
                        </p>

                        <div className="hero-section-btn-div">
                            <Link
                                href="/about-webns-technology-ltd"
                                className="btn hero-section-btn custom-btn-5 button border-0 fw-500"
                            >
                                <span className="custom-btn-1 shadow fw-bold">
                                    Know More
                                </span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
