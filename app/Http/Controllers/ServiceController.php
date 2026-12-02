<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/services/index', [
            'seo' => Seo::make('Services', 'Everything we do, with clear starting prices. Ask for a free, fixed quote.'),
            'services' => Service::query()->published()->get(['id', 'title', 'slug', 'summary', 'icon', 'price_from', 'is_featured']),
        ]);
    }

    public function show(Service $service): Response
    {
        abort_unless($service->is_published, 404);

        return Inertia::render('public/services/show', [
            'seo' => Seo::make($service->title, $service->summary),
            'service' => $service->only(['id', 'title', 'slug', 'summary', 'body', 'icon', 'price_from']),
            'others' => Service::query()->published()->whereKeyNot($service->id)->take(3)->get(['id', 'title', 'slug', 'summary', 'icon', 'price_from']),
        ]);
    }
}
