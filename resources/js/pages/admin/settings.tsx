import { useForm } from '@inertiajs/react';
import { useState } from 'react';
import {
    AdminPage,
    Field,
    panel,
    SaveButton,
} from '@/components/business/admin';
import { BrandIcon } from '@/lib/brand-icons';
import type { Reason, Stat } from '@/types/business';

const groups = [
    [
        'Brand and content',
        [
            ['name', 'Business name'],
            ['tagline', 'Tagline'],
            ['description', 'Short description'],
            ['about', 'About the business'],
            ['hero_image', 'Hero image path under /images or /media'],
            ['schema_type', 'Schema.org business type'],
            ['founded_year', 'Year founded'],
            ['price_range', 'Price range'],
        ],
    ],
    [
        'Contact details',
        [
            ['phone', 'Phone'],
            ['email', 'Email'],
            ['whatsapp', 'WhatsApp number with country code'],
            ['whatsapp_message', 'WhatsApp message'],
            ['map_embed_url', 'Google Maps embed URL'],
            ['hours_note', 'Hours note'],
        ],
    ],
    [
        'Legal pages',
        [
            ['legal_name', 'Legal business name'],
            ['legal_updated', 'Last updated'],
            ['privacy_text', 'Privacy policy'],
            ['terms_text', 'Terms of service'],
        ],
    ],
] as const;
type TextKey = (typeof groups)[number][1][number][0];
const addressKeys = [
    ['street', 'Street'],
    ['city', 'City'],
    ['region', 'State or region'],
    ['postcode', 'Postal code'],
    ['country', 'Country code'],
] as const;
const socialKeys = [
    'facebook',
    'instagram',
    'google',
    'x',
    'linkedin',
    'youtube',
] as const;
type Settings = Record<TextKey, string | null> & {
    address: Record<(typeof addressKeys)[number][0], string | null>;
    hours: { day: string; open: string; close: string }[];
    service_area: string[];
    colors: { primary: string; accent: string };
    socials: Partial<Record<(typeof socialKeys)[number], string>>;
    stats: Stat[];
    why_us: Reason[];
    logo_icon: string;
};

