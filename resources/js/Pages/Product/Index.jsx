import React, { useEffect, useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaCheckCircle, FaFire } from 'react-icons/fa';

export default function ProductIndex({ software = [] }) {
    const activeSoftware = software.filter((item) => item.status === 'active');
    const [activeSlide, setActiveSlide] = useState(0);

    const totalSlides = activeSoftware.length > 0 ? activeSoftware.length + 1 : 0;

    useEffect(() => {
        if (totalSlides <= 1) return;
        const timer = setInterval(() => {
            setActiveSlide((prev) => (prev + 1) % totalSlides);
        }, 4000);
        return () => clearInterval(timer);
    }, [totalSlides]);

    const currentSoft = activeSlide > 0 ? activeSoftware[activeSlide - 1] : null;

    return (
        <FrontendLayout title="Softwares">
            {/* Top Heading & Breadcrumb */}
            <div className="container-fluid pb-0 pt-2">
                <div className="row">
                    <div className="col-md-12 p-0 text-center">
                        <div className="top-text" style={{ height: '100px', position: 'relative', overflow: 'hidden' }}>
                            <p className="fw-900 text-uppercase heading-down-style">Our Softwares</p>
                            <p className="fw-900 top-contact text-capitalize heading-top-style">Display</p>
                            <nav aria-label="breadcrumb">
                                <ol className="breadcrumb justify-content-center p-0 m-0">
                                    <li className="breadcrumb-item">
                                        <Link
                                            href="/"
                                            style={{ color: 'var(--ash)', fontSize: '14px', position: 'relative', zIndex: 3 }}
                                        >
                                            Home
                                        </Link>
                                    </li>
                                    <li className="breadcrumb-item active">
                                        <span style={{ fontSize: '14px', position: 'relative', zIndex: 3 }}>
                                            Softwares
                                        </span>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            {/* Hero Software Display Carousel */}
            {totalSlides > 0 && (
                <div id="software" className="container-fluid mt-0 pt-0">
                    <div className="row">
                        <div className="col-md-12 p-0 mb-3">
                            <div id="bs-carousel" className="carousel slide position-relative">
                                <div className="carousel-indicators w-100 m-0" style={{ zIndex: 5 }}>
                                    {Array.from({ length: totalSlides }).map((_, idx) => (
                                        <button
                                            key={idx}
                                            type="button"
                                            className={`carousel-dots ${idx === activeSlide ? 'active' : ''}`}
                                            data-bs-target="#bs-carousel"
                                            data-bs-slide-to={idx}
                                            onClick={() => setActiveSlide(idx)}
                                            aria-label={`Slide ${idx + 1}`}
                                        />
                                    ))}
                                </div>

                                <div className="carousel-inner">
                                    <div key={activeSlide} className="carousel-item active">
                                        <img
                                            className="img-fluid carousel-item-img d-block w-100"
                                            src="/company/images/section/section-images/new_project2.jpg"
                                            alt={currentSoft ? currentSoft.short_name || currentSoft.name : 'Our Softwares'}
                                        />
                                        <div
                                            className="carousel-caption"
                                            style={{
                                                position: 'absolute',
                                                top: 0,
                                                display: 'flex',
                                                flexDirection: 'column',
                                                justifyContent: 'center',
                                            }}
                                        >
                                            {activeSlide === 0 ? (
                                                <div className="row d-sm-flex">
                                                    <div className="col-lg-6 col-md-6 col-sm-6 col-6 first-left-part">
                                                        <section className="section-container d-flex first-left-side my-auto">
                                                            <a href="#steps-erp-enterprise-resource-planning">
                                                                <img
                                                                    className="img-fluid shadow product-img"
                                                                    src="/company/images/section/product/products_logo/stepsERP.png"
                                                                    alt="Steps ERP"
                                                                />
                                                            </a>
                                                            <a href="#vat-management-system-vatbangla">
                                                                <img
                                                                    className="img-fluid shadow product-img"
                                                                    src="/company/images/section/product/products_logo/vat.png"
                                                                    alt="VATbangla"
                                                                />
                                                            </a>
                                                        </section>
                                                    </div>
                                                    <div className="col-lg-4 col-md-4 col-sm-5 col-5 first-right-part">
                                                        <div className="row">
                                                            {activeSoftware.slice(0, 16).map((item) => (
                                                                <div key={item.id} className="col-md-3 col-sm-3 col-3 product-img-section">
                                                                    <a href={`#${item.software_slug}`}>
                                                                        <img
                                                                            className="img-fluid single-product-img"
                                                                            src={`/${item.logo}`}
                                                                            alt={item.logo_alt || item.short_name || item.name}
                                                                        />
                                                                    </a>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                </div>
                                            ) : currentSoft && (
                                            <div className="row">
                                                <div className="col-lg-6 col-md-6 col-sm-6 col-6">
                                                    <section className="section-container next-slider-left-side">
                                                        <Link href={currentSoft.description ? `/software/detail/${currentSoft.software_slug}` : '#!'}>
                                                            <img
                                                                className="img-fluid shadow product-img"
                                                                src={`/${currentSoft.logo}`}
                                                                alt={currentSoft.logo_alt || currentSoft.short_name || currentSoft.name}
                                                                style={{ height: '260px', width: '260px' }}
                                                            />
                                                        </Link>
                                                    </section>
                                                </div>
                                                <div className="col-lg-6 col-md-6 col-sm-6 col-6 feature-options-full">
                                                    {currentSoft.feature_one && (
                                                        <div className="slide-right">
                                                            <p className="feature-options fw-700">
                                                                <img
                                                                    src="/company/images/section/product/products_logo/feature_favicon.png"
                                                                    alt=""
                                                                    style={{ height: '24px', width: '24px' }}
                                                                />{' '}
                                                                {currentSoft.feature_one}
                                                            </p>
                                                        </div>
                                                    )}
                                                    {currentSoft.feature_two && (
                                                        <div className="slide-right-two">
                                                            <p className="feature-options fw-700">
                                                                <img
                                                                    src="/company/images/section/product/products_logo/feature_favicon.png"
                                                                    alt=""
                                                                    style={{ height: '24px', width: '24px' }}
                                                                />{' '}
                                                                {currentSoft.feature_two}
                                                            </p>
                                                        </div>
                                                    )}
                                                    {currentSoft.feature_three && (
                                                        <div className="slide-right-three">
                                                            <p className="feature-options fw-700">
                                                                <img
                                                                    src="/company/images/section/product/products_logo/feature_favicon.png"
                                                                    alt=""
                                                                    style={{ height: '24px', width: '24px' }}
                                                                />{' '}
                                                                {currentSoft.feature_three}
                                                            </p>
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* All Softwares Heading */}
            <div className="container-fluid">
                <div className="row py-3 justify-content-center">
                    <div className="col-md-6 text-center">
                        <h3 className="h1 fw-bold mb-3 black-text">All Softwares</h3>
                        <p className="text-larger text-muted text-color">
                            Best-selling, most trusted, and 100% secured ERP software for your company and business, Serving since 2005 with pride.
                        </p>
                    </div>
                </div>
            </div>

            {/* Software Cards Grid */}
            <div className="container-fluid">
                <div className="row justify-content-center mw-lg pb-5 mx-auto gutter-20">
                    <div className="col-md-11 mx-auto">
                        <div className="container-fluid">
                            <div className="row">
                                {activeSoftware.map((soft) => {
                                    const hasDetail = Boolean(soft.description);
                                    const detailHref = hasDetail ? `/software/detail/${soft.software_slug}` : '#';

                                    return (
                                        <div key={soft.id} id={soft.software_slug} className="col-lg-4 col-md-6 col-sm-12 col-12 p-3">
                                            <div className="card custom-left-shadow-light h-100">
                                                <div className="card-header mx-auto bg-white border-bottom-0 p-0 my-3">
                                                    {hasDetail ? (
                                                        <Link href={detailHref}>
                                                            <img
                                                                className="img-fluid shadow mt-3"
                                                                src={`/${soft.logo}`}
                                                                alt={soft.logo_alt || soft.short_name || soft.name}
                                                                style={{ borderRadius: '5px', height: '100px', width: 'auto' }}
                                                            />
                                                        </Link>
                                                    ) : (
                                                        <a className="shadow" href="#!">
                                                            <img
                                                                className="img-fluid shadow mt-3"
                                                                src={`/${soft.logo}`}
                                                                alt={soft.logo_alt || soft.short_name || soft.name}
                                                                style={{ borderRadius: '5px', height: '100px', width: 'auto' }}
                                                            />
                                                        </a>
                                                    )}
                                                </div>

                                                <div className="card-body" style={{ padding: '8px' }}>
                                                    <div className="p-0 m-0">
                                                        <p className="fw-600 text-center black-text" style={{ fontSize: '20px' }}>
                                                            {soft.short_name || soft.name}
                                                        </p>
                                                        <div
                                                            className="fw-400 text-center px-2 text-color"
                                                            style={{ color: '#6C757D', fontSize: '16px' }}
                                                            dangerouslySetInnerHTML={{ __html: soft.short_description || '' }}
                                                        />
                                                    </div>
                                                </div>

                                                <div className="card-footer border-0 bg-white m-0 p-0">
                                                    <div className="text-center mb-3">
                                                        {hasDetail ? (
                                                            <Link href={detailHref} className="btn border-0 custom-btn-5">
                                                                <span className="back-gradient-yellow text-white fw-bold py-2 px-3" style={{ borderRadius: '5px' }}>
                                                                    Read More
                                                                </span>
                                                            </Link>
                                                        ) : (
                                                            <a href="#!" className="btn border-0 custom-btn-5">
                                                                <span className="back-gradient-yellow text-white fw-bold py-2 px-3" style={{ borderRadius: '5px' }}>
                                                                    Read More
                                                                </span>
                                                            </a>
                                                        )}
                                                    </div>

                                                    <ul className="list-group mb-4">
                                                        {[soft.feature_one, soft.feature_two, soft.feature_three]
                                                            .filter(Boolean)
                                                            .map((feat, idx) => (
                                                                <li key={idx} className="list-group-item border-0">
                                                                    <div className="d-flex align-items-start" style={{ fontSize: '16px' }}>
                                                                        <FaCheckCircle
                                                                            className="text-color flex-shrink-0"
                                                                            style={{ margin: '4px 14px 6px 6px', fontSize: '16px' }}
                                                                        />
                                                                        <span className="text-color">{feat}</span>
                                                                    </div>
                                                                    <div className="product-underline p-0 m-0"></div>
                                                                </li>
                                                            ))}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
