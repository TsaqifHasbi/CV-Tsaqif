import { Head } from '@inertiajs/react';
import PublicLayout from './Components/PublicLayout';
import Hero from './Components/Hero';

export default function Home({
    profile = null,
    socialLinks = [],
}) {
    const safeProfile = profile || {};
    const safeSocialLinks = Array.isArray(socialLinks) ? socialLinks : [];

    const siteName = safeProfile.full_name || 'Portfolio';
    const siteDescription = safeProfile.short_intro || 'Professional portfolio and CV';

    return (
        <>
            <Head title={`${siteName} - Portfolio`}>
                <meta name="description" content={siteDescription} />
            </Head>

            <Hero profile={safeProfile} socialLinks={safeSocialLinks} />
        </>
    );
}

Home.layout = (page) => <PublicLayout children={page} />;
