import { Head, Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useFlashToast } from '@/hooks/use-flash-toast';

const links = [
    ['Overview', '/admin'],
    ['Enquiries', '/admin/enquiries'],
    ['Services', '/admin/services'],
    ['Testimonials', '/admin/testimonials'],
    ['Gallery', '/admin/gallery'],
    ['Business settings', '/admin/settings'],
];

export default function AdminLayout({ children }: { children: ReactNode }) {
    const { url, props } = usePage<{ name: string; unreadEnquiries: number }>();
    const path = url.split('?')[0];
    useFlashToast();
    return (
        <div className="min-h-screen bg-muted/40">
            <Head>
                <meta head-key="robots" name="robots" content="noindex" />
            </Head>
            <div className="mx-auto grid max-w-7xl gap-6 p-4 md:grid-cols-[14rem_minmax(0,1fr)] md:p-8">
                <aside className="space-y-4 rounded-xl border bg-card p-4 md:sticky md:top-8 md:self-start">
                    <p className="font-bold">{props.name}</p>
                    <nav
                        aria-label="Admin navigation"
                        className="flex flex-wrap gap-1 md:flex-col"
                    >
                        {links.map(([label, href]) => {
                            const active =
                                path === href ||
                                (href !== '/admin' &&
                                    path.startsWith(href + '/'));
                            return (
                                <Link
                                    key={href}
                                    href={href}
                                    aria-current={active ? 'page' : undefined}
                                    className={
                                        'rounded-md px-3 py-2 text-sm hover:bg-muted ' +
                                        (active ? 'bg-muted font-bold' : '')
                                    }
                                >
                                    {label}
                                    {href === '/admin/enquiries' &&
                                        props.unreadEnquiries > 0 &&
                                        ' (' + props.unreadEnquiries + ')'}
                                </Link>
                            );
                        })}
                    </nav>
                    <div className="flex flex-wrap gap-x-3 gap-y-1 border-t pt-3 text-sm">
                        <Link href="/" className="underline">
                            View site
                        </Link>
                        <Link href="/settings/profile" className="underline">
                            Account
                        </Link>
                        <Link
                            href="/logout"
                            as="button"
                            method="post"
                            className="underline"
                        >
                            Log out
                        </Link>
                    </div>
                </aside>
                <main className="min-w-0">{children}</main>
            </div>
        </div>
    );
}
