import React from 'react';
import { Head, usePage } from '@inertiajs/react';

export const APP_NAME = import.meta.env.VITE_APP_NAME || 'WEBNS Technology Ltd.';

/**
 * Page <title> and meta tags.
 *
 * SEO set in Admin > Page SEO (shared as the `seo` prop by HandleInertiaRequests)
 * wins over what the page passes in. The admin meta title is used as-is; a page's
 * own fallback title gets the brand suffix.
 *
 * head-key values must match resources/views/webns/inertia.blade.php.
 */
export default function PageSeoHead({ title, description, brand = APP_NAME }) {
    const { seo } = usePage().props;

    const fullTitle = seo?.title || (title ? `${title} - ${brand}` : brand);
    const metaDescription = seo?.description || description;

    return (
        <Head title={fullTitle}>
            {metaDescription && <meta name="description" content={metaDescription} head-key="description" />}
            {seo?.keywords && <meta name="keywords" content={seo.keywords} head-key="keywords" />}
            {seo?.robots && <meta name="robots" content={seo.robots} head-key="robots" />}
            {seo?.og_title && <meta property="og:title" content={seo.og_title} head-key="og:title" />}
            {seo?.og_description && (
                <meta property="og:description" content={seo.og_description} head-key="og:description" />
            )}
        </Head>
    );
}
