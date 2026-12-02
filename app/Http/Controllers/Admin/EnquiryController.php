<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EnquiryController extends Controller
{
    public function index(Request $request): Response
    {
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        return Inertia::render('admin/enquiries/index', [
            'enquiries' => Enquiry::query()
                ->with('service:id,title')
                ->when($filter === 'unread', fn ($q) => $q->whereNull('read_at'))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'filter' => $filter,
        ]);
    }

    public function show(Enquiry $enquiry): Response
    {
        if (! $enquiry->read_at) {
            $enquiry->forceFill(['read_at' => now()])->save();
        }

        return Inertia::render('admin/enquiries/show', [
            'enquiry' => $enquiry->load('service:id,title,slug'),
        ]);
    }

    public function markUnread(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->forceFill(['read_at' => null])->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Marked as unread.']);

        return to_route('admin.enquiries.index');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Enquiry deleted.']);

        return to_route('admin.enquiries.index');
    }
}
