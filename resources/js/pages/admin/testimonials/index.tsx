import {
    AdminLink,
    AdminList,
    AdminPage,
    DeleteButton,
} from '@/components/business/admin';
import type { Testimonial } from '@/types/business';

export default function Testimonials({
    testimonials,
}: {
    testimonials: Testimonial[];
}) {
    return (
        <AdminPage
            title="Testimonials"
            action={
                <AdminLink href="/admin/testimonials/create">
                    Add testimonial
                </AdminLink>
            }
        >
            {testimonials.length ? (
                <AdminList>
                    {testimonials.map((item) => {
                        const href = '/admin/testimonials/' + item.id;
                        return (
                            <li
                                key={item.id}
                                className="flex flex-wrap items-center justify-between gap-3 p-4"
                            >
                                <div>
                                    <p className="font-bold">
                                        {item.name} · {item.rating}/5
                                    </p>
                                    <p className="text-sm text-muted-foreground">
                                        {item.is_published
                                            ? 'Published'
                                            : 'Draft'}{' '}
                                        · Order {item.sort_order}
                                    </p>
                                </div>
                                <div className="flex items-center gap-2">
                                    <AdminLink href={href + '/edit'}>
                                        Edit
                                    </AdminLink>
                                    <DeleteButton
                                        href={href}
                                        label={item.name + '’s testimonial'}
                                    />
                                </div>
                            </li>
                        );
                    })}
                </AdminList>
            ) : (
                <p>No testimonials yet.</p>
            )}
        </AdminPage>
    );
}
