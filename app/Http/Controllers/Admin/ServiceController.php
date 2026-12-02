<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/services/index', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/services/form', [
            'service' => null,
            'icons' => Service::ICONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::query()->create($this->validated($request));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service created.']);

        return to_route('admin.services.index');
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('admin/services/form', [
            'service' => $service,
            'icons' => Service::ICONS,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service updated.']);

        return to_route('admin.services.index');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service deleted.']);

        return to_route('admin.services.index');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?Service $service = null): array
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);

        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('services', 'slug')->ignore($service?->id)],
            'summary' => ['required', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:10000'],
            'icon' => ['required', Rule::in(Service::ICONS)],
            'price_from' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ]);
    }
}
