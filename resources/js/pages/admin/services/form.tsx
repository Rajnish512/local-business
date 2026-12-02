import { useForm } from '@inertiajs/react';
import {
    AdminLink,
    AdminPage,
    Field,
    panel,
    SaveButton,
} from '@/components/business/admin';
import type { Service } from '@/types/business';

export default function ServiceForm({
    service,
    icons,
}: {
    service: Service | null;
    icons: string[];
}) {
    const form = useForm({
        title: service?.title ?? '',
        slug: service?.slug ?? '',
        summary: service?.summary ?? '',
        body: service?.body ?? '',
        icon: service?.icon ?? icons[0],
        price_from: service?.price_from ?? '',
        is_featured: service?.is_featured ?? false,
        is_published: service?.is_published ?? false,
        sort_order: String(service?.sort_order ?? 0),
    });
    return (
        <AdminPage
            title={service ? 'Edit service' : 'Add service'}
            action={
                <AdminLink href="/admin/services">Back to services</AdminLink>
            }
        >
            <form
                className={panel}
                onSubmit={(event) => {
                    event.preventDefault();
                    if (service) form.put('/admin/services/' + service.slug);
                    else form.post('/admin/services');
                }}
            >
                {(
                    [
                        ['title', 'Title', 120],
                        [
                            'slug',
                            'URL slug (generated from title when blank)',
                            140,
                        ],
                        ['price_from', 'Price label', 60],
                    ] as const
                ).map(([name, label, max]) => (
                    <Field key={name} name={label} error={form.errors[name]}>
                        <input
                            required={name === 'title'}
                            maxLength={max}
                            value={form.data[name]}
                            onChange={(event) =>
                                form.setData(name, event.target.value)
                            }
                        />
                    </Field>
                ))}
                <Field name="Summary" error={form.errors.summary}>
                    <textarea
                        required
                        rows={3}
                        maxLength={300}
                        value={form.data.summary}
                        onChange={(event) =>
                            form.setData('summary', event.target.value)
                        }
                    />
                </Field>
                <Field name="Description" error={form.errors.body}>
                    <textarea
                        rows={6}
                        maxLength={10000}
                        value={form.data.body}
                        onChange={(event) =>
                            form.setData('body', event.target.value)
                        }
                    />
                </Field>
                <Field name="Icon" error={form.errors.icon}>
                    <select
                        value={form.data.icon}
                        onChange={(event) =>
                            form.setData('icon', event.target.value)
                        }
                    >
                        {icons.map((icon) => (
                            <option key={icon}>{icon}</option>
                        ))}
                    </select>
                </Field>
                <Field name="Sort order" error={form.errors.sort_order}>
                    <input
                        type="number"
                        min={0}
                        max={9999}
                        required
                        value={form.data.sort_order}
                        onChange={(event) =>
                            form.setData('sort_order', event.target.value)
                        }
                    />
                </Field>
                {(
                    [
                        ['is_published', 'Published'],
                        ['is_featured', 'Featured'],
                    ] as const
                ).map(([name, label]) => (
                    <label className="flex items-center gap-2" key={name}>
                        <input
                            type="checkbox"
                            checked={form.data[name]}
                            onChange={(event) =>
                                form.setData(name, event.target.checked)
                            }
                        />
                        {label}
                    </label>
                ))}
                <SaveButton busy={form.processing} />
            </form>
        </AdminPage>
    );
}
