import { Link } from '@inertiajs/react';
import { AdminList, AdminPage } from '@/components/business/admin';
import type { Enquiry } from '@/types/business';

const destinations = {
    unread: '/admin/enquiries?filter=unread',
    enquiries: '/admin/enquiries',
    services: '/admin/services',
    testimonials: '/admin/testimonials',
    gallery: '/admin/gallery',
};

export default function Dashboard({
    counts,
    recent,
    mailDelivers,
}: {
    counts: Record<keyof typeof destinations, number>;
    recent: Enquiry[];
    mailDelivers: boolean;
}) {
    return (
        <AdminPage title="Overview">
            {!mailDelivers && (
                <p
                    role="status"
                    className="mb-6 rounded-xl border border-amber-400 bg-amber-50 p-4 text-sm text-amber-900 dark:bg-amber-950 dark:text-amber-100"
                >
                    Enquiry emails are not being sent yet. New enquiries still
                    appear here. To get them by email, set{' '}
                    <code>MAIL_MAILER=smtp</code> and your mailbox details in{' '}
                    <code>.env</code> (see the example in{' '}
                    <code>.env.example</code>).
                </p>
            )}
            <div className="mb-8 grid grid-cols-2 gap-3 lg:grid-cols-5">
                {(
                    Object.keys(destinations) as (keyof typeof destinations)[]
                ).map((key) => (
                    <Link
                        key={key}
                        href={destinations[key]}
                        className="rounded-xl border bg-card p-4 hover:border-primary"
                    >
                        <span className="block text-sm capitalize">{key}</span>
                        <strong className="text-3xl">{counts[key]}</strong>
                    </Link>
                ))}
            </div>
            <h2 className="mb-3 text-xl font-bold">Recent enquiries</h2>
            {recent.length ? (
                <AdminList>
                    {recent.map((item) => (
                        <li key={item.id}>
                            <Link
                                className="flex flex-wrap justify-between gap-3 p-4 hover:bg-muted"
                                href={'/admin/enquiries/' + item.id}
                            >
                                <span
                                    className={item.read_at ? '' : 'font-bold'}
                                >
                                    {item.name}
                                </span>
                                <span>
                                    {item.service?.title || 'General enquiry'}
                                </span>
                            </Link>
                        </li>
                    ))}
                </AdminList>
            ) : (
                <p>No enquiries yet.</p>
            )}
        </AdminPage>
    );
}
