import { usePage } from '@inertiajs/react';
import { PageIntro } from '@/components/business/public';
import type { Business } from '@/types/business';

export default function Legal({
    page,
    updated,
    text,
}: {
    page: 'privacy' | 'terms';
    updated: string;
    text: string;
}) {
    const { business } = usePage<{ business: Business }>().props;
    return (
        <>
            <PageIntro
                title={
                    page === 'privacy' ? 'Privacy policy' : 'Terms of service'
                }
            />
            <article className="site-wrap space-y-5 py-14">
                <p className="text-sm text-site-muted">
                    Last updated {updated}
                </p>
                <p className="max-w-3xl leading-relaxed whitespace-pre-line">
                    {text}
                </p>
                <p>
                    Questions for {business.legal_name || business.name}?{' '}
                    <a
                        className="site-text-link"
                        href={'mailto:' + business.email}
                    >
                        {business.email}
                    </a>
                </p>
            </article>
        </>
    );
}
