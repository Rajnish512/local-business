<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $pages = collect(['/', '/services', '/about', '/gallery', '/contact', '/privacy', '/terms'])
            ->map(fn (string $path) => ['loc' => url($path), 'lastmod' => null]);

        $services = Service::query()->published()->get(['slug', 'updated_at'])
            ->map(fn (Service $s) => ['loc' => url('/services/'.$s->slug), 'lastmod' => $s->updated_at?->toDateString()]);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($pages->concat($services) as $entry) {
            $xml .= '  <url><loc>'.e($entry['loc']).'</loc>'
                .($entry['lastmod'] ? '<lastmod>'.$entry['lastmod'].'</lastmod>' : '')
                .'</url>'."\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\n"
            ."Disallow: /admin\n"
            ."Disallow: /settings\n"
            ."Disallow: /login\n\n"
            .'Sitemap: '.url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}
