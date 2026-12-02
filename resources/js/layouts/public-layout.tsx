import { Head, Link, usePage } from '@inertiajs/react';
import { Menu, MessageCircle, Moon, Phone, Sun, X } from 'lucide-react';
import { useEffect, useRef } from 'react';
import type { ReactNode } from 'react';
import { useAppearance } from '@/hooks/use-appearance';
import { BrandIcon } from '@/lib/brand-icons';
import type { Business, SeoData } from '@/types/business';

const links = [
    ['Home', '/'],
    ['Services', '/services'],
    ['About', '/about'],
    ['Gallery', '/gallery'],
    ['Contact', '/contact'],
];

export default function PublicLayout({ children }: { children: ReactNode }) {
    const {
        url,
        props: { business, seo },
    } = usePage<{ business: Business; seo: SeoData }>();
    const path = url.split('?')[0];
    const menu = useRef<HTMLDetailsElement>(null);
    const { resolvedAppearance, updateAppearance } = useAppearance();

    useEffect(() => {
        if (menu.current) menu.current.open = false;
    }, [url]);

    const nav = links.map(([label, href]) => {
        const active =
            path === href || (href !== '/' && path.startsWith(href + '/'));
        return (
            <Link
                key={href}
                href={href}
                aria-current={active ? 'page' : undefined}
                className="site-nav-link"
                onClick={() => {
                    if (menu.current) menu.current.open = false;
                }}
            >
                {label}
            </Link>
        );
    });

    return (
        <div className="business-site">
            <Head>
                <title>{seo.title}</title>
                <meta
                    head-key="description"
                    name="description"
                    content={seo.description}
                />
                <link
                    head-key="canonical"
                    rel="canonical"
                    href={seo.canonical}
                />
                <meta
                    head-key="og:site_name"
                    property="og:site_name"
                    content={business.name}
                />
                <meta
                    head-key="og:title"
                    property="og:title"
                    content={seo.title}
                />
                <meta
                    head-key="og:description"
                    property="og:description"
                    content={seo.description}
                />
                <meta
                    head-key="og:url"
                    property="og:url"
                    content={seo.canonical}
                />
                <meta
                    head-key="og:type"
                    property="og:type"
                    content={seo.type}
                />
                {seo.image && (
                    <meta
                        head-key="og:image"
                        property="og:image"
                        content={seo.image}
                    />
                )}
                <meta
                    head-key="twitter:card"
                    name="twitter:card"
                    content={seo.image ? 'summary_large_image' : 'summary'}
                />
            </Head>
            <a
                className="site-skip sr-only focus:not-sr-only focus:block"
                href="#main"
            >
                Skip to content
            </a>
            <header className="site-header">
                <div className="site-wrap flex min-h-20 items-center justify-between gap-4">
                    <Link
                        href="/"
                        className="flex items-center gap-3 text-base leading-tight font-bold sm:text-lg"
                    >
                        <span className="site-mark">
                            <BrandIcon
                                name={business.logo_icon}
                                size={21}
                                aria-hidden="true"
                            />
                        </span>
                        {business.name}
                    </Link>
                    <nav
                        aria-label="Main navigation"
                        className="hidden items-center gap-6 text-sm lg:flex"
                    >
                        {nav}
                    </nav>
                    <div className="flex shrink-0 items-center gap-2">
                        <button
                            type="button"
                            onClick={() =>
                                updateAppearance(
                                    resolvedAppearance === 'dark'
                                        ? 'light'
                                        : 'dark',
                                )
                            }
                            aria-label={
                                resolvedAppearance === 'dark'
                                    ? 'Switch to light mode'
                                    : 'Switch to dark mode'
                            }
                            title={
                                resolvedAppearance === 'dark'
                                    ? 'Light mode'
                                    : 'Dark mode'
                            }
                            className="grid size-10 cursor-pointer place-items-center rounded-full border border-site-line text-site-fg hover:bg-site-raise"
                        >
                            {resolvedAppearance === 'dark' ? (
                                <Sun size={18} aria-hidden="true" />
                            ) : (
                                <Moon size={18} aria-hidden="true" />
                            )}
                        </button>
                        <a
                            className="site-button hidden lg:inline-flex"
                            href={business.phone_href}
                        >
                            <Phone size={16} aria-hidden="true" />{' '}
                            {business.phone}
                        </a>
                        <details
                            ref={menu}
                            className="site-mobile-menu relative lg:hidden"
                            onKeyDown={(event) => {
                                if (
                                    event.key === 'Escape' &&
                                    event.currentTarget.open
                                ) {
                                    event.currentTarget.open = false;
                                    event.currentTarget
                                        .querySelector('summary')
                                        ?.focus();
                                }
                            }}
                        >
                            <summary
                                aria-label="Navigation menu"
                                className="site-mark cursor-pointer list-none [&::-webkit-details-marker]:hidden"
                            >
                                <Menu
                                    className="site-menu-open"
                                    size={22}
                                    aria-hidden="true"
                                />
                                <X
                                    className="site-menu-close"
                                    size={22}
                                    aria-hidden="true"
                                />
                            </summary>
                            <nav
                                aria-label="Main navigation"
                                className="site-mobile-panel absolute right-0 mt-3 flex w-52 flex-col gap-1 rounded-2xl border border-site-line bg-site-surface p-2 shadow-xl"
                            >
                                {nav}
                                <a
                                    className="site-nav-link"
                                    href={business.phone_href}
                                >
                                    Call {business.phone}
                                </a>
                            </nav>
                        </details>
                    </div>
                </div>
            </header>
            <main id="main" tabIndex={-1}>
                {children}
            </main>
            <footer className="site-footer pt-12 pb-28 text-[#e5eee7] lg:pb-12">
                <div className="site-wrap grid gap-8 sm:grid-cols-3">
                    <div>
                        <Link className="text-lg font-bold text-white" href="/">
                            {business.name}
                        </Link>
                        <p className="mt-3 text-sm leading-relaxed">
                            {business.tagline}
                        </p>
                    </div>
                    <div className="space-y-2 text-sm">
                        <a
                            className="block hover:underline"
                            href={business.phone_href}
                        >
                            {business.phone}
                        </a>
                        <a
                            className="block break-words hover:underline"
                            href={'mailto:' + business.email}
                        >
                            {business.email}
                        </a>
                        <a
                            className="block hover:underline"
                            href={business.directions_url}
                        >
                            {business.address_line}
                        </a>
                    </div>
                    <div className="flex flex-wrap content-start gap-x-4 gap-y-2 text-sm">
                        <Link href="/privacy">Privacy</Link>
                        <Link href="/terms">Terms</Link>
                        {Object.entries(business.socials).map(([key, href]) => (
                            <a
                                key={key}
                                href={href}
                                className="capitalize hover:underline"
                            >
                                {key}
                            </a>
                        ))}
                    </div>
                </div>
                <p className="site-wrap mt-8 border-t border-white/20 pt-5 text-xs">
                    © {new Date().getFullYear()}{' '}
                    {business.legal_name || business.name}
                </p>
            </footer>
            {/* Phones and tablets: call and WhatsApp always one tap away. */}
            <nav
                aria-label="Quick contact"
                className="fixed inset-x-0 bottom-0 z-40 border-t border-site-line bg-site-bg/95 px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] backdrop-blur lg:hidden"
            >
                <div
                    className={
                        'mx-auto grid max-w-md gap-2 ' +
                        (business.whatsapp_href ? 'grid-cols-2' : 'grid-cols-1')
                    }
                >
                    <a
                        className="site-button w-full"
                        href={business.phone_href}
                    >
                        <Phone size={17} aria-hidden="true" />
                        Call
                    </a>
                    {business.whatsapp_href && (
                        <a
                            className="site-button site-button-outline w-full"
                            href={business.whatsapp_href}
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <MessageCircle size={17} aria-hidden="true" />
                            WhatsApp
                        </a>
                    )}
                </div>
            </nav>
        </div>
    );
}
