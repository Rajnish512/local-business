<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Business;
use App\Support\Favicon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function edit(Business $business): Response
    {
        return Inertia::render('admin/settings', [
            'settings' => Arr::only($business->all(), Business::EDITABLE),
            'logoIcons' => Favicon::icons(),
        ]);
    }

    public function update(Request $request, Business $business): RedirectResponse
    {
        $time = ['nullable', 'date_format:H:i'];
        $url = ['nullable', 'url:https', 'max:255'];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:300'],
            'schema_type' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z]+$/'],
            'founded_year' => ['nullable', 'integer', 'between:1800,2100'],
            'price_range' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'whatsapp_message' => ['nullable', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:255'],
            'address.street' => ['nullable', 'string', 'max:120'],
            'address.city' => ['required', 'string', 'max:80'],
            'address.region' => ['nullable', 'string', 'max:80'],
            'address.postcode' => ['nullable', 'string', 'max:20'],
            'address.country' => ['nullable', 'string', 'max:2'],
            'map_embed_url' => ['nullable', 'url:https', 'max:2000', 'starts_with:https://www.google.com/maps/embed'],
            'hours' => ['required', 'array', 'size:7'],
            'hours.*.day' => ['required', 'distinct', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'hours.*.open' => [...$time, 'required_with:hours.*.close'],
            'hours.*.close' => [...$time, 'required_with:hours.*.open'],
            'hours_note' => ['nullable', 'string', 'max:160'],
            'service_area' => ['array', 'max:30'],
            'service_area.*' => ['required', 'string', 'max:60'],
            'logo_icon' => ['required', Rule::in(Favicon::icons())],
            'colors.primary' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'colors.accent' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'socials.facebook' => $url,
            'socials.instagram' => $url,
            'socials.google' => $url,
            'socials.x' => $url,
            'socials.linkedin' => $url,
            'socials.youtube' => $url,
            'about' => ['required', 'string', 'max:5000'],
            'legal_name' => ['nullable', 'string', 'max:160'],
            'legal_updated' => ['required', 'date_format:Y-m-d'],
            'privacy_text' => ['required', 'string', 'max:12000'],
            'terms_text' => ['required', 'string', 'max:12000'],
            'hero_image' => ['nullable', 'string', 'max:255', 'regex:~^/(images|media|storage)/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_-]+\.(?:jpe?g|png|webp|avif)$~i'],
            'stats' => ['present', 'array', 'max:6'],
            'stats.*.label' => ['required', 'string', 'max:60'],
            'stats.*.value' => ['required', 'string', 'max:30'],
            'why_us' => ['present', 'array', 'max:8'],
            'why_us.*.title' => ['required', 'string', 'max:60'],
            'why_us.*.text' => ['required', 'string', 'max:240'],
            'why_us.*.icon' => ['required', 'in:badge-check,clock,shield-check,thumbs-up'],
        ], [
            'map_embed_url.starts_with' => 'Use the src URL from Google Maps → Share → Embed a map.',
            'whatsapp.regex' => 'Digits only, including the country code (e.g. 447700900123).',
        ]);

        // Normalise empty strings so the front end can rely on simple checks.
        $data['hours'] = array_map(fn (array $h) => [
            'day' => $h['day'],
            'open' => $h['open'] ?? '',
            'close' => $h['close'] ?? '',
        ], $data['hours']);
        $data['socials'] = array_map(fn ($v) => (string) $v, $data['socials'] ?? []);
        $data['service_area'] = array_values($data['service_area'] ?? []);

        $business->update($data);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Business settings saved.']);

        return to_route('admin.settings.edit');
    }
}
