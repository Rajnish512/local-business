import { Link } from '@inertiajs/react';
import {
    AdminLink,
    AdminPage,
    DeleteButton,
} from '@/components/business/admin';
import { Button } from '@/components/ui/button';
import type { Enquiry } from '@/types/business';

export default function EnquiryDetail({ enquiry }: { enquiry: Enquiry }) {
    const href = '/admin/enquiries/' + enquiry.id;
    return (
        <AdminPage
            title={'Enquiry from ' + enquiry.name}
            action={
                <AdminLink href="/admin/enquiries">Back to enquiries</AdminLink>
            }
        >
            <article className="space-y-4 rounded-xl border bg-card p-5">
                <p className="text-sm text-muted-foreground">
                    {new Date(enquiry.created_at).toLocaleString()} ·{' '}
                    {enquiry.service?.title || 'General enquiry'}
                </p>
                <a className="block underline" href={'mailto:' + enquiry.email}>
                    {enquiry.email}
                </a>
                {enquiry.phone && (
                    <a
                        className="block underline"
                        href={'tel:' + enquiry.phone.replace(/[^0-9+]/g, '')}
                    >
                        {enquiry.phone}
                    </a>
                )}
                <p className="break-words whitespace-pre-wrap">
                    {enquiry.message}
                </p>
                <div className="flex flex-wrap gap-2">
                    <Button asChild variant="outline">
                        <Link
                            href={href + '/unread'}
                            method="patch"
                            as="button"
                        >
                            Mark unread
                        </Link>
                    </Button>
                    <DeleteButton href={href} label="this enquiry" />
                </div>
            </article>
        </AdminPage>
    );
}
