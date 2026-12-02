import { useForm } from '@inertiajs/react';
import { useRef } from 'react';
import {
    AdminPage,
    DeleteButton,
    Field,
    panel,
    SaveButton,
} from '@/components/business/admin';
import type { GalleryItem } from '@/types/business';

function PhotoForm({ item }: { item?: GalleryItem }) {
    const file = useRef<HTMLInputElement>(null);
    const form = useForm({
        image: null as File | null,
        title: item?.title ?? '',
        category: item?.category ?? '',
        caption: item?.caption ?? '',
        sort_order: String(item?.sort_order ?? 0),
        is_published: item?.is_published ?? false,
    });
    const href = '/admin/gallery' + (item ? '/' + item.id : '');
    return (
        <form
            className={panel}
            onSubmit={(event) => {
                event.preventDefault();
                if (item) form.put(href, { preserveScroll: true });
                else
                    form.post(href, {
                        preserveScroll: true,
                        onSuccess: () => {
                            form.reset();
                            if (file.current) file.current.value = '';
                        },
                    });
            }}
        >
            {item ? (
                item.image_url && (
                    <img
                        src={item.image_url}
                        alt={item.title}
                        className="aspect-video w-full rounded-md object-cover"
                        loading="lazy"
                    />
                )
            ) : (
                <>
                    <h2 className="text-lg font-bold">Upload photo</h2>
                    <Field
                        name="Photo (JPG, PNG or WebP, up to 10 MB; large photos are resized automatically)"
                        error={form.errors.image}
                    >
                        <input
                            ref={file}
                            type="file"
                            required
                            accept="image/jpeg,image/png,image/webp"
                            onChange={(event) =>
                                form.setData(
                                    'image',
                                    event.target.files?.[0] ?? null,
                                )
                            }
                        />
                    </Field>
                </>
            )}
            <Field name="Title" error={form.errors.title}>
                <input
                    required
                    maxLength={120}
                    value={form.data.title}
                    onChange={(event) =>
                        form.setData('title', event.target.value)
                    }
                />
            </Field>
            <Field name="Category" error={form.errors.category}>
                <input
                    maxLength={60}
                    value={form.data.category}
                    onChange={(event) =>
                        form.setData('category', event.target.value)
                    }
                />
            </Field>
            <Field name="Caption" error={form.errors.caption}>
                <textarea
                    rows={2}
                    maxLength={300}
                    value={form.data.caption}
                    onChange={(event) =>
                        form.setData('caption', event.target.value)
                    }
                />
            </Field>
            <Field name="Sort order" error={form.errors.sort_order}>
                <input
                    type="number"
                    required
                    min={0}
                    max={9999}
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
            <div className="flex items-center gap-2">
                <SaveButton
                    busy={form.processing}
                    label={item ? 'Save' : 'Upload'}
                />
                {item && <DeleteButton href={href} label={item.title} />}
            </div>
        </form>
    );
}

export default function Gallery({ items }: { items: GalleryItem[] }) {
    return (
        <AdminPage title="Gallery">
            <PhotoForm />
            <div className="mt-6 grid gap-4 sm:grid-cols-2">
                {items.map((item) => (
                    <PhotoForm key={item.id} item={item} />
                ))}
            </div>
        </AdminPage>
    );
}
