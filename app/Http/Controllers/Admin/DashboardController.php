<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\Testimonial;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/dashboard', [
            'counts' => [
                'unread' => Enquiry::query()->whereNull('read_at')->count(),
                'enquiries' => Enquiry::query()->count(),
                'services' => Service::query()->count(),
                'testimonials' => Testimonial::query()->count(),
                'gallery' => GalleryItem::query()->count(),
            ],
            'recent' => Enquiry::query()->with('service:id,title')->latest()->take(5)->get(),
            // The log/array mailers only write to a file or memory, so enquiry emails never arrive.
            'mailDelivers' => ! in_array(config('mail.default'), ['log', 'array'], true),
        ]);
    }
}
