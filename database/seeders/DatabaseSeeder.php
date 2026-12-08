<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\Business;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seeds a clearly fictional placeholder business. Replace the content from
 * the admin area (or edit this file) when rebranding for a real client.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Sample content is for local work and the public demo, never a real site.
        if (! app()->environment('local', 'testing') && ! config('business.demo')) {
            return;
        }

        // Keep an existing account and its password intact when reseeding.
        User::query()->firstOrCreate(
            ['email' => config()->string('business.admin_email')],
            [
                'name' => 'Site Admin',
                'password' => Hash::make(config()->string('business.admin_password')),
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );

        $services = [
            ['Emergency Repairs', 'zap', 'From $95 call-out', true, 'Burst pipe, no hot water or a leak through the ceiling? We answer 24/7 and aim to be with you within two hours.'],
            ['Boiler Servicing', 'flame', 'From $89', true, 'An annual service keeps your boiler safe, efficient and within warranty. Includes a written safety report.'],
            ['Bathroom Installation', 'bath', 'Free quote', true, 'From a new basin to a full refit, we plan, plumb and tile your bathroom with one fixed price.'],
            ['Leak Detection', 'droplets', 'From $120', false, 'Non-invasive leak finding with thermal imaging and pressure testing, so we only open up what we must.'],
            ['Drain Unblocking', 'wrench', 'From $75', false, 'Slow sinks, gurgling drains and blocked toilets cleared quickly, with a camera survey if needed.'],
            ['Water Heater Installation', 'thermometer', 'From $450', false, 'Supply and fit of tank and tankless water heaters, sized properly for your home and household.'],
        ];

        foreach ($services as $i => [$title, $icon, $price, $featured, $summary]) {
            Service::query()->firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'summary' => $summary,
                'body' => $summary."\n\nEvery job starts with a clear, fixed quote. We explain what we found, what we recommend and what it will cost before any work begins, and we tidy up properly when we are done.",
                'icon' => $icon,
                'price_from' => $price,
                'is_featured' => $featured,
                'is_published' => true,
                'sort_order' => ($i + 1) * 10,
            ]);
        }

        $testimonials = [
            ['Jamie R.', 'Riverbend', 'Arrived within the hour when our pipe burst on a Sunday. Calm, tidy and the price was exactly what they quoted.'],
            ['Priya S.', 'Oakfield', 'They fitted our new bathroom in four days and kept us updated the whole time. It looks fantastic.'],
            ['Tom & Alex', 'Millbrook', 'Honest advice about our old boiler: they serviced it rather than selling us a new one. We will be back.'],
            ['Morgan L.', 'Stonebridge', 'Booked online in the evening, fixed the next morning. Friendly, on time and they left no mess.'],
        ];

        foreach ($testimonials as $i => [$name, $location, $quote]) {
            Testimonial::query()->firstOrCreate(['name' => $name], [
                'location' => $location,
                'quote' => $quote,
                'rating' => 5,
                'is_published' => true,
                'sort_order' => ($i + 1) * 10,
            ]);
        }

        $gallery = [
            ['Modern bathroom refit', 'Bathrooms', 'Walk-in shower, wall-hung basin and underfloor heating.'],
            ['Boiler replacement', 'Heating', 'Compact combi boiler swap completed in a single day.'],
            ['Kitchen sink and tap', 'Kitchens', 'New undermount sink with a filtered water tap.'],
        ];

        foreach ($gallery as $i => [$title, $category, $caption]) {
            GalleryItem::query()->firstOrCreate(['title' => $title], [
                'category' => $category,
                'caption' => $caption,
                'image_path' => '/images/gallery/gallery-'.($i + 1).'.webp',
                'is_published' => true,
                'sort_order' => ($i + 1) * 10,
            ]);
        }

        if (Enquiry::query()->doesntExist()) {
            // A plain insert, not a factory: Faker isn't installed on production servers.
            Enquiry::query()->create([
                'name' => 'Sam Example',
                'email' => 'sam@example.com',
                'phone' => '(555) 010-4821',
                'service_id' => Service::query()->where('slug', 'boiler-servicing')->value('id'),
                'message' => 'Hi, could you service our boiler next week? Mornings work best. Thanks!',
            ]);
        }

        app(Business::class)->flush();
    }
}
