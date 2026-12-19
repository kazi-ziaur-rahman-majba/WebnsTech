import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '../../Layouts/FrontendLayout';
import HeroSection from './Sections/HeroSection';
import ProductLogos from './Sections/ProductLogos';
import { FaAngleDoubleRight, FaAngleDoubleLeft } from 'react-icons/fa';

const FEATURES = [
    {
        icon: '/company/images/section/icons-img/features.png',
        title: 'Workable Features',
        desc: 'Outstanding dynamic features to manage every section and smart view to monitor easily.',
    },
    {
        icon: '/company/images/section/icons-img/secure.png',
        title: '100% Secured',
        desc: 'Strong encryption guarantees total security for both software and databases.',
    },
    {
        icon: '/company/images/section/icons-img/optimised.png',
        title: 'Well Optimized',
        desc: 'The system is well-optimized and ensures maximum efficiency and performance.',
    },
    {
        icon: '/company/images/section/icons-img/support.png',
        title: '24/7 Support',
        desc: 'The dedicated support team offers round-the-clock assistance for all requirements.',
    },
];

const CLIENT_LOGOS = [
    { href: 'https://astrabiopharma.com', src: '/company/clients/Astra_Biopharmaceuticals_Ltd.png', alt: 'Astra Biopharmaceuticals Ltd.' },
    { href: 'https://chhuyaagro.com', src: '/company/clients/Chhuya_Agro_Products_Ltd.png', alt: 'Chhuya Agro Products Ltd.' },
    { href: 'https://www.everestpharmabd.com', src: '/company/clients/Everest_Pharmaceuticals_Ltd.png', alt: 'Everest Pharmaceuticals Ltd.' },
    { href: 'https://www.ibnsinatrust.com', src: '/company/clients/Ibn_Sina_Trust.png', alt: 'Ibn Sina Trust' },
    { href: 'https://ibnsinapharma.com', src: '/company/clients/The_IBN_SINA_Pharmaceutical_Industry_Ltd.png', alt: 'The IBN SINA Pharmaceutical Industry Ltd.' },
    { href: 'https://www.ibfbd.org', src: '/company/clients/Islami_Bank_Foundation.png', alt: 'Islami Bank Foundation' },
    { href: 'https://jaysonbd.com', src: '/company/clients/Jayson_Pharmaceuticals_Ltd.png', alt: 'Jayson Pharmaceuticals Ltd.' },
    { href: 'https://www.orion-group.net', src: '/company/clients/ORION_GROUP.png', alt: 'ORION GROUP' },
    { href: 'https://pf.com.bd', src: '/company/clients/Pharma_&_Firm.png', alt: 'Pharma & Firm' },
    { href: 'https://www.populardiagnostic.com', src: '/company/clients/Popular_Diagnostic_Centre_Ltd.png', alt: 'Popular Diagnostic Centre Ltd.' },
    { href: 'https://www.popular-pharma.com', src: '/company/clients/Popular_Pharmaceuticals_Ltd.png', alt: 'Popular Pharmaceuticals Ltd.' },
    { href: 'https://www.rangspharmaceuticalsltd.com', src: '/company/clients/Rangs_Pharmaceuticals_Ltd.png', alt: 'Rangs Pharmaceuticals Ltd.' },
    { href: 'https://shombhob.com', src: '/company/clients/Shombhob_Health_Ltd.png', alt: 'Shombhob Health Ltd.' },
    { href: 'https://www.talukder-group.com.bd', src: '/company/clients/talukdar.png', alt: 'Talukder Group' },
    { href: 'https://www.teampharmabd.com', src: '/company/clients/Team_Pharmaceuticals_Ltd.png', alt: 'Team Pharmaceuticals Ltd.' },
    { href: 'https://unimedunihealth.com', src: '/company/clients/UniMed_UniHealth_Pharmaceuticals_Ltd.png', alt: 'UniMed UniHealth Pharmaceuticals Ltd.' },
];

