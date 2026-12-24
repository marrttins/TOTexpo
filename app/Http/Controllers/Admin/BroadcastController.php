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
            'audience' => ['required', 'in:all,registrations,inquiries,delegate,vip,exhibitor,sponsor,awards_gala,custom'],
            'custom_emails' => ['nullable', 'string', 'max:5000'],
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
        } elseif ($data['audience'] !== 'custom') {
            $emails = Registration::where('ticket_type', $data['audience'])->pluck('email');
        }

        if (! empty($data['custom_emails'])) {
            $extra = preg_split('/[\s,;]+/', $data['custom_emails'], -1, PREG_SPLIT_NO_EMPTY);
            $emails = $emails->merge($extra);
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
        $failed = 0;
        $lastError = null;

        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new BroadcastMail($data['subject'], $data['message']));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                $lastError = $e->getMessage();
                Log::warning("Broadcast email failed for {$email}: " . $lastError);
            }
        }

        if ($sent === 0 && $failed > 0) {
            return back()->withInput()->withErrors([
                'broadcast' => "Failed to send broadcast email ({$failed} failed): {$lastError}",
            ]);
        }

        $msg = "Broadcast email sent to {$sent} recipient(s).";
        if ($failed > 0) {
            $msg .= " ({$failed} failed; check storage/logs/laravel.log)";
        }

        return redirect()
            ->route('admin.broadcast.index')
            ->with('success', $msg);
    }
}
