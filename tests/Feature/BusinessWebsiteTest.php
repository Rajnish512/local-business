<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\User;
use App\Support\Business;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BusinessWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_sitemap_only_show_published_services(): void
    {
        $published = Service::factory()->create(['is_published' => true]);
        $draft = Service::factory()->create(['is_published' => false]);

        foreach ([
            'home' => 'home',
            'about' => 'about',
            'gallery' => 'gallery',
            'contact' => 'contact',
            'privacy' => 'legal',
            'terms' => 'legal',
            'services.index' => 'services/index',
        ] as $route => $page) {
            $this->get(route($route))->assertInertia(fn (Assert $props) => $props->component('public/'.$page));
        }

        $this->get(route('services.show', $published))->assertOk();
        $this->get(route('services.show', $draft))->assertNotFound();
        $this->get(route('sitemap'))->assertSee(route('services.show', $published))->assertDontSee(route('services.show', $draft));
    }

    public function test_valid_enquiry_is_saved_and_can_be_read_by_an_admin(): void
    {
        Mail::fake();
        $service = Service::factory()->create(['is_published' => true]);
        $form = [
            'name' => 'Example Customer',
            'email' => 'customer@example.com',
            'service_id' => $service->id,
            'message' => 'I would like to ask about this service.',
            'consent' => true,
        ];

        $this->from(route('contact'))->post(route('contact.store'), [...$form, 'consent' => false])->assertSessionHasErrors('consent');
        $this->assertDatabaseCount('enquiries', 0);
        $this->from(route('contact'))->post(route('contact.store'), $form)->assertRedirect(route('contact'))->assertSessionHasNoErrors();
        Mail::assertSent(EnquiryReceived::class);

        $enquiry = Enquiry::query()->sole();
        $this->assertNull($enquiry->read_at);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.enquiries.show', $enquiry))->assertInertia(fn (Assert $props) => $props->component('admin/enquiries/show')->where('enquiry.service.title', $service->title));
        $this->assertNotNull($enquiry->refresh()->read_at);
        $this->patch(route('admin.enquiries.unread', $enquiry))->assertRedirect();
        $this->assertNull($enquiry->refresh()->read_at);
    }

    public function test_admin_can_save_branding_and_upload_a_gallery_photo(): void
    {
        Storage::fake('public', ['url' => config('filesystems.disks.public.url')]);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $settings = Arr::only(config('business'), Business::EDITABLE);
        $this->put(route('admin.settings.update'), [...$settings, 'name' => 'New Business', 'stats' => [], 'why_us' => []])
            ->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();
        $this->get(route('home'))->assertInertia(fn (Assert $props) => $props->where('business.name', 'New Business')->has('stats', 0));

        $this->post(route('admin.gallery.store'), [
            'title' => 'Example project',
            'image' => new UploadedFile(public_path('images/gallery/gallery-1.webp'), 'example.webp', 'image/webp', null, true),
            'is_published' => true,
            'sort_order' => 0,
        ])->assertRedirect(route('admin.gallery.index'))->assertSessionHasNoErrors();

        $item = GalleryItem::query()->sole();
        Storage::disk('public')->assertExists($item->image_path);
        $this->get($item->image_url)->assertOk();
        $this->delete(route('admin.gallery.destroy', $item))->assertRedirect();
        Storage::disk('public')->assertMissing($item->image_path);
    }
}
