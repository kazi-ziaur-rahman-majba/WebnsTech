import React from 'react';
import {
    FaLinkedinIn,
    FaFacebookF,
    FaYoutube,
    FaPinterestP,
    FaXTwitter,
    FaQuora,
} from 'react-icons/fa6';

const SOCIAL_LINKS = [
    {
        href: 'https://www.linkedin.com/company/webns-tech/mycompany/',
        className: 'h-bg-linkedin',
        label: 'Linkedin',
        Icon: FaLinkedinIn,
    },
    {
        href: 'https://www.facebook.com/WebnsTechnologyLtd',
        className: 'h-bg-facebook',
        label: 'Facebook',
        Icon: FaFacebookF,
    },
    {
        href: 'https://www.youtube.com/@webnstechnologyltd',
        className: 'h-bg-youtube',
        label: 'Youtube',
        Icon: FaYoutube,
    },
    {
        href: 'https://www.pinterest.com/webnstechnologyltd',
        className: 'h-bg-pinterest',
        label: 'Pinterest',
        Icon: FaPinterestP,
    },
    {
        href: 'https://twitter.com/WEBNSTechnology',
        className: 'h-bg-x-twitter',
        label: 'Twitter',
        Icon: FaXTwitter,
    },
    {
        href: 'https://webnstechnologyltdsspace.quora.com',
        className: 'h-bg-quora',
        label: 'Quora',
        Icon: FaQuora,
    },
];

export default function LeftSocialIcons() {
    return (
        <section id="left-social-icons" className="mt-5">
            <div id="top-bar" className="bg-transparent border-0">
                <ul id="side-social-menu">
                    {SOCIAL_LINKS.map(({ href, className, label, Icon }) => (
                        <li key={label}>
                            <a
                                href={href}
                                target="_blank"
                                rel="noopener noreferrer"
                                className={className}
                            >
                                <span className="ts-icon">
                                    <Icon style={{ fontSize: '18px' }} />
                                </span>
                                <span className={`ts-text ${className}`}>
                                    {label}
                                </span>
                            </a>
                        </li>
                    ))}
                </ul>
            </div>
        </section>
    );
}
