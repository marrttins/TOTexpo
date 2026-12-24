<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AwardCategory;
use App\Models\ConferenceSession;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Sponsor;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'speakers' => Speaker::count(),
            'sessions' => ConferenceSession::count(),
            'sponsors' => Sponsor::count(),
            'gallery' => GalleryItem::count(),
            'awards' => AwardCategory::count(),
            'registrations' => Registration::count(),
            'inquiries' => Inquiry::where('status', 'new')->count(),
            'total_inquiries' => Inquiry::count(),
        ];

        $recentRegistrations = Registration::latest()->take(5)->get();
        $recentInquiries = Inquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRegistrations', 'recentInquiries'));
    }
}
