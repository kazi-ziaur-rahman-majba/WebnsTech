import React from 'react';
import { FaAngleUp } from 'react-icons/fa';

export default function GoToTop() {
    const scrollToTop = () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    return (
        <div
            id="gotoTop"
            onClick={scrollToTop}
            role="button"
            tabIndex={0}
            aria-label="Go to top"
            className="tw-flex tw-items-center tw-justify-center tw-cursor-pointer"
        >
            <FaAngleUp />
        </div>
    );
}
