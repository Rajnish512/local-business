<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    private function demoAdmin(): User
    {
        config(['business.demo' => true]);
        $this->seed();

        return User::where('email', config('business.admin_email'))->firstOrFail();
    }

    public function test_login_page_shows_the_demo_login_only_in_demo_mode(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('Demo site');

        $this->demoAdmin();
        $this->get('/login')->assertOk()->assertSee(config('business.admin_email'));
    }

    public function test_demo_admin_cannot_change_its_account(): void
    {
        $admin = $this->demoAdmin();

        $this->actingAs($admin)->from('/settings/security')
            ->put('/settings/password', ['current_password' => config('business.admin_password'), 'password' => 'new-password-123', 'password_confirmation' => 'new-password-123'])
            ->assertSessionHasErrors('demo');
        $this->actingAs($admin)->patch('/settings/profile', ['name' => 'Changed', 'email' => 'changed@example.com'])->assertSessionHasErrors('demo');
        $this->actingAs($admin)->delete('/settings/profile', ['password' => config('business.admin_password')])->assertSessionHasErrors('demo');

        $admin->refresh();
        $this->assertSame(config('business.admin_email'), $admin->email);
        $this->assertTrue(Hash::check(config('business.admin_password'), $admin->password));
    }

    public function test_gallery_uploads_are_off_in_demo(): void
    {
        Storage::fake('public');
        $admin = $this->demoAdmin();

        $this->actingAs($admin)->post('/admin/gallery', ['image' => UploadedFile::fake()->image('photo.png'), 'title' => 'Mine', 'is_published' => true, 'sort_order' => 1])
            ->assertSessionHasErrors(['image' => 'Photo uploads are turned off in the demo. Everything else here works.']);
        Storage::disk('public')->assertDirectoryEmpty('gallery');
    }

    public function test_enquiry_contact_details_are_masked_in_demo_admin(): void
    {
        $admin = $this->demoAdmin();
        $enquiry = Enquiry::factory()->create(['email' => 'priya@example.com', 'phone' => '98765 43210']);

        $page = $this->actingAs($admin)->get('/admin/enquiries/'.$enquiry->id)->assertOk();
        $page->assertDontSee('priya@example.com')->assertDontSee('98765 43210');
        $this->assertSame('p•••@example.com', $enquiry->fresh()->toArray()['email']);
        $this->assertSame('98••••••10', $enquiry->fresh()->toArray()['phone']);
    }

    public function test_demo_reset_refuses_outside_demo_mode(): void
    {
        $this->artisan('business:demo-reset')->assertFailed();
    }
}
