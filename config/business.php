<?php

/*
|--------------------------------------------------------------------------
| Business details (the one place to rebrand)
|--------------------------------------------------------------------------
|
| Every business detail shown on the public site comes from here. Values
| saved in Admin -> Business settings are stored in the database and take
| priority over these defaults, so a client can update them without a deploy.
|
| The placeholder business below is fictional: "555-01xx" phone numbers are
| reserved for fiction, and example.com is a reserved documentation domain.
|
*/

return [

    'name' => env('BUSINESS_NAME', 'Riverbend Plumbing & Heating'),

    // Used only when creating the demo account in the local seeder.
    'admin_email' => (string) env('ADMIN_EMAIL', 'admin@example.com'),
    'admin_password' => (string) env('ADMIN_PASSWORD', 'password'),

    // Public portfolio demo: shows the admin login on the sign-in page, turns off
    // photo uploads and account changes, hides enquirers' contact details, and
    // lets `business:demo-reset` wipe and reseed the data every night.
    'demo' => (bool) env('BUSINESS_DEMO', false),

    'hero_image' => '/images/riverbend-hero.webp',

    'tagline' => 'Friendly, fixed-price plumbing for Riverbend homes.',

    'description' => 'Local, family-run plumbers covering Riverbend and nearby towns. Emergency repairs, boiler servicing and bathroom installs with upfront prices and tidy work.',

    // schema.org type for the LocalBusiness JSON-LD, e.g. Plumber, HairSalon,
    // CafeOrCoffeeShop, Dentist, ElectricalContractor, LocalBusiness.
    'schema_type' => 'Plumber',

    'founded_year' => 2012,

    'price_range' => '$$',

    'phone' => '(555) 010-2345',

    // Digits only, with country code, for wa.me links.
    'whatsapp' => '15550102345',

    'whatsapp_message' => 'Hi! I found you online and would like a quote.',

    'email' => 'hello@example.com',

    'address' => [
        'street' => '42 Placeholder Lane',
        'city' => 'Riverbend',
        'region' => 'Example County',
        'postcode' => '00000',
        'country' => 'US',
    ],

    // Paste a Google Maps "Embed a map" src URL here (https://www.google.com/maps/embed?...).
    'map_embed_url' => null,

    // 24-hour "HH:MM" times. Leave both empty for a closed day.
    'hours' => [
        ['day' => 'Monday', 'open' => '08:00', 'close' => '18:00'],
        ['day' => 'Tuesday', 'open' => '08:00', 'close' => '18:00'],
        ['day' => 'Wednesday', 'open' => '08:00', 'close' => '18:00'],
        ['day' => 'Thursday', 'open' => '08:00', 'close' => '18:00'],
        ['day' => 'Friday', 'open' => '08:00', 'close' => '17:00'],
        ['day' => 'Saturday', 'open' => '09:00', 'close' => '13:00'],
        ['day' => 'Sunday', 'open' => '', 'close' => ''],
    ],

    'hours_note' => '24/7 emergency call-outs available.',

    'service_area' => [
        'Riverbend',
        'Oakfield',
        'Millbrook',
        'Stonebridge',
        'Ashby Green',
        'Hollow Creek',
    ],

    // Icon in the header logo and favicons. One of the keys in
    // resources/brand-icons/icons.json, e.g. droplets, scissors, coffee,
    // stethoscope, graduation-cap, car, leaf, paw-print, dumbbell, camera.
    'logo_icon' => 'droplets',

    // Brand colours as hex. Text colour on top of each is picked automatically.
    'colors' => [
        'primary' => '#0f766e',
        'accent' => '#f59e0b',
    ],

    'socials' => [
        'facebook' => 'https://facebook.com/',
        'instagram' => 'https://instagram.com/',
        'google' => '',
        'x' => '',
        'linkedin' => '',
        'youtube' => '',
    ],

    'about' => "We started Riverbend Plumbing & Heating with one van and a simple promise: turn up when we say we will, explain the job in plain words, and leave the place cleaner than we found it.\n\nToday we are a small team of qualified engineers, but the promise is the same. Every quote is fixed before we start, every job is guaranteed for 12 months, and you always speak to someone local.",

    'stats' => [
        ['label' => 'Years in business', 'value' => '12+'],
        ['label' => 'Jobs completed', 'value' => '4,800'],
        ['label' => 'Average rating', 'value' => '4.9/5'],
    ],

    'why_us' => [
        ['title' => 'Fixed prices', 'text' => 'You agree the price before any work starts. No surprises on the invoice.', 'icon' => 'badge-check'],
        ['title' => 'On time, every time', 'text' => 'Two-hour arrival windows and a text when we are on the way.', 'icon' => 'clock'],
        ['title' => 'Qualified and insured', 'text' => 'Fully certified engineers with public liability cover.', 'icon' => 'shield-check'],
        ['title' => '12-month guarantee', 'text' => 'All labour is guaranteed for a full year after the job.', 'icon' => 'thumbs-up'],
    ],

    // Shown in the footer and on the legal pages.
    'legal_name' => 'Riverbend Plumbing & Heating (placeholder company)',

    'legal_updated' => '2026-12-01',

    'privacy_text' => 'This fictional demo stores the contact details and message entered in the enquiry form in its local database. The local mail driver also writes a notification to the application log. Use fictional details when trying the form.',

    'terms_text' => 'This fictional demo shows how a local business can present its services and receive enquiries. The listed services, prices and testimonials are sample content. Sending an enquiry does not book work.',
];
