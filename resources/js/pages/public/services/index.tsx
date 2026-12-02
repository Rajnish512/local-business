import {
    ContactStrip,
    PageIntro,
    ServiceGrid,
} from '@/components/business/public';
import type { Service } from '@/types/business';

export default function Services({ services }: { services: Service[] }) {
    return (
        <>
            <PageIntro title="Services">
                Explore what we do or get in touch to talk through your project.
            </PageIntro>
            <section className="site-wrap py-14">
                <ServiceGrid services={services} />
            </section>
            <ContactStrip />
        </>
    );
}
