import React from 'react';
import { Link } from '@inertiajs/react';

export default function Footer() {
    return (
        <footer className="bg-white border-width-1 border-f5 block-footer-1" style={{ overflow: 'hidden' }}>
            <div className="container">
                <div className="footer-widgets-wrap py-3">
                    <div className="row">
                        <div className="col-lg-3 col-md-12 col-sm-12">
                            <div className="widget footer-logo">
                                <Link href="/">
                                    <img
                                        src="/company/images/footer/images/webns-logo.png"
                                        alt="WEBNS Technology Ltd."
                                        className="footer-logo"
                                        height="65"
                                    />
                                </Link>
                            </div>
                            <div className="lh-2 footer-contact">
                                <div className="fw-bolder black-text" style={{ fontSize: '28px' }}>
                                    Contact Us
                                </div>
                                <p className="fs-6 text-color">
                                    Contact: +88 01988-000800-01
                                    <br />
                                    Address: 69/1, Chandrashila Suvastu Tower, Suite #7-B,
                                    Panthapath, Dhaka-1205.
                                </p>
                            </div>
                        </div>

                        <div className="col-lg-9 col-md-12 col-sm-12">
                            <div className="row gutter-50">
                                <div className="col-lg-3 col-md-6 col-sm-12">
                                    <div className="widget footer-menu-one">
                                        <p className="text-transform-none fw-bolder black-text" style={{ fontSize: '16px' }}>
                                            Quick Links
                                        </p>
                                        <ul className="navbar-nav" style={{ fontSize: '14px', lineHeight: 0.8 }}>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/career" className="nav-link text-color">
                                                    Career
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/blog" className="nav-link text-color">
                                                    Blog
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/events" className="nav-link text-color">
                                                    Events
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/gallery" className="nav-link text-color">
                                                    Gallery
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div className="col-lg-3 col-md-6 col-sm-12">
                                    <div className="widget footer-menu-two">
                                        <p className="text-transform-none fw-bolder black-text" style={{ fontSize: '16px' }}>
                                            Related
                                        </p>
                                        <ul className="navbar-nav" style={{ fontSize: '14px', lineHeight: 0.8 }}>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/support-ticket" className="nav-link text-color">
                                                    Client Area
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/faq" className="nav-link text-color">
                                                    FAQ
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/sitemap" className="nav-link text-color">
                                                    Sitemap
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div className="col-lg-3 col-md-6 col-sm-12">
                                    <div className="widget footer-menu-three">
                                        <p className="text-transform-none fw-bolder black-text" style={{ fontSize: '16px' }}>
                                            Legal
                                        </p>
                                        <ul className="navbar-nav" style={{ fontSize: '14px', lineHeight: 0.8 }}>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/terms-of-use" className="nav-link text-color">
                                                    Terms of Use
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/privacy-policy" className="nav-link text-color">
                                                    Privacy Policy
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-ASH.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/cookies-policy" className="nav-link text-color">
                                                    Cookies Policy
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div className="col-lg-3 col-md-6 col-sm-12">
                                    <div className="widget footer-menu-four">
                                        <p className="text-transform-none fw-bolder black-text" style={{ fontSize: '16px' }}>
                                            Company
                                        </p>
                                        <ul className="navbar-nav" style={{ fontSize: '14px', lineHeight: 0.8 }}>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/about-webns-technology-ltd" className="nav-link text-color">
                                                    About Us
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/contact" className="nav-link text-color">
                                                    Contact Us
                                                </Link>
                                            </li>
                                            <li className="nav-item d-flex">
                                                <img
                                                    src="/company/images/footer/icons/logo-copy-yellow.png"
                                                    alt=""
                                                    className="mt-1 me-1"
                                                    style={{ height: '18px', width: '18px' }}
                                                />
                                                <Link href="/demo-request" className="nav-link text-color">
                                                    Get Demo
                                                </Link>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="copyrights" className="bg-light py-3">
                <div className="container">
                    <div className="row justify-content-between align-items-center">
                        <div className="col-md-6 text-center text-md-start">
                            Copyrights &copy; {new Date().getFullYear()} All Rights Reserved by WEBNS Technology Ltd.
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    );
}
