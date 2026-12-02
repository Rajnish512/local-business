import { useForm } from '@inertiajs/react';
import {
    AdminLink,
    AdminPage,
    Field,
    panel,
    SaveButton,
} from '@/components/business/admin';
import type { Testimonial } from '@/types/business';

export default function TestimonialForm({
    testimonial,
}: {
    testimonial: Testimonial | null;
}) {
    const form = useForm({
        name: testimonial?.name ?? '',
        location: testimonial?.location ?? '',
        quote: testimonial?.quote ?? '',
        rating: String(testimonial?.rating ?? 5),
        is_published: testimonial?.is_published ?? false,
        sort_order: String(testimonial?.sort_order ?? 0),
    });
    return (
        <AdminPage
            title={testimonial ? 'Edit testimonial' : 'Add testimonial'}
            action={
                <AdminLink href="/admin/testimonials">
                    Back to testimonials
                </AdminLink>
            }
        >
            <form
                className={panel}
                onSubmit={(event) => {
                    event.preventDefault();
                    if (testimonial)
                        form.put('/admin/testimonials/' + testimonial.id);
                    else form.post('/admin/testimonials');
                }}
            >
                <Field name="Customer name" error={form.errors.name}>
                    <input
                        required
                        maxLength={100}
                        value={form.data.name}
                        onChange={(event) =>
                            form.setData('name', event.target.value)
                        }
                    />
                </Field>
                <Field name="Location" error={form.errors.location}>
                    <input
                        maxLength={100}
                        value={form.data.location}
                        onChange={(event) =>
                            form.setData('location', event.target.value)
                        }
                    />
                </Field>
                <Field name="Quote" error={form.errors.quote}>
                    <textarea
                        required
                        rows={5}
                        maxLength={1000}
                        value={form.data.quote}
                        onChange={(event) =>
                            form.setData('quote', event.target.value)
                        }
                    />
                </Field>
                <Field name="Rating" error={form.errors.rating}>
                    <select
                        value={form.data.rating}
                        onChange={(event) =>
                            form.setData('rating', event.target.value)
                        }
                    >
                        {[5, 4, 3, 2, 1].map((rating) => (
                            <option key={rating} value={rating}>
                                {rating} / 5
                            </option>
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
                <label className="flex items-center gap-2">
                    <input
                        type="checkbox"
                        checked={form.data.is_published}
                        onChange={(event) =>
                            form.setData('is_published', event.target.checked)
                        }
                    />
                    Published
                </label>
                <SaveButton busy={form.processing} />
            </form>
        </AdminPage>
    );
}
