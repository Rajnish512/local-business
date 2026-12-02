<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\Business;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class SiteController extends Controller
{
    public function __construct(private Business $business) {}

    public function home(): Response
    {
        return Inertia::render('public/home', [
            'seo' => Seo::make(title: null, description: $this->business->get('description')),
            'services' => Service::query()->published()->take(6)->get(['id', 'title', 'slug', 'summary', 'icon', 'price_from', 'is_featured']),
            'testimonials' => Testimonial::query()->published()->take(6)->get(['id', 'name', 'location', 'quote', 'rating']),
            'gallery' => GalleryItem::query()->published()->take(4)->get(),
            'whyUs' => $this->business->get('why_us', []),
            'stats' => $this->business->get('stats', []),
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('public/about', [
            'seo' => Seo::make('About us', 'Meet the local team behind '.$this->business->get('name').' and see why customers keep coming back.'),
            'about' => $this->business->get('about'),
            'whyUs' => $this->business->get('why_us', []),
            'stats' => $this->business->get('stats', []),
            'testimonials' => Testimonial::query()->published()->take(3)->get(['id', 'name', 'location', 'quote', 'rating']),
        ]);
    }

    public function gallery(): Response
    {
        return Inertia::render('public/gallery', [
            'seo' => Seo::make('Gallery', 'Photos of recent work by '.$this->business->get('name').'.'),
            'items' => GalleryItem::query()->published()->get(),
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('public/contact', [
            'seo' => Seo::make('Contact us', 'Call, WhatsApp or send '.$this->business->get('name').' a message. Opening hours, address and service area.'),
            'services' => Service::query()->published()->get(['id', 'title']),
            'selectedService' => request()->integer('service') ?: null,
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('public/legal', [
            'seo' => Seo::make('Privacy policy', 'How '.$this->business->get('name').' collects and uses your personal information.'),
            'page' => 'privacy',
            'text' => $this->business->get('privacy_text'),
            'updated' => $this->business->get('legal_updated'),
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('public/legal', [
            'seo' => Seo::make('Terms of service', 'The terms that apply when you use this website or book work with '.$this->business->get('name').'.'),
            'page' => 'terms',
            'text' => $this->business->get('terms_text'),
            'updated' => $this->business->get('legal_updated'),
        ]);
    }
}
