import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import { FaSitemap } from 'react-icons/fa';

export default function SitemapIndex() {
    const links = [
        { label: 'Home', href: '/' },
        { label: 'Softwares', href: '/softwares' },
        { label: 'Services', href: '/service' },
        { label: 'Tools & Platform', href: '/tools-and-platform' },
        { label: 'Industries', href: '/industries' },
        { label: 'About Us', href: '/about-webns-technology-ltd' },
        { label: 'Contact Us', href: '/contact' },
        { label: 'Career', href: '/career' },
        { label: 'Blog', href: '/blog' },
        { label: 'Events', href: '/events' },
        { label: 'Gallery', href: '/gallery' },
        { label: 'FAQ', href: '/faq' },
        { label: 'Request Demo', href: '/demo-request' },
        { label: 'Support', href: '/support-ticket' },
    ];

    return (
        <FrontendLayout title="Sitemap">
            <section className="py-5 bg-light">
                <div className="container">
                    <div className="card border-0 shadow-sm p-4 p-md-5">
                        <h1 className="fw-bold black-text mb-4 tw-flex tw-items-center tw-gap-2">
                            <FaSitemap className="text-warning" /> Sitemap
                        </h1>
                        <div className="row g-3">
                            {links.map((item) => (
                                <div key={item.href} className="col-md-4 col-sm-6">
                                    <Link href={item.href} className="text-decoration-none fw-semibold text-dark">
                                        {item.label}
                                    </Link>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
