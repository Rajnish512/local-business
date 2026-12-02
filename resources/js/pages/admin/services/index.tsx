import {
    AdminLink,
    AdminList,
    AdminPage,
    DeleteButton,
} from '@/components/business/admin';
import type { Service } from '@/types/business';

export default function Services({ services }: { services: Service[] }) {
    return (
        <AdminPage
            title="Services"
            action={
                <AdminLink href="/admin/services/create">Add service</AdminLink>
            }
        >
            {services.length ? (
                <AdminList>
                    {services.map((item) => {
                        const href = '/admin/services/' + item.slug;
                        return (
                            <li
                                key={item.id}
                                className="flex flex-wrap items-center justify-between gap-3 p-4"
                            >
                                <div>
                                    <p className="font-bold">{item.title}</p>
                                    <p className="text-sm text-muted-foreground">
                                        {item.is_published
                                            ? 'Published'
                                            : 'Draft'}
                                        {item.is_featured ? ' · Featured' : ''}{' '}
                                        · Order {item.sort_order}
                                    </p>
                                </div>
                                <div className="flex items-center gap-2">
                                    <AdminLink href={href + '/edit'}>
                                        Edit
                                    </AdminLink>
                                    <DeleteButton
                                        href={href}
                                        label={item.title}
                                    />
                                </div>
                            </li>
                        );
                    })}
                </AdminList>
            ) : (
                <p>No services yet.</p>
            )}
        </AdminPage>
    );
}
