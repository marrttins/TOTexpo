<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BroadcastMail;
use App\Models\Inquiry;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BroadcastController extends Controller
{
    public function index()
    {
        $counts = [
            'registrations' => Registration::distinct('email')->count('email'),
            'inquiries' => Inquiry::distinct('email')->count('email'),
        ];

        return view('admin.broadcast.index', compact('counts'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'audience' => ['required', 'in:all,registrations,inquiries,delegate,vip,exhibitor,sponsor,awards_gala'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $emails = collect();

        if ($data['audience'] === 'registrations') {
            $emails = Registration::pluck('email');
        } elseif ($data['audience'] === 'inquiries') {
            $emails = Inquiry::pluck('email');
        } elseif ($data['audience'] === 'all') {
            $emails = Registration::pluck('email')->merge(Inquiry::pluck('email'));
        } else {
            $emails = Registration::where('ticket_type', $data['audience'])->pluck('email');
        }

        $recipients = $emails
            ->map(fn ($e) => strtolower(trim((string) $e)))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values();

        if ($recipients->isEmpty()) {
            return back()->withInput()->withErrors(['audience' => 'No valid email recipients found for the selected audience.']);
        }

        $sent = 0;
        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new BroadcastMail($data['subject'], $data['message']));
                $sent++;
            } catch (\Throwable $e) {
                Log::warning("Broadcast email failed for {$email}: " . $e->getMessage());
            }
        }

        return redirect()
            ->route('admin.broadcast.index')
            ->with('success', "Broadcast email sent to {$sent} recipient(s).");
    }
}
