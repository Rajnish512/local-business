<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Business;
use App\Support\Favicon;
use App\Support\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_rejects_invalid_input(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), ['name' => '', 'email' => 'not-an-email', 'phone' => 'call me', 'message' => 'short'])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'phone', 'message', 'consent']);

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_contact_form_honeypot_silently_drops_bots(): void
    {
        Mail::fake();

        $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy things from my website please.',
            'consent' => true,
            'website' => 'https://spam.example',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password', 'password_confirmation' => 'password'])
            ->assertNotFound();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_area_requires_an_admin(): void
    {
        $pages = ['/admin', '/admin/services', '/admin/testimonials', '/admin/gallery', '/admin/enquiries', '/admin/settings'];

        foreach ($pages as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }

        $this->actingAs(User::factory()->create(['is_admin' => false]));
        foreach ($pages as $page) {
            $this->get($page)->assertForbidden();
        }
        $this->put(route('admin.settings.update'), ['name' => 'Hijacked'])->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_favicons_use_the_brand_colour(): void
    {
        app(Business::class)->update(['colors' => ['primary' => '#123456', 'accent' => '#f59e0b']]);

        $this->get('/favicon.svg')->assertOk()->assertHeader('Content-Type', 'image/svg+xml')->assertSee('fill="#123456"', false);
        $this->assertStringStartsWith("\x00\x00\x01\x00", $this->get('/favicon.ico')->assertOk()->getContent());
        $this->assertStringStartsWith("\x89PNG", $this->get('/apple-touch-icon.png')->assertOk()->getContent());
        $this->get(route('home'))->assertSee('/favicon.svg?v='.app(Favicon::class)->version(), false);
    }

    public function test_logo_icon_setting_drives_header_and_favicons(): void
    {
        $before = $this->get('/favicon.svg')->getContent();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $settings = Arr::only(config('business'), Business::EDITABLE);
        $this->put(route('admin.settings.update'), [...$settings, 'logo_icon' => 'not-an-icon'])
            ->assertSessionHasErrors('logo_icon');
        $this->put(route('admin.settings.update'), [...$settings, 'logo_icon' => 'scissors'])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('business.logo_icon', 'scissors'));
        $this->assertNotSame($before, $this->get('/favicon.svg')->getContent());
        $this->assertStringStartsWith("\x89PNG", $this->get('/apple-touch-icon.png')->getContent());
    }

    public function test_share_image_is_the_fallback_og_image(): void
    {
        $response = $this->get('/og-image.png')->assertOk()->assertHeader('Content-Type', 'image/png');
        [$width, $height] = getimagesizefromstring((string) $response->getContent()) ?: [0, 0];
        $this->assertSame([1200, 630], [$width, $height]);

        app(Business::class)->update(['hero_image' => null]);
        $this->get(route('about'))->assertSee('/og-image.png?v=', false);
    }

    public function test_large_uploads_are_shrunk(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('big.png', 2400, 1200);

        $path = app(ImageOptimizer::class)->store($file, 'gallery');

        $this->assertIsString($path);
        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path)) ?: [0, 0];
        $this->assertSame([1600, 800], [$width, $height]);
    }

    public function test_dashboard_warns_when_emails_are_not_delivered(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        config(['mail.default' => 'log']);
        $this->get('/admin')->assertInertia(fn (Assert $page) => $page->where('mailDelivers', false));

        config(['mail.default' => 'smtp']);
        $this->get('/admin')->assertInertia(fn (Assert $page) => $page->where('mailDelivers', true));
    }

    public function test_public_pages_have_seo_tags_and_robots_txt(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('"@type":"'.config('business.schema_type').'"', $html);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
    }
}
