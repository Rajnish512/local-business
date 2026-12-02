import { Link, usePage } from '@inertiajs/react';
import {
    ArrowUpRight,
    BadgeCheck,
    Bath,
    BookOpen,
    Car,
    Clock,
    Coffee,
    Droplets,
    Flame,
    GraduationCap,
    Hammer,
    HeartPulse,
    House,
    Image,
    Leaf,
    Paintbrush,
    Phone,
    Scissors,
    ShieldCheck,
    ShowerHead,
    Sparkles,
    Star,
    Stethoscope,
    Thermometer,
    ThumbsUp,
    Utensils,
    Wrench,
    Zap,
} from 'lucide-react';
import type { ReactNode } from 'react';
import type {
    Business,
    GalleryItem,
    Reason,
    Service,
    Stat,
    Testimonial,
} from '@/types/business';

const icons = {
    zap: Zap,
    flame: Flame,
    bath: Bath,
    droplets: Droplets,
    wrench: Wrench,
    thermometer: Thermometer,
    'badge-check': BadgeCheck,
    clock: Clock,
    'shield-check': ShieldCheck,
    'thumbs-up': ThumbsUp,
    'shower-head': ShowerHead,
    hammer: Hammer,
    paintbrush: Paintbrush,
    scissors: Scissors,
    sparkles: Sparkles,
    coffee: Coffee,
    utensils: Utensils,
    'heart-pulse': HeartPulse,
    stethoscope: Stethoscope,
    'book-open': BookOpen,
    'graduation-cap': GraduationCap,
    car: Car,
    leaf: Leaf,
    home: House,
    phone: Phone,
    star: Star,
};

export function SiteIcon({ name }: { name: string }) {
    const Icon = icons[name as keyof typeof icons] ?? BadgeCheck;
    return (
        <span className="site-icon">
            <Icon size={23} aria-hidden="true" />
        </span>
    );
}

export function PageIntro({
    title,
    children,
}: {
    title: string;
    children?: ReactNode;
}) {
    return (
        <section className="site-hero py-14 sm:py-20">
            <div className="site-wrap site-enter">
                <h1 className="site-heading text-5xl sm:text-6xl">{title}</h1>
                {children && (
                    <p className="mt-5 max-w-2xl text-lg text-site-muted">
                        {children}
                    </p>
                )}
            </div>
        </section>
    );
}

export function ServiceGrid({ services }: { services: Service[] }) {
    if (!services.length)
        return <p>Contact us to ask what we can help with.</p>;
    return (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {services.map((service) => (
                <Link
                    key={service.id}
                    href={'/services/' + service.slug}
                    className="site-card site-service-card group flex flex-col items-start"
                >
                    <div className="flex w-full items-start justify-between">
                        <SiteIcon name={service.icon} />
                        <ArrowUpRight
                            aria-hidden="true"
                            className="site-service-arrow text-site-subtle group-hover:text-inherit"
                            size={20}
                        />
                    </div>
                    <h3 className="mt-5 text-xl font-bold">{service.title}</h3>
                    <p className="mt-2 mb-5 text-sm leading-relaxed text-site-muted">
                        {service.summary}
                    </p>
                    {service.price_from && (
                        <p className="mt-auto text-sm font-bold">
                            {service.price_from}
                        </p>
                    )}
                </Link>
            ))}
        </div>
    );
}

export function GalleryGrid({ items }: { items: GalleryItem[] }) {
    return (
        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {items.map((item) => (
                <figure
                    key={item.id}
                    className="site-gallery-card overflow-hidden rounded-2xl border border-site-line bg-site-surface"
                >
                    {item.image_url ? (
                        <img
                            className="site-gallery-image aspect-[4/3] w-full object-cover"
                            src={item.image_url}
                            alt={item.title}
                            loading="lazy"
                        />
                    ) : (
                        <div className="grid aspect-[4/3] place-items-center bg-site-soft">
                            <Image size={32} aria-hidden="true" />
                        </div>
                    )}
                    <figcaption className="p-5">
                        {item.category && (
                            <p className="mb-1 text-xs font-semibold tracking-widest uppercase">
                                {item.category}
                            </p>
                        )}
                        <h3 className="font-bold">{item.title}</h3>
                        {item.caption && (
                            <p className="mt-1 text-sm text-site-muted">
                                {item.caption}
                            </p>
                        )}
                    </figcaption>
                </figure>
            ))}
        </div>
    );
}

export function Proof({ stats, whyUs }: { stats: Stat[]; whyUs: Reason[] }) {
    return (
        <>
            {!!stats.length && (
                <dl className="grid gap-6 rounded-2xl border border-white/10 bg-site-deep p-8 text-white sm:grid-cols-3">
                    {stats.map((stat) => (
                        <div
                            key={stat.label}
                            className="flex flex-col-reverse gap-1"
                        >
                            <dt className="text-sm text-[#e5eee7]">
                                {stat.label}
                            </dt>
                            <dd className="site-heading text-4xl">
                                {stat.value}
                            </dd>
                        </div>
                    ))}
                </dl>
            )}
            {!!whyUs.length && (
                <section className="mt-12">
                    <h2 className="site-heading mb-6 text-4xl">
                        Why choose us
                    </h2>
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {whyUs.map((reason) => (
                            <div key={reason.title} className="site-card">
                                <SiteIcon name={reason.icon} />
                                <h3 className="mt-4 font-bold">
                                    {reason.title}
                                </h3>
                                <p className="mt-2 text-sm text-site-muted">
                                    {reason.text}
                                </p>
                            </div>
                        ))}
                    </div>
                </section>
            )}
        </>
    );
}

export function Reviews({ testimonials }: { testimonials: Testimonial[] }) {
    if (!testimonials.length) return null;
    return (
        <section className="site-wrap py-14">
            <h2 className="site-heading mb-6 text-4xl">What customers say</h2>
            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {testimonials.map((item) => (
                    <figure className="site-card" key={item.id}>
                        <div
                            className="flex gap-1"
                            role="img"
                            aria-label={item.rating + ' out of 5 stars'}
                        >
                            {Array.from({ length: item.rating }, (_, index) => (
                                <Star
                                    key={index}
                                    size={16}
                                    fill="currentColor"
                                    aria-hidden="true"
                                />
                            ))}
                        </div>
                        <blockquote className="my-4 leading-relaxed">
                            “{item.quote}”
                        </blockquote>
                        <figcaption className="text-sm font-bold">
                            {item.name}
                            {item.location && ' · ' + item.location}
                        </figcaption>
                    </figure>
                ))}
            </div>
        </section>
    );
}

export function ContactStrip() {
    const { business } = usePage<{ business: Business }>().props;
    return (
        <section className="bg-site-soft py-12">
            <div className="site-wrap flex flex-wrap items-center justify-between gap-5">
                <div>
                    <h2 className="site-heading text-4xl">How can we help?</h2>
                    <p className="mt-2 text-site-muted">
                        {business.hours_note ||
                            'Tell us what you need and we’ll get back to you.'}
                    </p>
                </div>
                <Link href="/contact" className="site-button">
                    Get in touch <ArrowUpRight size={18} />
                </Link>
            </div>
        </section>
    );
}
