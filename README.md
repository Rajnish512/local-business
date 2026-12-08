# Local business website template

**Live demo:** https://business.mishradigitalsolutions.com (admin sign-in: `admin@riverbend.demo` / `riverbend-demo`). The demo uses fictional data and resets every night.

This Laravel 13 project uses the official React starter kit with Inertia 3, React, TypeScript, Tailwind CSS and Fortify. The default business, Riverbend Plumbing & Heating, is fictional. The bundled project photos were generated for the demo.

## Run locally

Use PHP 8.3 or newer with PDO SQLite, Composer 2, and Node.js 22.12 or newer. From the project directory in PowerShell, run the following for a fresh copy.

```powershell
composer install
npm ci
if (!(Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

- Public site at http://127.0.0.1:8000
- Admin at http://127.0.0.1:8000/admin
- Demo credentials are `admin@example.com` and `password`. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding to choose different credentials. Reseeding keeps an existing account's password.
- Enquiries appear in the admin inbox. With the default local mail driver, notifications go to `storage/logs/laravel.log`.
- Laravel serves uploaded photos from `storage/app/public` via `/media` on the local app. No Windows symbolic link is required.

For frontend hot reload, run `npm run dev` in a second terminal. If you use a different local port, set `APP_URL` in `.env` to match.

## Rebrand for another business

1. In **Admin → Business settings**, update the business name, colours, contact details, opening hours, service area, business highlights, and legal copy. To use an image uploaded through the gallery as the hero, copy its `/media/gallery/…` path into the hero image field. To bundle a replacement, save it under `public/images` and enter its `/images/…` path. Leave the field blank to use the default layout without a photo.
2. Replace the sample services, testimonials, and project photos in their admin sections. Unpublished content stays out of the public pages and sitemap.
3. Pick a **Logo icon** in Business settings (scissors for a salon, coffee for a café, stethoscope for a clinic and so on). It is used in the header and for the generated favicons (`/favicon.ico`, `/favicon.svg`, `/apple-touch-icon.png`) and link-preview image (`/og-image.png`, used when no hero image is set), all drawn in the primary brand colour. To use your own artwork, put files with the same names in `public/`; files there take priority. To add more icons, add them to `scripts/build-brand-icons.mjs` and `resources/js/lib/brand-icons.tsx`, then run `node scripts/build-brand-icons.mjs` (needs Edge or Chrome).
4. To use the rebrand as defaults for future copies, edit `config/business.php` and replace the demo content in `database/seeders/DatabaseSeeder.php`. Saved business settings take precedence over the defaults.

## Email and uploads

- Enquiries are always saved in the admin. To also receive them by email, set `MAIL_MAILER=smtp` and your mailbox details in `.env`; `.env.example` has a Hostinger example. Until then the admin dashboard shows a reminder.
- Uploaded gallery photos are rotated upright, resized to 1600px and saved as WebP when the server's GD library supports it (most hosts do; the bundled local PHP does not support JPEG or WebP, so locally they are stored as uploaded). `public/.user.ini` raises the upload limit to 12 MB on hosts that use PHP-FPM.

## Before going live

- Change the admin login (`ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` before seeding, or in **Account** after logging in).
- Set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL` to the real address.
- Use PHP 8.3 or newer on the server.

## Checks

```powershell
npm run check
npm run types:check
npm run build
php artisan test
```

The test suite uses an in-memory SQLite database. The enquiry feature test uses a fake mailer and the upload test uses a fake disk.
