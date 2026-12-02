<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Support\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EnquiryController extends Controller
{
    public function store(Request $request, Business $business): RedirectResponse
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if (filled($request->input('website'))) {
            return back();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]*$/'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->where('is_published', true)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'consent.accepted' => 'Please agree so we can reply to your enquiry.',
        ]);

        unset($data['consent']);

        $enquiry = Enquiry::query()->create($data);

        $to = $business->get('email');
        if ($to) {
            try {
                Mail::to($to)->send(new EnquiryReceived($enquiry));
            } catch (TransportExceptionInterface $exception) {
                report($exception);
            }
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thanks! Your message has been sent. We will reply soon.']);

        return back()->with('enquiry_sent', true);
    }
}
