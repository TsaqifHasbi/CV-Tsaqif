import { usePage } from '@inertiajs/react';
import Navigation from './Navigation';
import Footer from './Footer';

export default function PublicLayout({ children, profile: profileProp, socialLinks: socialLinksProp, fullHeight }) {
    const { url, props } = usePage();
    const profile = profileProp || props.profile || {};
    const isFullHeight = typeof fullHeight === 'boolean' ? fullHeight : url === '/';

    return (
        <div className={`bg-white flex flex-col ${isFullHeight ? 'min-h-screen lg:h-screen lg:overflow-hidden' : 'min-h-screen'}`}>
            {/* Navigation persists across page transitions */}
            <Navigation profile={profile} />

            {/* Main Content */}
            <main className={`flex-1 flex flex-col ${isFullHeight ? 'pt-16 sm:pt-20' : ''}`}>
                {children}
            </main>

            {/* Footer - Hidden on fullHeight (Hero page) on desktop, always visible on mobile */}
            {!isFullHeight && <Footer profile={profile} />}
        </div>
    );
}
