import {
    ContactStrip,
    GalleryGrid,
    PageIntro,
} from '@/components/business/public';
import type { GalleryItem } from '@/types/business';

export default function Gallery({ items }: { items: GalleryItem[] }) {
    return (
        <>
            <PageIntro title="Gallery">
                See examples of our recent work.
            </PageIntro>
            <section className="site-wrap py-14">
                {items.length ? (
                    <GalleryGrid items={items} />
                ) : (
                    <p>Check back for photos of our work.</p>
                )}
            </section>
            <ContactStrip />
        </>
    );
}
