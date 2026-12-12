import React, { useState, useEffect, useRef } from 'react';
import { Link } from '@inertiajs/react';
import {
    FaAngleDown,
    FaBars,
    FaTimes,
    FaLinkedinIn,
    FaFacebookF,
    FaYoutube,
    FaPinterestP,
    FaSearch,
} from 'react-icons/fa';
import SoftwareMegaMenu from './SoftwareMegaMenu';

export default function Header() {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [searchOpen, setSearchOpen] = useState(false);
    const [megaMenuOpen, setMegaMenuOpen] = useState(false);
    const [isScrolled, setIsScrolled] = useState(false);
    const [scrolledHeight, setScrolledHeight] = useState('75px');
    const megaMenuRef = useRef(null);
    const softwareBtnRef = useRef(null);

    useEffect(() => {
        const handleScroll = () => {
            const scrolled = window.scrollY >= 510;
            setIsScrolled(scrolled);
            setScrolledHeight(scrolled ? '68px' : '75px');
            setMegaMenuOpen(false);
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    useEffect(() => {
        const handleClickOutside = (event) => {
            if (
                megaMenuRef.current &&
                !megaMenuRef.current.contains(event.target) &&
                softwareBtnRef.current &&
                !softwareBtnRef.current.contains(event.target)
            ) {
                setMegaMenuOpen(false);
            }
        };
        document.addEventListener('click', handleClickOutside);
        return () => document.removeEventListener('click', handleClickOutside);
    }, []);

    return (
        <nav
            id="nav"
            className={`nav scrolled ${mobileMenuOpen ? 'openNav' : ''} ${searchOpen ? 'openSearch' : ''}`}
            style={{
                position: 'sticky',
                top: 0,
                left: 0,
                right: 0,
                zIndex: 1000,
                width: '100%',
                margin: 0,
                height: scrolledHeight,
                backgroundColor: '#ffffff',
                borderBottom: '1px solid #f1f5f9',
                boxShadow: isScrolled ? '0 4px 16px rgba(15, 27, 45, 0.08)' : 'none',
            }}
        >
            <button
                type="button"
                className="navOpenBtn tw-bg-transparent tw-border-0 tw-cursor-pointer"
                onClick={() => setMobileMenuOpen(true)}
                aria-label="Open menu"
            >
                <FaBars />
            </button>

            {/* Logo */}
            <div id="logo" className="me-lg-0 my-1" style={{ minWidth: '160px', flexShrink: 0 }}>
                <Link href="/" className="logo">
                    <img
                        className="img-fluid"
                        style={{ height: '50px', width: 'auto' }}
                        src="/company/images/header/webns-logo.png"
                        alt="WEBNS Technology Ltd Logo"
                    />
                </Link>
            </div>

            <ul className="nav-links">
                <button
                    type="button"
                    className="navCloseBtn text-white tw-bg-transparent tw-border-0 tw-cursor-pointer"
                    onClick={() => setMobileMenuOpen(false)}
                    aria-label="Close menu"
                >
                    <FaTimes />
                </button>

                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Home
                    </Link>
                </li>

                <li className="software-menu1 tw-block lg:tw-hidden">
                    <Link
                        className="fw-500 black-text"
                        href="/softwares"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Softwares
                    </Link>
                </li>

                <li className="my-mega-menu">
                    <button
                        ref={softwareBtnRef}
                        type="button"
                        className="menu-bottom-hover border-0 p-0 bg-white mt-0 fw-500 black-text software-menu2 tw-inline-flex tw-items-center tw-gap-1"
                        style={{ marginBottom: '5px' }}
                        aria-expanded={megaMenuOpen}
                        aria-controls="software-menu"
                        onClick={(e) => {
                            e.stopPropagation();
                            setMegaMenuOpen((prev) => !prev);
                        }}
                    >
                        Softwares{' '}
                        <FaAngleDown
                            style={{
                                color: megaMenuOpen ? 'var(--black-text)' : 'var(--yellow)',
                            }}
                        />
                    </button>
                    <SoftwareMegaMenu
                        isOpen={megaMenuOpen}
                        isScrolled={isScrolled}
                        onClose={() => setMegaMenuOpen(false)}
                        menuRef={megaMenuRef}
                    />
                </li>


                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/tools-and-platform"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Tools &amp; Platform
                    </Link>
                </li>

                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/about-webns-technology-ltd"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        About
                    </Link>
                </li>

                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/blog"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Blog
                    </Link>
                </li>

                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/contact"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Contact
                    </Link>
                </li>

                <li>
                    <Link
                        className="menu-bottom-hover fw-500 black-text"
                        href="/career"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Career
                    </Link>
                </li>

                <li style={{ marginTop: '-6px' }}>
                    <Link
                        href="/demo-request"
                        className="btn get-demo-btn fw-bold"
                        onClick={() => setMobileMenuOpen(false)}
                    >
                        Get Demo
                    </Link>
                </li>

                <li className="header-social-icon" style={{ marginLeft: '-20px' }}>
                    <ul className="navbar d-flex">
                        <li className="nav-link p-0 mx-1">
                            <a
                                className="nav-item"
                                href="https://www.linkedin.com/company/webns-tech/mycompany/"
                                target="_blank"
                                rel="noreferrer"
                                aria-label="LinkedIn"
                            >
                                <FaLinkedinIn />
                            </a>
                        </li>
                        <li className="nav-link p-0 mx-1">
                            <a
                                className="nav-item"
                                href="https://www.facebook.com/WebnsTech"
                                target="_blank"
                                rel="noreferrer"
                                aria-label="Facebook"
                            >
                                <FaFacebookF />
                            </a>
                        </li>
                        <li className="nav-link p-0 mx-1">
                            <a
                                className="nav-item"
                                href="https://www.youtube.com/@webnstechnologyltd"
                                target="_blank"
                                rel="noreferrer"
                                aria-label="YouTube"
                            >
                                <FaYoutube />
                            </a>
                        </li>
                        <li className="nav-link p-0 mx-1">
                            <a
                                className="nav-item"
                                href="https://www.pinterest.com/webnstechnologyltd"
                                target="_blank"
                                rel="noreferrer"
                                aria-label="Pinterest"
                            >
                                <FaPinterestP />
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <button
                type="button"
                id="searchIcon"
                className="search-icon tw-bg-transparent tw-border-0 tw-cursor-pointer"
                onClick={() => {
                    setSearchOpen((prev) => !prev);
                    setMobileMenuOpen(false);
                }}
                aria-label="Search"
            >
                <FaSearch />
            </button>

            <div className="search-box">
                <form className="d-flex" action="/search" method="GET">
                    <input type="text" name="q" placeholder="Search here..." />
                    <button type="submit" className="border-0 bg-transparent">
                        <FaSearch className="search-icon" />
                    </button>
                </form>
            </div>

            <div className="search-container">
                <form action="/search" method="get">
                    <input
                        className="search expandright"
                        id="searchright"
                        type="search"
                        name="q"
                        placeholder="Search"
                    />
                    <label className="button searchbutton" htmlFor="searchright">
                        <span className="mglass">&#9906;</span>
                    </label>
                </form>
            </div>
        </nav>
    );
}
