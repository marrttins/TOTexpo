<?php

namespace App\Http\Controllers;

use App\Mail\InquiryConfirmationMail;
use App\Mail\RegistrationConfirmationMail;
use App\Models\AwardCategory;
use App\Models\ConferenceSession;
use App\Models\EventVideo;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Sponsor;
use App\Models\TotEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ConferenceController extends Controller
{
    public function home()
    {
        $featuredSpeakers = Speaker::orderBy('sort_order')->get();
        $sponsors = Sponsor::orderBy('sort_order')->get();
        $sessions = ConferenceSession::orderBy('sort_order')->take(4)->get();
        $awards = AwardCategory::orderBy('sort_order')->take(3)->get();
        $events = TotEvent::orderBy('sort_order')->get();
        $videos = Schema::hasTable('event_videos')
            ? EventVideo::orderBy('sort_order')->latest()->get()
            : collect();

        return view('pages.home', compact('featuredSpeakers', 'sponsors', 'sessions', 'awards', 'events', 'videos'));
    }

    public function eventShow(string $slug)
    {
        $event = TotEvent::with('galleryImages')->where('slug', $slug)->firstOrFail();
        $otherEvents = TotEvent::where('id', '!=', $event->id)->orderBy('sort_order')->take(3)->get();

        return view('pages.event-detail', compact('event', 'otherEvents'));
    }

    public function about()
    {
        $sponsorsCount = Sponsor::count();
        $speakersCount = Speaker::count();

        return view('pages.about', compact('sponsorsCount', 'speakersCount'));
    }

    public function speakers(Request $request)
    {
        $category = $request->query('category', 'all');
        $query = Speaker::orderBy('sort_order');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $speakers = $query->get();

        return view('pages.speakers', compact('speakers', 'category'));
    }

    public function agenda(Request $request)
    {
        $track = $request->query('track', 'all');
        $tracks = ConferenceSession::select('track')->distinct()->pluck('track');

        $query = ConferenceSession::orderBy('sort_order');
        if ($track !== 'all') {
            $query->where('track', $track);
        }

        $sessions = $query->get();

        return view('pages.agenda', compact('sessions', 'tracks', 'track'));
    }

    public function expo()
    {
        $sponsorsByTier = Sponsor::orderBy('sort_order')->get()->groupBy('tier');

        return view('pages.expo', compact('sponsorsByTier'));
    }

    public function awards()
    {
        $categories = AwardCategory::orderBy('sort_order')->get();

        return view('pages.awards', compact('categories'));
    }

    public function gallery(Request $request)
    {
        $selectedCategory = $request->query('category', 'all');
        $categories = GalleryCategory::orderBy('sort_order')->orderBy('id')->get();

        $query = GalleryItem::with('galleryCategory')->orderBy('sort_order')->latest();
        if ($selectedCategory !== 'all') {
            $cat = $categories->firstWhere('slug', $selectedCategory);
            if ($cat) {
                $query->where(function ($q) use ($cat) {
                    $q->where('gallery_category_id', $cat->id)
                      ->orWhere('category', $cat->title);
                });
            }
        }

        $photos = $query->get();
        $videos = Schema::hasTable('event_videos')
            ? EventVideo::orderBy('sort_order')->latest()->get()
            : collect();

        return view('pages.gallery', compact('photos', 'categories', 'selectedCategory', 'videos'));
    }

    public function registerForm(Request $request)
    {
        $selectedTier = $request->query('tier', 'delegate');
        $captchaQuestion = $this->generateCaptcha('register_captcha');

        return view('pages.register', compact('selectedTier', 'captchaQuestion'));
    }

    public function registerStore(Request $request)
    {
        if ($request->filled('company_website')) {
            abort(422, 'Spam detected.');
        }

        $cooldownKey = 'register-cooldown:' . $request->ip();
        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            $seconds = RateLimiter::availableIn($cooldownKey);
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['cooldown' => "Please wait {$seconds} seconds before registering again."]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'organization' => ['required', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'ticket_type' => ['required', 'in:delegate,vip,exhibitor,sponsor,awards_gala'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'captcha' => ['required', 'integer'],
        ]);

        if ((int) $request->input('captcha') !== (int) session('register_captcha')) {
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['captcha' => 'Security check answer is incorrect. Please try again.']);
        }
        session()->forget('register_captcha');

        unset($validated['captcha']);
        $validated['reference_code'] = 'TOT-2027-' . strtoupper(Str::random(6));
        $validated['status'] = 'confirmed';

        $registration = Registration::create($validated);
        RateLimiter::hit($cooldownKey, 30);

        try {
            Mail::to($registration->email)->send(new RegistrationConfirmationMail($registration));
        } catch (\Throwable $e) {
            Log::warning('Registration confirmation email failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('register')
            ->with('registration_success', $registration->only(['full_name', 'organization', 'reference_code', 'ticket_type']));
    }

    public function gatePass(string $reference)
    {
        $registration = Registration::where('reference_code', $reference)->firstOrFail();

        return view('pages.gate-pass', compact('registration'));
    }

    public function sitemap()
    {
        $staticUrls = [
            route('home'),
            route('about'),
            route('speakers'),
            route('agenda'),
            route('expo'),
            route('awards'),
            route('gallery'),
            route('register'),
            route('contact'),
        ];
        $events = TotEvent::orderBy('sort_order')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($staticUrls as $url) {
            $xml .= "  <url><loc>" . htmlspecialchars($url, ENT_XML1) . "</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>\n";
        }
        foreach ($events as $event) {
            $xml .= "  <url><loc>" . htmlspecialchars(route('events.show', $event->slug), ENT_XML1) . "</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function llmsTxt()
    {
        $events = TotEvent::orderBy('sort_order')->get();
        $speakers = Speaker::orderBy('sort_order')->take(10)->get();

        $lines = [
            '# Titans of Tech Conference & Expo (TOTEXPO 2027)',
            '',
            '> Africa\'s premier technology, telecommunications, AI, cybersecurity, and digital economy conference & expo.',
            '',
            '- **Theme:** Digital Sovereignty',
            '- **Date:** July 23, 2027 (Morning Session: 9:00 AM - 4:00 PM | 23rd TOT Africa Awards Gala: 6:00 PM - 8:00 PM)',
            '- **Venue:** Oriental Hotel, Lekki, Lagos, Nigeria',
            '- **Project Coordinator:** Don Pedro Aganbi',
            '- **Contact:** Info@totexpo.com.ng',
            '- **Prospectus:** ' . asset('docs/TOTEXPO-Prospectus.pdf'),
            '',
            '## Core Pages',
            '- [Home](' . route('home') . ')',
            '- [About Titans of Tech](' . route('about') . ')',
            '- [Keynote Speakers](' . route('speakers') . ')',
            '- [Agenda & Event Structure](' . route('agenda') . ')',
            '- [Interactive Tech Expo & Sponsors](' . route('expo') . ')',
            '- [Titans of Tech Africa Awards](' . route('awards') . ')',
            '- [Event Gallery](' . route('gallery') . ')',
            '- [Register](' . route('register') . ')',
            '- [Contact Secretariat](' . route('contact') . ')',
            '',
            '## Flagship Events',
        ];

        foreach ($events as $event) {
            $lines[] = '- [' . $event->title . '](' . route('events.show', $event->slug) . '): ' . $event->summary;
        }

        $lines[] = '';
        $lines[] = '## Featured Speakers';
        foreach ($speakers as $speaker) {
            $lines[] = '- **' . $speaker->name . '** — ' . $speaker->title . ', ' . $speaker->organization;
        }

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function contactForm(Request $request)
    {
        $selectedType = $request->query('type', 'general');
        $captchaQuestion = $this->generateCaptcha('contact_captcha');

        return view('pages.contact', compact('selectedType', 'captchaQuestion'));
    }

    public function contactStore(Request $request)
    {
        if ($request->filled('company_website')) {
            abort(422, 'Spam detected.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'organization' => ['nullable', 'string', 'max:255'],
            'inquiry_type' => ['required', 'in:sponsorship,exhibition,speaking,awards,general'],
            'message' => ['required', 'string', 'max:2000'],
            'captcha' => ['required', 'integer'],
        ]);

        if ((int) $request->input('captcha') !== (int) session('contact_captcha')) {
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['captcha' => 'Security check answer is incorrect. Please try again.']);
        }
        session()->forget('contact_captcha');

        unset($validated['captcha']);
        $inquiry = Inquiry::create($validated);

        try {
            Mail::to($inquiry->email)->send(new InquiryConfirmationMail($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Inquiry confirmation email failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for reaching out! A confirmation email has been sent and our TOTEXPO partnerships & secretariat team will respond shortly.');
    }

    private function generateCaptcha(string $sessionKey): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        session([$sessionKey => $a + $b]);

        return "{$a} + {$b}";
    }
}
