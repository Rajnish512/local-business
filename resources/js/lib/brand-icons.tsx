import {
    BookOpen,
    Camera,
    Car,
    Coffee,
    Droplets,
    Dumbbell,
    Flame,
    Flower2,
    GraduationCap,
    Hammer,
    HeartPulse,
    House,
    Leaf,
    PaintRoller,
    PawPrint,
    Scissors,
    Smile,
    Sparkles,
    Stethoscope,
    Utensils,
    Wrench,
    Zap,
} from 'lucide-react';
import type { LucideIcon, LucideProps } from 'lucide-react';

// Keep in sync with ICONS in scripts/build-brand-icons.mjs (which draws the favicons).
export const brandIcons: Record<string, LucideIcon> = {
    droplets: Droplets,
    wrench: Wrench,
    flame: Flame,
    zap: Zap,
    hammer: Hammer,
    'paint-roller': PaintRoller,
    house: House,
    scissors: Scissors,
    sparkles: Sparkles,
    flower: Flower2,
    coffee: Coffee,
    utensils: Utensils,
    stethoscope: Stethoscope,
    'heart-pulse': HeartPulse,
    smile: Smile,
    'graduation-cap': GraduationCap,
    'book-open': BookOpen,
    car: Car,
    leaf: Leaf,
    'paw-print': PawPrint,
    dumbbell: Dumbbell,
    camera: Camera,
};

/** The business's chosen logo icon (Admin -> Business settings -> Logo icon). */
export function BrandIcon({ name, ...props }: { name: string } & LucideProps) {
    const Icon = brandIcons[name] ?? Droplets;

    return <Icon {...props} />;
}
