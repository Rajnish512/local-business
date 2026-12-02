import { Link, usePage } from '@inertiajs/react';
import { ArrowUpRight, MapPin } from 'lucide-react';
import {
    ContactStrip,
    GalleryGrid,
    Proof,
    Reviews,
    ServiceGrid,
} from '@/components/business/public';
import { BrandIcon } from '@/lib/brand-icons';
import type {
    Business,
    GalleryItem,
    Reason,
    Service,
    Stat,
    Testimonial,
} from '@/types/business';

export default function Home({
    services,
    testimonials,
    gallery,
    whyUs,
    stats,
}: {
    services: Service[];
    testimonials: Testimonial[];
    gallery: GalleryItem[];
    whyUs: Reason[];
    stats: Stat[];
}) {
    const { business } = usePage<{ business: Business }>().props;
    return (
        <>
            <section className="site-hero">
                <div className="site-wrap grid items-center gap-9 py-10 md:grid-cols-2 lg:gap-16 lg:py-20">
                    <div className="site-enter">
                        {business.service_area[0] && (
                            <p className="site-location mb-5 inline-flex items-center gap-2 rounded-full border px-3 py-2 text-xs font-bold tracking-wide sm:mb-6 sm:text-sm">
                                <MapPin size={17} aria-hidden="true" /> Serving{' '}
                                {business.service_area[0]} and nearby areas
                            </p>
                        )}
                        <h1 className="site-heading max-w-[13ch] text-[clamp(2.65rem,5.45vw,5.25rem)] text-pretty">
                            {business.tagline}
                        </h1>
                        <p className="mt-5 max-w-lg text-base leading-relaxed text-site-muted sm:mt-6 sm:text-lg">
                            {business.description}
                        </p>
                        <div className="mt-8 flex flex-wrap gap-3">
                            <Link href="/contact" className="site-button">
                                Request a quote <ArrowUpRight size={18} />
                            </Link>
                            <Link
                                href="/services"
                                className="site-button site-button-outline"
                            >
                                Explore services
                            </Link>
                        </div>
                    </div>
                    <div className="site-hero-media site-enter">
                        {business.hero_image ? (
                            <img
                                className="aspect-[6/5] w-full object-cover"
                                src={business.hero_image}
                                alt=""
                                fetchPriority="high"
                            />
                        ) : (
                            <div className="grid aspect-[6/5] place-items-center bg-site-deep text-white">
                                <BrandIcon
                                    name={business.logo_icon}
                                    className="size-24"
                                    aria-hidden="true"
                                />
                            </div>
                        )}
                    </div>
                </div>
            </section>
            <section className="site-wrap py-14 sm:py-20">
                <div className="site-section-heading mb-7 flex flex-wrap items-end justify-between gap-3">
                    <h2 className="site-heading text-4xl sm:text-5xl">
                        Our services
                    </h2>
                    <Link className="site-text-link" href="/services">
                        View all services <ArrowUpRight size={16} />
                    </Link>
                </div>
                <ServiceGrid services={services} />
            </section>
            <div className="site-wrap">
                <Proof stats={stats} whyUs={whyUs} />
            </div>
            <Reviews testimonials={testimonials} />
            {!!gallery.length && (
                <section className="site-wrap py-14">
                    <div className="site-section-heading mb-7 flex flex-wrap items-end justify-between gap-3">
                        <h2 className="site-heading text-4xl">Recent work</h2>
                        <Link className="site-text-link" href="/gallery">
                            View gallery <ArrowUpRight size={16} />
                        </Link>
                    </div>
                    <GalleryGrid items={gallery.slice(0, 3)} />
                </section>
            )}
            <ContactStrip />
        </>
    );
}
