import PageSeoHead from '../../Components/PageSeoHead';

// Admin > Page SEO entries (by route name or URL path) override these values.
export default function Seo({ title, description }) {
    return <PageSeoHead title={title || 'CashBoi'} description={description} />;
}
