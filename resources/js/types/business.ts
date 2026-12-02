export type Business = {
    name: string;
    tagline: string;
    description: string;
    phone: string;
    phone_href: string;
    whatsapp_href: string | null;
    email: string;
    address_line: string;
    directions_url: string;
    map_embed_url: string | null;
    hours: { day: string; open: string; close: string }[];
    hours_note: string | null;
    service_area: string[];
    socials: Record<string, string>;
    founded_year: number | null;
    legal_name: string;
    hero_image: string | null;
    logo_icon: string;
};
export type SeoData = {
    title: string;
    description: string;
    canonical: string;
    image: string | null;
    type: string;
};
export type Service = {
    id: number;
    title: string;
    slug: string;
    summary: string;
    body?: string | null;
    icon: string;
    price_from: string | null;
    is_featured: boolean;
    is_published: boolean;
    sort_order: number;
};
export type Testimonial = {
    id: number;
    name: string;
    location: string | null;
    quote: string;
    rating: number;
    is_published: boolean;
    sort_order: number;
};
export type GalleryItem = {
    id: number;
    title: string;
    caption: string | null;
    category: string | null;
    image_url: string;
    is_published: boolean;
    sort_order: number;
};
export type Enquiry = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    message: string;
    read_at: string | null;
    created_at: string;
    service: { id: number; title: string } | null;
};
export type Reason = { title: string; text: string; icon: string };
export type Stat = { label: string; value: string };