export default function SettingsPage({
    settings,
    logoIcons,
}: {
    settings: Settings;
    logoIcons: string[];
}) {
    const form = useForm({
        ...settings,
        service_area: settings.service_area.join('\n'),
    });
    const [saved, setSaved] = useState(false);
    const errors: Partial<Record<string, string>> = form.errors;
    const setHour = (index: number, key: 'open' | 'close', value: string) => {
        form.setData(
            'hours',
            form.data.hours.map((hour, i) =>
                i === index ? { ...hour, [key]: value } : hour,
            ),
        );
    };
    const updateStat = (index: number, key: keyof Stat, value: string) =>
        form.setData(
            'stats',
            form.data.stats.map((stat, i) =>
                i === index ? { ...stat, [key]: value } : stat,
            ),
        );
    const updateReason = (index: number, key: keyof Reason, value: string) =>
        form.setData(
            'why_us',
            form.data.why_us.map((reason, i) =>
                i === index ? { ...reason, [key]: value } : reason,
            ),
        );

    return (
        <AdminPage title="Business settings">
            <form
                className="space-y-5"
                onSubmit={(event) => {
                    event.preventDefault();
                    setSaved(false);
                    form.transform((data) => ({
                        ...data,
                        service_area: data.service_area
                            .split('\n')
                            .map((item) => item.trim())
                            .filter(Boolean),
                    }));
                    form.put('/admin/settings', {
                        preserveScroll: true,
                        onSuccess: () => setSaved(true),
                    });
                }}
            >
                <p role="status">{saved && 'Business settings saved.'}</p>
                {Object.keys(errors).length > 0 && (
                    <div
                        role="alert"
                        className="rounded-md border border-destructive p-4 text-destructive"
                    >
                        <p className="font-bold">Please correct these fields</p>
                        <ul className="list-disc pl-5">
                            {Object.entries(errors).map(([key, detail]) => (
                                <li key={key}>{detail}</li>
                            ))}
                        </ul>
                    </div>
                )}
                {groups.map(([title, fields]) => (
                    <section key={title} className={panel}>
                        <h2 className="text-xl font-bold">{title}</h2>
                        <div className="grid gap-4 sm:grid-cols-2">
                            {fields.map(([key, label]) => {
                                const multiline = [
                                    'about',
                                    'description',
                                    'privacy_text',
                                    'terms_text',
                                ].includes(key);
                                return (
                                    <div
                                        key={key}
                                        className={
                                            multiline ? 'sm:col-span-2' : ''
                                        }
                                    >
                                        <Field name={label} error={errors[key]}>
                                            {multiline ? (
                                                <textarea
                                                    rows={
                                                        key === 'description'
                                                            ? 2
                                                            : 4
                                                    }
                                                    value={form.data[key] ?? ''}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            key,
                                                            event.target.value,
                                                        )
                                                    }
                                                />
                                            ) : (
                                                <input
                                                    type={
                                                        key === 'email'
                                                            ? 'email'
                                                            : key ===
                                                                'legal_updated'
                                                              ? 'date'
                                                              : 'text'
                                                    }
                                                    value={form.data[key] ?? ''}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            key,
                                                            event.target.value,
                                                        )
                                                    }
                                                />
                                            )}
                                        </Field>
                                    </div>
                                );
                            })}
                        </div>
                    </section>
                ))}
                <section className={panel}>
                    <h2 className="text-xl font-bold">
                        Address and service area
                    </h2>
                    <div className="grid gap-4 sm:grid-cols-2">
                        {addressKeys.map(([key, label]) => (
                            <Field
                                key={key}
                                name={label}
                                error={errors['address.' + key]}
                            >
                                <input
                                    value={form.data.address[key] ?? ''}
                                    onChange={(event) =>
                                        form.setData('address', {
                                            ...form.data.address,
                                            [key]: event.target.value,
                                        })
                                    }
                                />
                            </Field>
                        ))}
                    </div>
                    <Field
                        name="Service area (one location per line)"
                        error={errors.service_area}
                    >
                        <textarea
                            rows={4}
                            value={form.data.service_area}
                            onChange={(event) =>
                                form.setData('service_area', event.target.value)
                            }
                        />
                    </Field>
                </section>
                <section className={panel}>
                    <h2 className="text-xl font-bold">Opening hours</h2>
                    <p className="text-sm text-muted-foreground">
                        Leave both times empty for closed days.
                    </p>
                    {form.data.hours.map((hour, index) => (
                        <fieldset
                            key={hour.day}
                            className="grid grid-cols-2 gap-3"
                        >
                            <legend className="mb-2 text-sm font-bold">
                                {hour.day}
                            </legend>
                            <Field
                                name="Opens"
                                error={errors['hours.' + index + '.open']}
                            >
                                <input
                                    type="time"
                                    value={hour.open}
                                    onChange={(event) =>
                                        setHour(
                                            index,
                                            'open',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                            <Field
                                name="Closes"
                                error={errors['hours.' + index + '.close']}
                            >
                                <input
                                    type="time"
                                    value={hour.close}
                                    onChange={(event) =>
                                        setHour(
                                            index,
                                            'close',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                        </fieldset>
                    ))}
                </section>
                <section className={panel}>
                    <h2 className="text-xl font-bold">
                        Brand colours and social links
                    </h2>
                    <div className="grid gap-4 sm:grid-cols-2">
                        <Field
                            name="Logo icon (header and favicon)"
                            error={errors.logo_icon}
                        >
                            <span className="flex items-center gap-3">
                                <span
                                    className="grid size-10 shrink-0 place-items-center rounded-full"
                                    style={{
                                        background: form.data.colors.primary,
                                        color: '#fff',
                                    }}
                                >
                                    <BrandIcon
                                        name={form.data.logo_icon}
                                        size={20}
                                        aria-hidden="true"
                                    />
                                </span>
                                <select
                                    className="min-w-0 flex-1"
                                    value={form.data.logo_icon}
                                    onChange={(event) =>
                                        form.setData(
                                            'logo_icon',
                                            event.target.value,
                                        )
                                    }
                                >
                                    {logoIcons.map((icon) => (
                                        <option key={icon} value={icon}>
                                            {icon.replace('-', ' ')}
                                        </option>
                                    ))}
                                </select>
                            </span>
                        </Field>
                        {(['primary', 'accent'] as const).map((key) => (
                            <Field
                                key={key}
                                name={
                                    key === 'primary'
                                        ? 'Primary colour'
                                        : 'Accent colour'
                                }
                            >
                                <input
                                    type="color"
                                    value={form.data.colors[key]}
                                    onChange={(event) =>
                                        form.setData('colors', {
                                            ...form.data.colors,
                                            [key]: event.target.value,
                                        })
                                    }
                                />
                            </Field>
                        ))}
                        {socialKeys.map((key) => (
                            <Field
                                key={key}
                                name={key[0].toUpperCase() + key.slice(1)}
                                error={errors['socials.' + key]}
                            >
                                <input
                                    type="url"
                                    value={form.data.socials[key] ?? ''}
                                    onChange={(event) =>
                                        form.setData('socials', {
                                            ...form.data.socials,
                                            [key]: event.target.value,
                                        })
                                    }
                                />
                            </Field>
                        ))}
                    </div>
                </section>
                <section className={panel}>
                    <h2 className="text-xl font-bold">Business highlights</h2>
                    {form.data.stats.map((stat, index) => (
                        <div
                            key={index}
                            className="grid items-end gap-3 sm:grid-cols-[1fr_1fr_auto]"
                        >
                            <Field name="Label">
                                <input
                                    value={stat.label}
                                    onChange={(event) =>
                                        updateStat(
                                            index,
                                            'label',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                            <Field name="Value">
                                <input
                                    value={stat.value}
                                    onChange={(event) =>
                                        updateStat(
                                            index,
                                            'value',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                            <button
                                type="button"
                                className="text-left underline"
                                onClick={() =>
                                    form.setData(
                                        'stats',
                                        form.data.stats.filter(
                                            (_, i) => i !== index,
                                        ),
                                    )
                                }
                            >
                                Remove
                            </button>
                        </div>
                    ))}
                    <button
                        type="button"
                        className="underline"
                        onClick={() =>
                            form.setData('stats', [
                                ...form.data.stats,
                                { label: '', value: '' },
                            ])
                        }
                    >
                        Add highlight
                    </button>
                </section>
                <section className={panel}>
                    <h2 className="text-xl font-bold">Why choose us</h2>
                    {form.data.why_us.map((reason, index) => (
                        <div key={index} className="space-y-2 border-b pb-4">
                            <Field name="Title">
                                <input
                                    value={reason.title}
                                    onChange={(event) =>
                                        updateReason(
                                            index,
                                            'title',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                            <Field name="Text">
                                <textarea
                                    rows={2}
                                    value={reason.text}
                                    onChange={(event) =>
                                        updateReason(
                                            index,
                                            'text',
                                            event.target.value,
                                        )
                                    }
                                />
                            </Field>
                            <Field name="Icon">
                                <select
                                    value={reason.icon}
                                    onChange={(event) =>
                                        updateReason(
                                            index,
                                            'icon',
                                            event.target.value,
                                        )
                                    }
                                >
                                    {[
                                        'badge-check',
                                        'clock',
                                        'shield-check',
                                        'thumbs-up',
                                    ].map((icon) => (
                                        <option key={icon}>{icon}</option>
                                    ))}
                                </select>
                            </Field>
                            <button
                                type="button"
                                className="underline"
                                onClick={() =>
                                    form.setData(
                                        'why_us',
                                        form.data.why_us.filter(
                                            (_, i) => i !== index,
                                        ),
                                    )
                                }
                            >
                                Remove
                            </button>
                        </div>
                    ))}
                    <button
                        type="button"
                        className="underline"
                        onClick={() =>
                            form.setData('why_us', [
                                ...form.data.why_us,
                                { title: '', text: '', icon: 'badge-check' },
                            ])
                        }
                    >
                        Add reason
                    </button>
                </section>
                <SaveButton
                    busy={form.processing}
                    label="Save business settings"
                />
            </form>
        </AdminPage>
    );
}
