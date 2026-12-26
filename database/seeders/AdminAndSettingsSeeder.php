<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndSettingsSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@totexpo.com.ng'],
            [
                'name' => 'TOTEXPO Admin',
                'password' => Hash::make('Totexpo@2026'),
                'is_admin' => true,
            ]
        );

        $defaults = [
            // General & Brand
            ['key' => 'site_title', 'value' => 'TITANS OF TECH', 'group' => 'general'],
            ['key' => 'site_subtitle', 'value' => 'Conference & Expo', 'group' => 'general'],
            ['key' => 'tagline', 'value' => 'DIGITAL SOVEREIGNTY', 'group' => 'general'],
            ['key' => 'logo_path', 'value' => 'images/logos/totce-logo.png', 'group' => 'images'],
            ['key' => 'favicon_path', 'value' => 'images/logos/totce-logo.png', 'group' => 'images'],
            ['key' => 'techtv_logo_path', 'value' => 'images/logos/techtv-logo.jpg', 'group' => 'images'],
            ['key' => 'powered_by_logo_path', 'value' => 'images/logos/powered-by.jpeg', 'group' => 'images'],

            // SEO
            ['key' => 'meta_title', 'value' => 'Welcome to Titans of Tech Conference & Expo 2027 | Digital Sovereignty', 'group' => 'seo'],
            ['key' => 'meta_description', 'value' => 'Welcome to Titans of Tech Conference & Expo 2027 — Theme: DIGITAL SOVEREIGNTY. LIVE Lagos - Nigeria, July 23, 2027 at 9:00pm, Oriental Hotel, Lekki, Lagos.', 'group' => 'seo'],
            ['key' => 'meta_keywords', 'value' => 'TOTEXPO, Titans of Tech, Nigeria Tech Conference, Quantum Shift, Tech Expo Lagos, TOT Awards', 'group' => 'seo'],

            // Event & Hero
            ['key' => 'event_edition', 'value' => 'Titans of Tech Conference & Expo 2027', 'group' => 'event'],
            ['key' => 'event_date', 'value' => 'July 23, 2027', 'group' => 'event'],
            ['key' => 'event_time', 'value' => '9:00 AM', 'group' => 'event'],
            ['key' => 'event_countdown_iso', 'value' => '2027-07-23T09:00:00+01:00', 'group' => 'event'],
            ['key' => 'event_venue', 'value' => 'Oriental Hotel, Lekki, Lagos', 'group' => 'event'],
            ['key' => 'convener_name', 'value' => 'Don Pedro Aganbi', 'group' => 'event'],
            ['key' => 'hero_title_highlight', 'value' => 'DIGITAL SOVEREIGNTY', 'group' => 'event'],
            ['key' => 'hero_title_rest', 'value' => '', 'group' => 'event'],
            ['key' => 'hero_description', 'value' => 'The Titans of Tech Conference & Expo is an established African technology platform bringing together global technology leaders, policymakers, innovators, investors, telecom operators and enterprise executives to explore the future of digital infrastructure, artificial intelligence, cybersecurity, digital finance and technological innovation.', 'group' => 'event'],

            // Images
            ['key' => 'hero_banner_path', 'value' => 'images/banners/shift-1.jpeg', 'group' => 'images'],
            ['key' => 'flier_image_path', 'value' => 'images/banners/tot-flier-2026.webp', 'group' => 'images'],
            ['key' => 'expo_banner_path', 'value' => 'images/banners/shift-2.jpeg', 'group' => 'images'],
            ['key' => 'awards_banner_path', 'value' => 'images/banners/totaward-2026.jpeg', 'group' => 'images'],
            ['key' => 'award_trophy_path', 'value' => 'images/banners/award-trophy.jpg', 'group' => 'images'],
            ['key' => 'about_hero_path', 'value' => 'images/banners/conference-hero.jpg', 'group' => 'images'],
            ['key' => 'contact_banner_path', 'value' => 'images/banners/shift-3.jpeg', 'group' => 'images'],

            // Support & Contact
            ['key' => 'support_email', 'value' => 'Info@totexpo.com.ng', 'group' => 'support'],
            ['key' => 'support_phone', 'value' => '+234 800 TOT EXPO', 'group' => 'support'],
            ['key' => 'support_address', 'value' => 'Oriental Hotel, Lekki-Epe Expressway, Victoria Island, Lagos, Nigeria', 'group' => 'support'],
            ['key' => 'footer_about', 'value' => "Nigeria's premier gathering for digital economy policymakers, telecom operators, AI innovators, cybersecurity leaders, and enterprise builders. Project Coordinator: Don Pedro Aganbi.", 'group' => 'support'],
        ];

        foreach ($defaults as $item) {
            SiteSetting::firstOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }

        $defaultCategories = [
            ['title' => 'TOTEXPO 2026', 'slug' => 'totexpo-2026', 'sort_order' => 1],
            ['title' => 'TOTEXPO Award', 'slug' => 'totexpo-award', 'sort_order' => 2],
            ['title' => 'Keynote', 'slug' => 'keynote', 'sort_order' => 3],
            ['title' => 'Exhibition', 'slug' => 'exhibition', 'sort_order' => 4],
            ['title' => 'Networking', 'slug' => 'networking', 'sort_order' => 5],
        ];
        foreach ($defaultCategories as $cat) {
            GalleryCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        if (GalleryItem::count() === 0) {
            $catMap = GalleryCategory::pluck('id', 'title');
            $categories = ['TOTEXPO 2026', 'TOTEXPO Award', 'Keynote', 'Exhibition'];
            for ($i = 1; $i <= 12; $i++) {
                $catTitle = $categories[($i - 1) % count($categories)];
                GalleryItem::create([
                    'gallery_category_id' => $catMap[$catTitle] ?? null,
                    'title' => 'Titans of Tech Conference & Expo Highlights #' . $i,
                    'category' => $catTitle,
                    'image_path' => sprintf('images/gallery/event-%02d.jpg', $i),
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
