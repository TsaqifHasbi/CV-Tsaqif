import { Head, useForm, usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import PublicLayout from './Components/PublicLayout';
import SocialLinks from './Components/SocialLinks';
import Swal from 'sweetalert2';

export default function Contact({
    profile = null,
    socialLinks = [],
}) {
    const { flash } = usePage().props;

    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        message: '',
        _honey: '',
    });

    useEffect(() => {
        if (flash?.success) {
            Swal.fire({
                title: 'Success!',
                text: flash.success,
                icon: 'success',
                confirmButtonColor: '#f43f5e',
            });
        }
        if (flash?.error) {
            Swal.fire({
                title: 'Error',
                text: flash.error,
                icon: 'error',
                confirmButtonColor: '#f43f5e',
            });
        }
    }, [flash]);

    const submit = (e) => {
        e.preventDefault();
        post(route('contact.send'), {
            onSuccess: () => reset('name', 'email', 'message', '_honey'),
        });
    };

    const safeProfile = profile || {};
    const safeSocialLinks = Array.isArray(socialLinks) ? socialLinks : [];

    return (
        <>
            <Head title={`Contact - ${safeProfile.full_name || 'Portfolio'}`}>
                <meta name="description" content="Get in touch with me for collaborations or opportunities" />
            </Head>

            <section className="relative overflow-hidden pt-24 sm:pt-28 md:pt-32 pb-16 sm:pb-24 flex-1 animate-fade-in">
                {/* Subtle ambient background accents */}
                <div className="pointer-events-none absolute top-20 left-1/2 -translate-x-1/2 w-[640px] h-[320px] bg-gradient-to-tr from-rose-100/40 via-pink-50/30 to-transparent rounded-full blur-3xl -z-10" />

                <div className="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
                    {/* Header */}
                    <div className="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
                        <h1 className="text-3xl sm:text-4xl md:text-5xl font-display font-bold text-gray-900 tracking-tight mb-3 sm:mb-4">
                            Get In <span className="text-rose-500">Touch</span>
                        </h1>
                        <p className="text-sm sm:text-base text-gray-500 leading-relaxed">
                            Feel free to reach out to me for collaborations, opportunities, or just to say hi!
                        </p>
                    </div>

                    {/* Main Grid */}
                    <div className="grid lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">
                        {/* Left Column: Contact Info & Socials */}
                        <div className="lg:col-span-5">
                            <div className="relative h-full bg-white border border-gray-100 rounded-2xl sm:rounded-3xl p-6 sm:p-8 shadow-[0_4px_28px_rgba(0,0,0,0.04)] flex flex-col justify-between overflow-hidden">
                                {/* Decorative corner accent */}
                                <div className="pointer-events-none absolute top-0 right-0 w-36 h-36 bg-gradient-to-br from-rose-100/60 to-pink-50/30 rounded-full -translate-y-16 translate-x-16" />

                                <div className="relative">
                                    <h2 className="text-lg sm:text-xl font-display font-bold text-gray-900 mb-1.5">
                                        Contact Information
                                    </h2>
                                    <p className="text-xs sm:text-sm text-gray-500 mb-6">
                                        Reach out directly through any of the channels below.
                                    </p>

                                    <div className="space-y-3">
                                        {safeProfile.email && (
                                            <a
                                                href={`mailto:${safeProfile.email}`}
                                                className="p-3.5 sm:p-4 bg-gray-50/70 hover:bg-rose-50/50 border border-gray-100 hover:border-rose-200/80 rounded-2xl transition-all duration-300 flex items-center gap-3.5 group"
                                            >
                                                <div className="w-10 h-10 rounded-xl bg-white text-rose-500 border border-gray-100 shadow-sm flex items-center justify-center flex-shrink-0 group-hover:bg-rose-500 group-hover:text-white group-hover:border-rose-500 transition-all duration-300">
                                                    <svg className="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <div className="min-w-0 flex-1">
                                                    <p className="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-0.5">
                                                        Email
                                                    </p>
                                                    <p className="text-sm font-semibold text-gray-800 group-hover:text-rose-600 transition-colors truncate">
                                                        {safeProfile.email}
                                                    </p>
                                                </div>
                                                <svg className="w-4 h-4 text-gray-300 group-hover:text-rose-400 group-hover:translate-x-0.5 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        )}

                                        {safeProfile.phone && (
                                            <a
                                                href={`tel:${safeProfile.phone}`}
                                                className="p-3.5 sm:p-4 bg-gray-50/70 hover:bg-rose-50/50 border border-gray-100 hover:border-rose-200/80 rounded-2xl transition-all duration-300 flex items-center gap-3.5 group"
                                            >
                                                <div className="w-10 h-10 rounded-xl bg-white text-rose-500 border border-gray-100 shadow-sm flex items-center justify-center flex-shrink-0 group-hover:bg-rose-500 group-hover:text-white group-hover:border-rose-500 transition-all duration-300">
                                                    <svg className="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                </div>
                                                <div className="min-w-0 flex-1">
                                                    <p className="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-0.5">
                                                        Phone
                                                    </p>
                                                    <p className="text-sm font-semibold text-gray-800 group-hover:text-rose-600 transition-colors truncate">
                                                        {safeProfile.phone}
                                                    </p>
                                                </div>
                                                <svg className="w-4 h-4 text-gray-300 group-hover:text-rose-400 group-hover:translate-x-0.5 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        )}

                                        {safeProfile.location && (
                                            <div className="p-3.5 sm:p-4 bg-gray-50/70 border border-gray-100 rounded-2xl flex items-center gap-3.5">
                                                <div className="w-10 h-10 rounded-xl bg-white text-rose-500 border border-gray-100 shadow-sm flex items-center justify-center flex-shrink-0">
                                                    <svg className="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </div>
                                                <div className="min-w-0 flex-1">
                                                    <p className="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-0.5">
                                                        Location
                                                    </p>
                                                    <p className="text-sm font-semibold text-gray-800 truncate">
                                                        {safeProfile.location}
                                                    </p>
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                </div>

                                {safeSocialLinks.length > 0 && (
                                    <div className="relative pt-6 mt-6 border-t border-gray-100">
                                        <p className="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-3">
                                            Find me on social media
                                        </p>
                                        <SocialLinks socialLinks={safeSocialLinks} size="large" variant="modern" />
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Right Column: Contact Form */}
                        <div className="lg:col-span-7">
                            <div className="h-full bg-white border border-gray-100 rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-9 shadow-[0_4px_28px_rgba(0,0,0,0.04)] flex flex-col justify-between">
                                <div>
                                    <div className="mb-6">
                                        <h2 className="text-lg sm:text-xl font-display font-bold text-gray-900 mb-1.5">
                                            Send Message
                                        </h2>
                                        <p className="text-xs sm:text-sm text-gray-500">
                                            Fill out the form below and I will get back to you as soon as possible.
                                        </p>
                                    </div>

                                    <form onSubmit={submit} className="space-y-4 sm:space-y-5">
                                        {/* Honeypot for spam protection */}
                                        <input
                                            type="text"
                                            name="_honey"
                                            style={{ display: 'none' }}
                                            tabIndex={-1}
                                            autoComplete="off"
                                            value={data._honey}
                                            onChange={(e) => setData('_honey', e.target.value)}
                                        />

                                        <div className="grid sm:grid-cols-2 gap-4 sm:gap-5">
                                            <div>
                                                <label htmlFor="name" className="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
                                                    Full Name
                                                </label>
                                                <div className="relative">
                                                    <div className="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                    </div>
                                                    <input
                                                        type="text"
                                                        id="name"
                                                        name="name"
                                                        value={data.name}
                                                        onChange={(e) => setData('name', e.target.value)}
                                                        required
                                                        className="w-full pl-10 pr-4 py-2.5 sm:py-3 text-sm text-gray-900 bg-gray-50/70 hover:bg-gray-50 focus:bg-white border border-gray-200 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 transition-all duration-200"
                                                        placeholder="Enter your name"
                                                    />
                                                </div>
                                                {errors.name && <p className="mt-1.5 text-xs text-red-500">{errors.name}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="email" className="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
                                                    Email Address
                                                </label>
                                                <div className="relative">
                                                    <div className="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.75} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                    <input
                                                        type="email"
                                                        id="email"
                                                        name="email"
                                                        value={data.email}
                                                        onChange={(e) => setData('email', e.target.value)}
                                                        required
                                                        className="w-full pl-10 pr-4 py-2.5 sm:py-3 text-sm text-gray-900 bg-gray-50/70 hover:bg-gray-50 focus:bg-white border border-gray-200 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 transition-all duration-200"
                                                        placeholder="example@gmail.com"
                                                    />
                                                </div>
                                                {errors.email && <p className="mt-1.5 text-xs text-red-500">{errors.email}</p>}
                                            </div>
                                        </div>

                                        <div>
                                            <label htmlFor="message" className="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
                                                Message
                                            </label>
                                            <textarea
                                                id="message"
                                                name="message"
                                                value={data.message}
                                                onChange={(e) => setData('message', e.target.value)}
                                                required
                                                rows="5"
                                                className="w-full px-4 py-3 text-sm text-gray-900 bg-gray-50/70 hover:bg-gray-50 focus:bg-white border border-gray-200 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 transition-all duration-200 resize-none leading-relaxed"
                                                placeholder="Write your message here..."
                                            />
                                            {errors.message && <p className="mt-1.5 text-xs text-red-500">{errors.message}</p>}
                                        </div>

                                        <div className="pt-1">
                                            <button
                                                type="submit"
                                                disabled={processing}
                                                className={`w-full inline-flex items-center justify-center gap-2 py-3 sm:py-3.5 px-6 text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 active:scale-[0.99] rounded-xl shadow-[0_4px_14px_rgba(244,63,94,0.28)] hover:shadow-[0_6px_20px_rgba(244,63,94,0.38)] focus:outline-none focus:ring-4 focus:ring-rose-500/20 transition-all duration-200 ${
                                                    processing ? 'opacity-75 cursor-not-allowed' : ''
                                                }`}
                                            >
                                                {processing ? (
                                                    <>
                                                        <svg className="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                                        </svg>
                                                        Sending...
                                                    </>
                                                ) : (
                                                    <>
                                                        <span>Send Message</span>
                                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                        </svg>
                                                    </>
                                                )}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </>
    );
}

Contact.layout = (page) => <PublicLayout children={page} />;
