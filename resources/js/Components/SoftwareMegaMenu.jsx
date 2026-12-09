import React, { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import { FaArrowRightLong } from 'react-icons/fa6';

const SOFTWARE_ITEMS = [
    {
        id: 'stepsERP',
        shortName: 'STEPS ERP',
        fullName: 'STEPS Enterprise Resource Planning',
        images: [
            '/company/images/section/megamenu/steps_erp_hrms.jpg',
            '/company/images/section/megamenu/steps_erp_afs.jpg',
            '/company/images/section/megamenu/steps_erp_sdm.jpg',
            '/company/images/section/megamenu/steps_erp_vms.jpg',
        ],
        description:
            'Steps ERP is the best ERP solution for business automation and seamless process flow.',
        detailUrl: '/software/detail/steps-erp-enterprise-resource-planning',
    },
    {
        id: 'stepsHRMS',
        shortName: 'STEPS HRMS',
        fullName: 'STEPS Human Resources Management System',
        images: [
            '/company/images/section/megamenu/steps_hrms_01.jpg',
            '/company/images/section/megamenu/steps_hrms_02.jpg',
            '/company/images/section/megamenu/steps_hrms_03.jpg',
            '/company/images/section/megamenu/steps_hrms_04.jpg',
        ],
        description:
            'Transform your workforce with Steps HRMS software, streamline operations, and boost productivity.',
        detailUrl: '/software/detail/human-resources-management-system-steps-hrms',
    },
    {
        id: 'stepsAFS',
        shortName: 'STEPS AFS',
        fullName: 'STEPS Accounting & Financial System',
        images: [
            '/company/images/section/megamenu/steps_afs_01.jpg',
            '/company/images/section/megamenu/steps_afs_02.jpg',
            '/company/images/section/megamenu/steps_afs_03.jpg',
            '/company/images/section/megamenu/steps_afs_04.jpg',
        ],
        description:
            'Empower your accounting & financial future with precision and efficiency through Steps AFS software.',
        detailUrl: '/software/detail/accounting-and-financial-system-steps-afs',
    },
    {
        id: 'stepsSDM',
        shortName: 'STEPS SDM',
        fullName: 'STEPS Sales & Distribution Management',
        images: [
            '/company/images/section/megamenu/steps_sdm_01.jpg',
            '/company/images/section/megamenu/steps_sdm_02.jpg',
            '/company/images/section/megamenu/steps_sdm_03.jpg',
            '/company/images/section/megamenu/steps_sdm_04.jpg',
        ],
        description:
            'Automation sales, drive sales success, and maximize distribution efficiency with Steps SDM software.',
        detailUrl: '/software/detail/sales-and-distribution-management-system-steps-sdm',
    },
    {
        id: 'stepsIMS',
        shortName: 'STEPS VMS',
        fullName: 'STEPS Vehicle Management System',
        images: [
            '/company/images/section/megamenu/steps_vms_01.jpg',
            '/company/images/section/megamenu/steps_vms_02.jpg',
            '/company/images/section/megamenu/steps_vms_03.jpg',
            '/company/images/section/megamenu/steps_vms_04.jpg',
        ],
        description:
            'Revamp your fleet with advanced Steps VMS software, optimizing operations for maximum productivity.',
        detailUrl: '/software/detail/vehicle-management-system-steps-vms',
    },
];

export default function SoftwareMegaMenu({ isOpen, isScrolled, onClose, menuRef }) {
    const [activeIndex, setActiveIndex] = useState(0);
    const [paused, setPaused] = useState(false);

    useEffect(() => {
        if (!isOpen || paused) return;

        const timer = setInterval(() => {
            setActiveIndex((prev) => (prev + 1) % SOFTWARE_ITEMS.length);
        }, 5000);

        return () => clearInterval(timer);
    }, [isOpen, paused]);

    const handleSelectSoftware = (index) => {
        setActiveIndex(index);
        setPaused(true);
        setTimeout(() => setPaused(false), 10000);
    };

    const activeItem = SOFTWARE_ITEMS[activeIndex];

    return (
        <div
            ref={menuRef}
            className={`my-megamenu collapse shadow ${isOpen ? 'show' : ''} ${isScrolled ? 'scrolled' : ''}`}
            id="software-menu"
            style={{
                position: 'fixed',
                backgroundColor: 'rgb(255, 255, 255)',
                borderBottomRightRadius: '20px',
                borderBottomLeftRadius: '20px',
                left: '50%',
                transform: 'translateX(-50%)',
                height: 'auto',
                justifyContent: 'center',
                marginTop: isScrolled ? '10px' : '20px',
                transition: 'opacity 0.2s ease-in-out',
                width: '90%',
                zIndex: 999,
            }}
        >
            <div className="container-fluid">
                <div className="row d-flex">
                    <div className="first-part p-0">
                        <div
                            className="card mx-3 mt-2 mb-2 px-3 pt-3 pb-0 border-0 bg-transparent my-megamenu-card"
                            style={{ borderRadius: '20px' }}
                        >
                            <div className="row py-1">
                                <div className="col-md-12">
                                    <p className="fw-bold p-0 m-0 top-text">Top Softwares</p>
                                    <div className="mb-1" style={{ border: '2px solid #f8c243', width: '30%' }}></div>
                                </div>
                                <ul className="menuFilter">
                                    {SOFTWARE_ITEMS.map((item, index) => (
                                        <li key={item.id} className="nav-link m-0 pb-1 pt-0 px-0">
                                            <a
                                                href={`#${item.id}`}
                                                className="fw-semibold m-0 p-0"
                                                onClick={(e) => {
                                                    e.preventDefault();
                                                    handleSelectSoftware(index);
                                                }}
                                            >
                                                <div className="card shadow border-0 custom-btn-menu li-card lh-1">
                                                    <div className="d-flex justify-content-between">
                                                        <div>
                                                            <p className="fw-700 short-name">{item.shortName}</p>
                                                            <p className="fw-500 text-color full-name">{item.fullName}</p>
                                                        </div>
                                                        <div>
                                                            <img
                                                                className="img-fluid arrow-icon-img"
                                                                src="/company/images/section/icons-img/right-arrow-icon.png"
                                                                alt="right side icon"
                                                            />
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                            <div className="row">
                                <div className="col-md-12 pb-2">
                                    <div className="text-center">
                                        <Link
                                            className="btn border-0 shadow fw-bolder custom-btn-5 view-more-btn"
                                            href="/softwares"
                                            onClick={onClose}
                                        >
                                            View More
                                        </Link>
                                    </div>
                                </div>
                            </div>
                            <div className="border-menu"></div>
                        </div>
                    </div>

                    <div className="second-part">
                        <div className="row">
                            <div className="col-lg-12 col-md-12 my-auto menus" id="menus">
                                <div className="carousel slide mt-4">
                                    <div className="carousel-inner">
                                        <div className="carousel-item clock active" id={activeItem.id}>
                                            <div>
                                                <p className="fw-700 slide-top-name">{activeItem.shortName}</p>
                                                <div className="slide-bottom-border"></div>
                                            </div>
                                            <div className="d-flex justify-content-center">
                                                {activeItem.images.map((imgSrc, idx) => (
                                                    <img
                                                        key={idx}
                                                        src={imgSrc}
                                                        className="d-block shadow single-software-feature-img"
                                                        alt={activeItem.shortName}
                                                    />
                                                ))}
                                            </div>
                                            <div className="row">
                                                <div className="col-lg-9 col-md-9">
                                                    <div className="bottom-card">
                                                        <p className="fw-700 card border-0 shadow bottom-card-text">
                                                            {activeItem.description}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div className="col-lg-3 col-md-3">
                                                    <div className="float-end">
                                                        <Link
                                                            className="btn border-0 fw-bold text-white custom-btn-5 read-more-btn tw-inline-flex tw-items-center tw-gap-2"
                                                            href={activeItem.detailUrl}
                                                            onClick={onClose}
                                                        >
                                                            Read More <FaArrowRightLong style={{ color: '#ffffff' }} />
                                                        </Link>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
