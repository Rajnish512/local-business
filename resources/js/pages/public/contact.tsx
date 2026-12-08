import { Link, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { PageIntro } from '@/components/business/public';
import type { Business, Service } from '@/types/business';

export default function Contact({
    services,
    selectedService,
}: {
    services: Pick<Service, 'id' | 'title'>[];
    selectedService: number | null;
}) {
    const { business, demo } = usePage<{ business: Business; demo: boolean }>()
        .props;
    const [sent, setSent] = useState(false);
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        service_id: services.some((service) => service.id === selectedService)
            ? String(selectedService)
            : '',
        message: '',
        consent: false,
        website: '',
    });
    const error = (name: keyof typeof form.data) =>
        form.errors[name] && (
            <p
                id={name + '-error'}
                className="text-sm font-medium text-red-700"
            >
                {form.errors[name]}
            </p>
        );

    return (
        <>
            <PageIntro title="Contact us">
                Ask a question or tell us about the work you need.
            </PageIntro>
            <div className="site-wrap grid gap-8 py-14 lg:grid-cols-[1.4fr_1fr]">
                <section className="site-card">
                    <h2 className="site-heading mb-6 text-3xl">
                        Send an enquiry
                    </h2>
                    <p role="status">
                        {sent &&
                            'Thanks for your enquiry. We’ll be in touch soon.'}
                    </p>
                    <form
                        className="site-form mt-3 space-y-4"
                        onSubmit={(event) => {
                            event.preventDefault();
                            setSent(false);
                            form.post('/contact', {
                                preserveScroll: true,
                                onSuccess: () => {
                                    form.reset();
                                    setSent(true);
                                },
                            });
                        }}
                    >
                        <div className="grid gap-4 sm:grid-cols-2">
                            {(['name', 'email', 'phone'] as const).map(
                                (name) => (
                                    <label key={name}>
                                        {name === 'phone'
                                            ? 'Phone (optional)'
                                            : name === 'email'
                                              ? 'Email'
                                              : 'Name'}
                                        <input
                                            name={name}
                                            type={
                                                name === 'email'
                                                    ? 'email'
                                                    : name === 'phone'
                                                      ? 'tel'
                                                      : 'text'
                                            }
                                            autoComplete={
                                                name === 'phone' ? 'tel' : name
                                            }
                                            required={name !== 'phone'}
                                            maxLength={
                                                name === 'email'
                                                    ? 255
                                                    : name === 'phone'
                                                      ? 30
                                                      : 100
                                            }
                                            value={form.data[name]}
                                            onChange={(event) =>
                                                form.setData(
                                                    name,
                                                    event.target.value,
                                                )
                                            }
                                            aria-describedby={
                                                form.errors[name]
                                                    ? name + '-error'
                                                    : undefined
                                            }
                                        />
                                        {error(name)}
                                    </label>
                                ),
                            )}
                            <label>
                                Service (optional)
                                <select
                                    value={form.data.service_id}
                                    onChange={(event) =>
                                        form.setData(
                                            'service_id',
                                            event.target.value,
                                        )
                                    }
                                >
                                    <option value="">Select a service</option>
                                    {services.map((service) => (
                                        <option
                                            key={service.id}
                                            value={service.id}
                                        >
                                            {service.title}
                                        </option>
                                    ))}
                                </select>
                                {error('service_id')}
                            </label>
                        </div>
                        <label>
                            Message
                            <textarea
                                rows={5}
                                required
                                minLength={10}
                                maxLength={2000}
                                value={form.data.message}
                                onChange={(event) =>
                                    form.setData('message', event.target.value)
                                }
                                aria-describedby={
                                    form.errors.message
                                        ? 'message-error'
                                        : undefined
                                }
                            />
                            {error('message')}
                        </label>
                        <div hidden>
                            <label>
                                Website
                                <input
                                    name="website"
                                    tabIndex={-1}
                                    autoComplete="off"
                                    value={form.data.website}
                                    onChange={(event) =>
                                        form.setData(
                                            'website',
                                            event.target.value,
                                        )
                                    }
                                />
                            </label>
                        </div>
                        <label className="flex! items-start gap-2">
                            <input
                                className="mt-1"
                                type="checkbox"
                                required
                                checked={form.data.consent}
                                onChange={(event) =>
                                    form.setData(
                                        'consent',
                                        event.target.checked,
                                    )
                                }
                                aria-describedby={
                                    form.errors.consent
                                        ? 'consent-error'
                                        : undefined
                                }
                            />{' '}
                            <span>
                                I agree to be contacted about this enquiry.{' '}
                                <Link className="underline" href="/privacy">
                                    Privacy policy
                                </Link>
                            </span>
                        </label>
                        {error('consent')}
                        {demo && (
                            <p className="text-sm opacity-80">
                                This is a demo site: please use made-up details.
                                Enquiries appear in the demo admin, which anyone
                                can open, and are deleted every night.
                            </p>
                        )}
                        <button
                            className="site-button"
                            disabled={form.processing}
                        >
                            {form.processing ? 'Sending…' : 'Send enquiry'}
                        </button>
                    </form>
                </section>
                <aside className="site-card self-start">
                    <h2 className="site-heading mb-5 text-3xl">
                        Contact details
                    </h2>
                    <div className="mb-6 flex flex-wrap gap-3">
                        <a className="site-button" href={business.phone_href}>
                            <Phone size={17} />
                            Call now
                        </a>
                        {business.whatsapp_href && (
                            <a
                                className="site-button site-button-outline"
                                href={business.whatsapp_href}
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <MessageCircle size={17} />
                                WhatsApp us
                            </a>
                        )}
                    </div>
                    <div className="flex flex-col items-start gap-3 text-sm">
                        <a
                            className="site-text-link"
                            href={business.phone_href}
                        >
                            <Phone size={17} />
                            {business.phone}
                        </a>
                        <a
                            className="site-text-link break-all"
                            href={'mailto:' + business.email}
                        >
                            <Mail size={17} />
                            {business.email}
                        </a>
                        {business.whatsapp_href && (
                            <a
                                className="site-text-link"
                                href={business.whatsapp_href}
                            >
                                <MessageCircle size={17} />
                                WhatsApp
                            </a>
                        )}
                        <a
                            className="site-text-link"
                            href={business.directions_url}
                        >
                            <MapPin size={17} />
                            {business.address_line}
                        </a>
                    </div>
                    <h3 className="mt-7 mb-3 font-bold">Opening hours</h3>
                    <dl className="space-y-1 text-sm">
                        {business.hours.map((hour) => (
                            <div
                                key={hour.day}
                                className="flex justify-between gap-3"
                            >
                                <dt>{hour.day}</dt>
                                <dd>
                                    {hour.open && hour.close
                                        ? hour.open + ' – ' + hour.close
                                        : 'Closed'}
                                </dd>
                            </div>
                        ))}
                    </dl>
                    {business.hours_note && (
                        <p className="mt-3 text-sm">{business.hours_note}</p>
                    )}
                    {!!business.service_area.length && (
                        <>
                            <h3 className="mt-7 mb-2 font-bold">
                                Service area
                            </h3>
                            <p className="text-sm">
                                {business.service_area.join(', ')}
                            </p>
                        </>
                    )}
                    {business.map_embed_url ? (
                        <iframe
                            className="mt-5 aspect-video w-full rounded-lg border-0"
                            title={'Map for ' + business.name}
                            src={business.map_embed_url}
                            loading="lazy"
                            referrerPolicy="no-referrer-when-downgrade"
                        />
                    ) : (
                        <a
                            href={business.directions_url}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="mt-5 grid aspect-video w-full place-items-center rounded-lg border border-dashed border-site-line-strong bg-site-raise p-4 text-center text-sm font-semibold"
                        >
                            <span className="flex flex-col items-center gap-2">
                                <MapPin size={22} />
                                Open in Google Maps for directions
                            </span>
                        </a>
                    )}
                </aside>
            </div>
        </>
    );
}
