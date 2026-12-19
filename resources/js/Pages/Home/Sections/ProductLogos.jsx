import React, { useEffect, useRef } from 'react';
import { Link } from '@inertiajs/react';

export default function ProductLogos({ software = [] }) {
    const carouselRef = useRef(null);

    useEffect(() => {
        const $ = window.jQuery || window.$;
        if ($ && $.fn && $.fn.owlCarousel && carouselRef.current) {
            const $el = $(carouselRef.current);
            $el.owlCarousel({
                autoplay: true,
                dots: false,
                loop: true,
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    992: { items: 2 },
                },
            });
            return () => {
                $el.trigger('destroy.owl.carousel');
            };
        }
    }, [software]);

    const activeSoftware = software.filter((soft) => soft.status === 'active');

    return (
        <div className="testimonial software-logo" style={{ overflow: 'hidden' }}>
            <div className="container">
                <div className="row">
                    <div className="d-flex">
                        <div className="col-md-3 left-img-box">
                            <img
                                className="img-fluid left-img"
                                src="/company/images/section/section-images/software2.jpg"
                                alt="image"
                            />
                        </div>
                        <div
                            ref={carouselRef}
                            className="owl-carousel testimonials-carousel overflow-hidden"
                        >
                            {activeSoftware.map((soft) => (
                                <div key={soft.id} className="testimonial-item py-3 mt-2 mx-3">
                                    <div className="d-flex border back-gradient-yellow shadow full-box my-auto p-2">
                                        <div className="col-md-5 card shadow rounded-3 my-auto full-box-img-box">
                                            <img
                                                className="img-fluid my-auto"
                                                src={`/${soft.logo}`}
                                                alt={soft.logo_alt || soft.name}
                                            />
                                        </div>
                                        <div className="col-md-7 mx-auto">
                                            <div className="testimonial-text text-center">
                                                <p className="text-start text-white fw-700 full-box-text">
                                                    {soft.featured_description}
                                                </p>
                                                <Link
                                                    href={`/software/detail/${soft.software_slug}`}
                                                    className="btn btn-sm border-white bg-transparent border-2 fw-bold text-white custom-btn-5 full-box-btn"
                                                >
                                                    Read More
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
