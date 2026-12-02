import { Link } from '@inertiajs/react';
import { AdminLink, AdminList, AdminPage } from '@/components/business/admin';
import type { Enquiry } from '@/types/business';

export default function Enquiries({
    enquiries,
    filter,
}: {
    enquiries: {
        data: Enquiry[];
        prev_page_url: string | null;
        next_page_url: string | null;
        current_page: number;
        last_page: number;
    };
    filter: string;
}) {
    return (
        <AdminPage title="Enquiries">
            <div className="mb-4 flex gap-4 text-sm">
                {[
                    ['All', '/admin/enquiries', 'all'],
                    ['Unread', '/admin/enquiries?filter=unread', 'unread'],
                ].map(([label, href, key]) => (
                    <Link
                        key={key}
                        href={href}
                        aria-current={filter === key ? 'page' : undefined}
                        className={
                            filter === key
                                ? 'font-bold underline'
                                : 'hover:underline'
                        }
                    >
                        {label}
                    </Link>
                ))}
            </div>
            {enquiries.data.length ? (
                <AdminList>
                    {enquiries.data.map((item) => (
                        <li key={item.id}>
                            <Link
                                className="block p-4 hover:bg-muted"
                                href={'/admin/enquiries/' + item.id}
                            >
                                <span
                                    className={
                                        item.read_at
                                            ? 'font-medium'
                                            : 'font-bold'
                                    }
                                >
                                    {item.name}
                                    {!item.read_at && ' · Unread'}
                                </span>
                                <p className="mt-1 truncate text-sm text-muted-foreground">
                                    {item.service?.title || 'General enquiry'} ·{' '}
                                    {item.message}
                                </p>
                            </Link>
                        </li>
                    ))}
                </AdminList>
            ) : (
                <p>
                    {filter === 'unread'
                        ? 'No unread enquiries.'
                        : 'No enquiries yet.'}
                </p>
            )}
            {enquiries.last_page > 1 && (
                <nav
                    className="mt-4 flex flex-wrap items-center gap-3"
                    aria-label="Enquiry pages"
                >
                    {enquiries.prev_page_url && (
                        <AdminLink href={enquiries.prev_page_url}>
                            Previous
                        </AdminLink>
                    )}
                    <span>
                        Page {enquiries.current_page} of {enquiries.last_page}
                    </span>
                    {enquiries.next_page_url && (
                        <AdminLink href={enquiries.next_page_url}>
                            Next
                        </AdminLink>
                    )}
                </nav>
            )}
        </AdminPage>
    );
}
