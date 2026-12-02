import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { PageIntro, ServiceGrid } from '@/components/business/public';
import type { Service } from '@/types/business';

export default function ServiceDetail({
    service,
    others,
}: {
    service: Service;
    others: Service[];
}) {
    return (
        <>
            <PageIntro title={service.title}>{service.summary}</PageIntro>
            <div className="site-wrap py-14">
                <div className="max-w-3xl">
                    {service.body && (
                        <p className="text-lg leading-relaxed whitespace-pre-line">
                            {service.body}
                        </p>
                    )}
                    {service.price_from && (
                        <p className="mt-5 font-bold">{service.price_from}</p>
                    )}
                    <Link
                        href={'/contact?service=' + service.id}
                        className="site-button mt-6"
                    >
                        Ask about this service <ArrowUpRight size={18} />
                    </Link>
                </div>
                {!!others.length && (
                    <section className="mt-16">
                        <h2 className="site-heading mb-6 text-4xl">
                            Other services
                        </h2>
                        <ServiceGrid services={others} />
                    </section>
                )}
            </div>
        </>
    );
}
