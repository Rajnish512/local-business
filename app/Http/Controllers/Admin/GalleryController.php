<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class GalleryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/gallery/index', [
            'items' => GalleryItem::query()->orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    public function store(Request $request, ImageOptimizer $optimizer): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240', function (string $attribute, mixed $value, \Closure $fail): void {
                // The public demo keeps to the bundled photos, so visitors can't publish their own images.
                if (config('business.demo')) {
                    $fail('Photo uploads are turned off in the demo. Everything else here works.');
                }
            }],
            ...$this->rules(),
        ]);

        $image = $request->file('image');
        abort_unless($image instanceof UploadedFile, 422);

        // Resized to 1600px and converted to WebP where the server supports it.
        $path = $optimizer->store($image, 'gallery');
        if ($path === false) {
            throw ValidationException::withMessages(['image' => 'The photo could not be saved. Please try again.']);
        }

        $data['image_path'] = $path;
        unset($data['image']);

        try {
            GalleryItem::query()->create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Photo uploaded.']);

        return to_route('admin.gallery.index');
    }

    public function update(Request $request, GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->update($request->validate($this->rules()));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Photo updated.']);

        return to_route('admin.gallery.index');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->delete();

        if ($galleryItem->isUploaded()) {
            Storage::disk('public')->delete($galleryItem->image_path);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Photo deleted.']);

        return to_route('admin.gallery.index');
    }

    /** @return array<string, list<string>> */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:300'],
            'category' => ['nullable', 'string', 'max:60'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }
}
