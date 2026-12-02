import {
    ContactStrip,
    PageIntro,
    Proof,
    Reviews,
} from '@/components/business/public';
import type { Reason, Stat, Testimonial } from '@/types/business';

export default function About({
    about,
    stats,
    whyUs,
    testimonials,
}: {
    about: string;
    stats: Stat[];
    whyUs: Reason[];
    testimonials: Testimonial[];
}) {
    return (
        <>
            <PageIntro title="About us" />
            <div className="site-wrap py-14">
                <p className="mb-10 max-w-3xl text-lg leading-relaxed whitespace-pre-line">
                    {about}
                </p>
                <Proof stats={stats} whyUs={whyUs} />
            </div>
            <Reviews testimonials={testimonials} />
            <ContactStrip />
        </>
    );
}