export default function HomeIndex({ software = [], homeSections = {} }) {
    const featuredSoftwares = software
        .filter((item) => item.status === 'active')
        .slice(1, 9);

    const sec = (key, fallback = {}) => homeSections[key] || fallback;
    const assetUrl = (path, fallback) => {
        const p = path || fallback;
        if (!p) return '';
        return p.startsWith('/') || p.startsWith('http') ? p : `/${p}`;
    };

    const featuresHeader = sec('features_header');
    const featureItems = ['feature_1', 'feature_2', 'feature_3', 'feature_4'].map((key, idx) => {
        const db = homeSections[key];
        const def = FEATURES[idx];
        return {
            icon: assetUrl(db?.image, def.icon),
            title: db?.title || def.title,
            desc: db?.description || def.desc,
            active: !db || db.status === 'active',
        };
    }).filter((item) => item.active);

    const servicesHeader = sec('services_header');
    const service1 = sec('service_1');
    const service2 = sec('service_2');
    const service3 = sec('service_3');
    const platformSec = sec('platform_independent');
    const whoWeAreSec = sec('who_we_are');
    const demoSec = sec('schedule_demo');
    const clientsHeader = sec('clients_header');
    const letsTalkSec = sec('lets_talk');

    return (
        <FrontendLayout title="WEBNS Technology Ltd.">
            {/* Hero section animation */}
            <section>
                <HeroSection />
            </section>

            {/* Product logo carousel */}
            <section className="pb-2" style={{ backgroundColor: '#FFFFFF' }}>
                <ProductLogos software={software} />
            </section>

            {/* Features: What you get in WEBNS? */}
            <section id="content" className="my-5">
                <div id="home-feature" className="container" style={{ overflow: 'hidden' }}>
                    <div className="row justify-content-center mx-auto">
                        <div className="col-md-6 text-center">
                            <h3 className="h1 feature-heading fw-bold black-text mb-3">
                                {featuresHeader.title ? (
                                    <>
                                        {featuresHeader.title.replace(featuresHeader.subtitle || 'WEBNS?', '')}
                                        <span style={{ color: 'var(--yellow)' }}>{featuresHeader.subtitle || 'WEBNS?'}</span>
                                    </>
                                ) : (
                                    <>
                                        What you get in <span style={{ color: 'var(--yellow)' }}>WEBNS?</span>
                                    </>
                                )}
                            </h3>
                            <p className="text-larger feature-p text-color">
                                {featuresHeader.description || 'Best-selling, most trusted, and 100% secured ERP software for your company and business, Serving since 2005 with pride.'}
                            </p>
                        </div>

                        <div className="w-100 mt-4"></div>

                        {featureItems.map((item, idx) => (
                            <div key={idx} className="col-md-3 mt-3">
                                <div className="feature-box fbox-center fbox-plain px-1">
                                    <div className="fbox-icon mb-3">
                                        <a href="#home-feature">
                                            <img
                                                className="mx-auto"
                                                src={item.icon}
                                                alt={item.title}
                                                style={{ height: '45px', width: 'auto', objectFit: 'cover' }}
                                            />
                                        </a>
                                    </div>
                                    <div className="fbox-content">
                                        <h3 className="py-2 black-text">{item.title}</h3>
                                        <p className="my-0 text-color">{item.desc}</p>
                                    </div>
                                </div>
                            </div>
                        ))}

                        <div className="w-100"></div>
                    </div>
                </div>
            </section>

            {/* Additional Softwares: OUR FEATURED Softwares */}
            {featuredSoftwares.length > 0 && (
                <section className="py-3">
                    <div className="container-fluid pb-3 mb-2">
                        <div className="row">
                            <div className="col-md-12 p-0 text-center">
                                <div className="top-text" style={{ height: '100px', position: 'relative', overflow: 'hidden' }}>
                                    <p className="fw-900 text-uppercase heading-down-style">Our Featured</p>
                                    <p className="fw-900 top-contact text-capitalize heading-top-style">Softwares</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="container-fluid back-gradient-ash-two py-5" style={{ overflow: 'hidden' }}>
                        <div className="row">
                            <div className="col-12">
                                <div className="container">
                                    <div className="row">
                                        {featuredSoftwares.map((item) => (
                                            <div key={item.id} className="col-lg-3 col-md-4 col-sm-12 p-3">
                                                <div className="card border-0 shadow back-gradient-yellow h-100">
                                                    <div className="shadow rounded-3 my-3 mx-auto">
                                                        <img
                                                            className="img-fluid object-fit-cover"
                                                            src={`/${item.logo}`}
                                                            alt={item.logo_alt || item.short_name || item.name}
                                                            style={{ height: '90px', width: 'auto' }}
                                                        />
                                                    </div>
                                                    <div className="m-3 text-center">
                                                        <h3 className="text-white fw-700" style={{ fontSize: '20px' }}>
                                                            {item.short_name || item.name}
                                                        </h3>
                                                        <p className="mt-2 text-white fw-500">
                                                            {item.more_product_description}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}

                                        <div className="col-lg-12 col-md-12 col-sm-12 col-12 pt-5 text-center">
                                            <Link href="/software" className="btn border-0 custom-btn-5">
                                                <span className="custom-btn-1 back-gradient-yellow fw-bold">
                                                    Learn More
                                                </span>
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            )}

            {/* Services: OUR EXCLUSIVE Services */}
            <section>
                <div className="container-fluid py-3 mb-2">
                    <div className="row">
                        <div className="col-md-12 p-0 text-center">
                            <div className="top-text" style={{ height: '100px', position: 'relative', overflow: 'hidden' }}>
                                <p className="fw-900 text-uppercase heading-down-style">{servicesHeader.subtitle || 'our Exclusive'}</p>
                                <p className="fw-900 top-contact text-capitalize heading-top-style">{servicesHeader.title || 'Services'}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="container pb-3">
                    <div className="row align-items-center service-box custom-left-shadow justify-content-between back-gradient-yellow">
                        <div className="col-md-6 p-3">
                            <a href="#services">
                                <img
                                    className="img-fluid mx-sm-auto bg-white custom-left-shadow service-img"
                                    src={assetUrl(service1.image, '/company/images/section/section-images/Software_Customisation.png')}
                                    alt={service1.title || 'Software Customization'}
                                    loading="lazy"
                                />
                            </a>
                        </div>
                        <div className="col-md-6 service-big-text">
                            <h3 className="fw-bolder mb-4 text-white">{service1.title || 'Software Customization'}</h3>
                            <p className="text-white fw-500" style={{ fontSize: '18px' }}>
                                {service1.description || "WEBNS Technology Ltd leads the way in ERP software in Bangladesh, offering tailored software customizations for all industries. Our solutions are precisely crafted to meet client's needs, delivering personalization and functionalities. Whether it's improving user experience, integrating specialized modules, or enhancing overall professional performance, our skilled team are ready to help you."}
                            </p>
                        </div>
                    </div>

                    <div className="row align-items-center service-box custom-left-shadow justify-content-between back-gradient-ash">
                        <div className="col-md-6 service-big-text order-md-1">
                            <h3 className="fw-bolder mb-4 black-text">{service2.title || 'Installation & Implement'}</h3>
                            <p className="fw-500 text-color" style={{ fontSize: '18px' }}>
                                {service2.description || "WEBNS Technology Ltd is offering seamless installation and implementation of ERP software and other software solutions. Our expert team ensures smooth setup and integration tailored to your business needs, minimizing downtime and maximizing efficiency. Trust us to streamline your operations and unlock your software's full potential."}
                            </p>
                        </div>
                        <div className="col-md-6 p-3 order-md-2">
                            <a href="#services">
                                <img
                                    className="img-fluid mx-sm-auto float-lg-end float-md-end bg-white custom-left-shadow service-img"
                                    src={assetUrl(service2.image, '/company/images/section/section-images/software_install.png')}
                                    alt={service2.title || 'Installation & Implement'}
                                    loading="lazy"
                                />
                            </a>
                        </div>
                    </div>

                    <div className="row align-items-center service-box custom-left-shadow justify-content-between back-gradient-yellow">
                        <div className="col-md-6 p-3">
                            <a href="#services">
                                <img
                                    className="img-fluid mx-sm-auto bg-white custom-left-shadow service-img"
                                    src={assetUrl(service3.image, '/company/images/section/section-images/Data_Migration.png')}
                                    alt={service3.title || 'Data Migration'}
                                    loading="lazy"
                                />
                            </a>
                        </div>
                        <div className="col-md-6 service-big-text">
                            <h3 className="fw-bolder mb-4 text-white">{service3.title || 'Data Migration'}</h3>
                            <p className="text-white fw-500" style={{ fontSize: '18px' }}>
                                {service3.description || 'WEBNS Technology Ltd guarantees seamless data migration as a vital component of our software, including ERP software implementation. Our team of experts meticulously handles the transfer of data from legacy systems to the desired software and ERP systems with precision and top-notch security measures, thus minimizing disruptions and preserving the integrity of your data. Trust us for a smooth data migration process that lays a solid foundation for a successful ERP deployment.'}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Platform Independent */}
            <section className="py-5">
                <div className="container">
                    <div className="row">
                        <div className="col-md-6">
                            <div className="px-5">
                                <h6 className="fw-700 pt-4 black-text platform-text-one" style={{ fontSize: '20px' }}>
                                    {platformSec.subtitle || 'Platform Independent'}
                                </h6>
                                <h2 className="fw-700 pt-4 black-text platform-text-two" style={{ whiteSpace: 'pre-line' }}>
                                    {platformSec.title || "Linux, Windows, Mac?\nWe've got it all covered for you."}
                                </h2>
                                <p className="col-md-11 text-color pt-3 fw-400 platform-text" style={{ fontSize: '18px' }}>
                                    {platformSec.description || 'With our cutting-edge and inherently platform-independent architecture approach, you have the unparalleled flexibility to deploy on the platform that suits you best.'}
                                </p>
                            </div>
                        </div>
                        <div className="col-md-6">
                            <video className="paltform-video" autoPlay loop muted playsInline>
                                <source src={assetUrl(platformSec.video, '/company/video/home-page/webns_technology_ltd_platform.mp4')} type="video/mp4" />
                            </video>
                        </div>
                    </div>
                </div>
            </section>

            {/* Company About: Who We Are */}
            <section style={{ backgroundColor: '#ffffff' }}>
                <div className="container who-we-are">
                    <div className="row align-items-center justify-content-between">
                        <div className="col-md-6 video-box-full order-md-1">
                            <video
                                id="slide-video"
                                className="d-block video-box h-100 shadow"
                                preload="auto"
                                loop
                                autoPlay
                                playsInline
                                muted
                            >
                                <source src={assetUrl(whoWeAreSec.video, '/company/video/home-page/webns_technology_ltd_Who_we_are.mp4')} type="video/mp4" />
                            </video>
                        </div>

                        <div className="col-md-6 px-5 text-justify order-md-2" style={{ marginTop: '-50px' }}>
                            <h3 style={{ fontSize: '28px' }} className="fw-bold black-text who-we-are-btn">
                                {whoWeAreSec.title || 'Who We Are'}
                            </h3>
                            <p className="who-we-are-text text-color" style={{ fontSize: '18px' }}>
                                {whoWeAreSec.description || 'WEBNS Technology, established in 2005, is a pioneering ERP software provider in Bangladesh, offering tailored solutions for various sectors. With a focus on innovation and client satisfaction, we deliver reliable and efficient business solutions, including automated manufacturing, financial management, HRMS and more.'}
                            </p>
                            <div className="who-we-are-btn">
                                <Link href={whoWeAreSec.button_link || '/about'} className="btn mt-3 border-0 custom-btn-5">
                                    <span className="back-gradient-yellow text-white fw-bold py-2 px-3" style={{ borderRadius: '5px' }}>
                                        {whoWeAreSec.button_text || 'Learn More'}
                                    </span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Demo Process Flow: Schedule a Live Demo */}
            <section className="py-5">
                <div className="container-fluid back-gradient-ash-two py-3">
                    <div className="row">
                        <div className="col-md-12">
                            <div id="demo-p-f" className="container">
                                <div className="row">
                                    <div className="col-md-6 my-auto pt-4 order-md-1">
                                        <div className="text-center">
                                            <img
                                                src={assetUrl(demoSec.image, '/company/images/section/icons-img/Schedule-demo_2.png')}
                                                alt={demoSec.title || 'Schedule a Live Demo'}
                                                loading="lazy"
                                                style={{ height: '100px', width: 'auto' }}
                                            />
                                        </div>
                                        <div className="text-center">
                                            <h2 className="fw-700 black-text pt-3" style={{ fontSize: '28px' }}>
                                                {demoSec.title || 'Schedule a Live Demo'}
                                            </h2>
                                            <p className="fw-400 col-md-7 mx-auto text-color demo-p" style={{ fontSize: '17px' }}>
                                                {demoSec.description || 'Discover the user-friendly platform of WEBNS Technology Ltd through a complimentary practical demonstration.'}
                                            </p>
                                            <Link href={demoSec.button_link || '/demo-request'} className="btn border-0 custom-btn-5">
                                                <span className="custom-btn-4 back-gradient-yellow fw-bold text-white tw-inline-flex tw-items-center tw-gap-1">
                                                    {demoSec.button_text || 'Request a Demo'}
                                                    <FaAngleDoubleRight style={{ fontSize: '12px' }} />
                                                </span>
                                            </Link>
                                        </div>
                                    </div>
                                    <div className="col-md-6 video-box-full order-md-2">
                                        <video
                                            className="d-block video-box h-100 shadow"
                                            preload="auto"
                                            loop
                                            autoPlay
                                            playsInline
                                            muted
                                        >
                                            <source
                                                src={assetUrl(demoSec.video, '/company/video/home-page/webns_technology_ltd_erp_software_demo_instruction.mp4')}
                                                type="video/mp4"
                                            />
                                        </video>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Client Companies Logos */}
            <section className="py-3">
                <div className="container-fluid py-3 mb-2">
                    <div className="row">
                        <div className="col-md-12 p-0 text-center">
                            <div className="top-text" style={{ height: '100px', position: 'relative', overflow: 'hidden' }}>
                                <p className="fw-900 text-uppercase heading-down-style">{clientsHeader.subtitle || 'our honorable'}</p>
                                <p className="fw-900 top-contact text-capitalize heading-top-style">{clientsHeader.title || 'Clients'}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="container mb-5 overflow-hidden">
                    <div className="client-marquee-track">
                        {[...CLIENT_LOGOS, ...CLIENT_LOGOS].map((client, idx) => (
                            <div key={idx} className="testimonial-item mx-3 flex-shrink-0">
                                <a href={client.href} target="_blank" rel="noreferrer" className="logo-link">
                                    <img
                                        className="img-fluid grayscale-logo"
                                        src={client.src}
                                        alt={client.alt}
                                        loading="lazy"
                                        style={{ width: '150px', height: '100px', objectFit: 'contain' }}
                                    />
                                </a>
                            </div>
                        ))}
                    </div>
                </div>

                <style>{`
                    .client-marquee-track {
                        display: flex;
                        align-items: center;
                        width: max-content;
                        animation: client-marquee 35s linear infinite;
                        will-change: transform;
                    }
                    .client-marquee-track:hover {
                        animation-play-state: paused;
                    }
                    @keyframes client-marquee {
                        0% {
                            transform: translate3d(0, 0, 0);
                        }
                        100% {
                            transform: translate3d(-50%, 0, 0);
                        }
                    }
                    .grayscale-logo {
                        filter: grayscale(100%);
                        transition: filter 0.3s ease;
                    }
                    .logo-link:hover .grayscale-logo {
                        filter: grayscale(0%);
                    }
                `}</style>
            </section>

            {/* Contact Us: "Let's Talk" */}
            <section className="pt-3 pb-0">
                <div className="container-fluid p-0" style={{ height: '200px', width: 'auto', overflow: 'hidden' }}>
                    <div className="row">
                        <div className="col-md-12 contact-section">
                            <img
                                className="img-fluid w-100"
                                src={assetUrl(letsTalkSec.image, '/company/images/section/section-images/contact-back-1.png')}
                                alt={letsTalkSec.title || "Let's Talk"}
                            />
                            <div className="text-center contact-text position-relative pt-4 pb-4">
                                <h2 className="fw-700 text-white">{letsTalkSec.title || '"Let\'s Talk"'}</h2>
                                <p className="text-white" style={{ fontSize: '18px' }}>
                                    {letsTalkSec.subtitle || 'Together, we can unlock new ideas and insights.'}
                                </p>
                                <Link
                                    href={letsTalkSec.button_link || '/contact'}
                                    className="btn border-0 custom-btn-5 tw-inline-flex tw-items-center tw-gap-2"
                                    style={{ fontSize: '24px' }}
                                >
                                    <FaAngleDoubleRight className="text-white" style={{ fontSize: '16px' }} />
                                    <span className="fw-700 custom-btn-contact">{letsTalkSec.button_text || 'Click Here'}</span>
                                    <FaAngleDoubleLeft className="text-white" style={{ fontSize: '16px' }} />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </FrontendLayout>
    );
}
