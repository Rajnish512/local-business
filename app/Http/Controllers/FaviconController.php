<?php

namespace App\Http\Controllers;

use App\Support\Favicon;
use Illuminate\Http\Response;

/** Serves favicons drawn in the current brand colours (see App\Support\Favicon). */
class FaviconController extends Controller
{
    public function __construct(private Favicon $favicon) {}

    public function svg(): Response
    {
        return $this->send($this->favicon->svg(), 'image/svg+xml');
    }

    public function ico(): Response
    {
        return $this->send($this->favicon->ico(), 'image/x-icon');
    }

    public function appleTouch(): Response
    {
        return $this->send($this->favicon->png(180, rounded: false), 'image/png');
    }

    public function shareImage(): Response
    {
        return $this->send($this->favicon->shareImage(), 'image/png');
    }

    private function send(string $body, string $type): Response
    {
        return response($body, 200, [
            'Content-Type' => $type,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
