<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteSettingController extends Controller
{
    private array $textKeys = [
        'general' => ['site_title', 'site_subtitle', 'tagline'],
        'seo' => ['meta_title', 'meta_description', 'meta_keywords'],
        'scripts' => [
            'google_site_verification',
            'google_adsense_id',
            'google_analytics_id',
            'header_scripts',
            'body_scripts',
            'footer_scripts',
        ],
        'social' => [
            'social_facebook',
            'social_x',
            'social_linkedin',
            'social_instagram',
            'social_youtube',
            'social_tiktok',
            'social_whatsapp',
        ],
        'event' => [
            'event_edition', 'event_date', 'event_time', 'event_countdown_iso',
            'event_venue', 'convener_name', 'hero_title_highlight',
            'hero_title_rest', 'hero_description',
        ],
        'support' => ['support_email', 'support_phone', 'support_address', 'footer_about'],
    ];

    private array $imageKeys = [
        'logo_path',
        'favicon_path',
        'techtv_logo_path',
        'powered_by_logo_path',
        'hero_banner_path',
        'flier_image_path',
        'expo_banner_path',
        'awards_banner_path',
        'award_trophy_path',
        'about_hero_path',
        'contact_banner_path',
    ];

    public function edit()
    {
        $settings = SiteSetting::allAsArray();

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $imageRules = [];
        foreach ($this->imageKeys as $imageKey) {
            $imageRules[$imageKey] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:6144'];
        }
        $request->validate($imageRules);

        foreach ($this->textKeys as $group => $keys) {
            foreach ($keys as $key) {
                if ($request->has($key)) {
                    SiteSetting::setValue($key, $request->input($key), $group);
                }
            }
        }

        $uploadDir = public_path('uploads/settings');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($this->imageKeys as $imageKey) {
            if ($request->hasFile($imageKey) && $request->file($imageKey)->isValid()) {
                $old = SiteSetting::getValue($imageKey);
                if ($old && str_starts_with($old, 'uploads/settings/')) {
                    $oldPath = public_path($old);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $file = $request->file($imageKey);
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $filename = $imageKey . '-' . Str::random(8) . '.' . $ext;
                $file->move($uploadDir, $filename);
                SiteSetting::setValue($imageKey, 'uploads/settings/' . $filename, 'images');
            }
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Site settings, SEO, images, and support details updated successfully.');
    }

    public function deleteImage(string $key)
    {
        if (! in_array($key, $this->imageKeys, true)) {
            abort(404);
        }

        $current = SiteSetting::getValue($key);
        if ($current && str_starts_with($current, 'uploads/settings/')) {
            $fullPath = public_path($current);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        SiteSetting::setValue($key, null, 'images');

        return redirect()->route('admin.settings.edit')->with('success', 'Image removed successfully.');
    }
}
