@extends('admin.layout')

@section('title', 'Site Settings, SEO & Logos')
@section('page_title', 'Site Settings, Branding, SEO & Images')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="card">
            <h3 style="margin-top:0; color:var(--orange);">1. Brand, Tagline &amp; Logos</h3>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Site Title</label>
                    <input class="form-control" type="text" name="site_title" value="{{ $settings['site_title'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Site Subtitle</label>
                    <input class="form-control" type="text" name="site_subtitle" value="{{ $settings['site_subtitle'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tagline</label>
                    <input class="form-control" type="text" name="tagline" value="{{ $settings['tagline'] ?? '' }}">
                </div>
            </div>
            <div class="grid-3">
                @foreach([
                    'logo_path' => 'Main Site Logo',
                    'favicon_path' => 'Favicon',
                    'techtv_logo_path' => 'TechTV / Producer Logo',
                ] as $key => $label)
                    <div class="form-group">
                        <label class="form-label">{{ $label }}</label>
                        @if(!empty($settings[$key]))
                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                                <img src="{{ asset($settings[$key]) }}" alt="{{ $label }}" style="height:48px; background:#fff; padding:4px; border-radius:6px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteSettingImage('{{ route('admin.settings.image.delete', $key) }}')">Delete</button>
                            </div>
                        @else
                            <div style="font-size:12px; color:var(--muted); margin-bottom:8px;">No image set</div>
                        @endif
                        <input class="form-control" type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; color:var(--orange);">2. SEO &amp; Meta Tags</h3>
            <div class="form-group">
                <label class="form-label">Meta Title</label>
                <input class="form-control" type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control" name="meta_description" rows="2">{{ $settings['meta_description'] ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Meta Keywords</label>
                <input class="form-control" type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}">
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; color:var(--orange);">3. Event Details &amp; Hero Copy</h3>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Edition Label</label>
                    <input class="form-control" type="text" name="event_edition" value="{{ $settings['event_edition'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Event Date</label>
                    <input class="form-control" type="text" name="event_date" value="{{ $settings['event_date'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Event Time</label>
                    <input class="form-control" type="text" name="event_time" value="{{ $settings['event_time'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Venue</label>
                    <input class="form-control" type="text" name="event_venue" value="{{ $settings['event_venue'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Convener</label>
                    <input class="form-control" type="text" name="convener_name" value="{{ $settings['convener_name'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Countdown Target (ISO 8601)</label>
                    <input class="form-control" type="text" name="event_countdown_iso" value="{{ $settings['event_countdown_iso'] ?? '' }}">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Hero Title Highlight</label>
                    <input class="form-control" type="text" name="hero_title_highlight" value="{{ $settings['hero_title_highlight'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Hero Title Rest</label>
                    <input class="form-control" type="text" name="hero_title_rest" value="{{ $settings['hero_title_rest'] ?? '' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Hero Description</label>
                <textarea class="form-control" name="hero_description" rows="3">{{ $settings['hero_description'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; color:var(--orange);">4. Banners &amp; Section Images</h3>
            <div class="grid-3">
                @foreach([
                    'hero_banner_path' => 'Hero Background Banner',
                    'flier_image_path' => 'Hero Flier Card Image',
                    'expo_banner_path' => 'Expo Highlight Banner',
                    'awards_banner_path' => 'Awards Highlight Banner',
                    'award_trophy_path' => 'Awards Trophy Image',
                    'about_hero_path' => 'About Page Image',
                    'contact_banner_path' => 'Contact Page Banner',
                ] as $key => $label)
                    <div class="form-group">
                        <label class="form-label">{{ $label }}</label>
                        @if(!empty($settings[$key]))
                            <img src="{{ asset($settings[$key]) }}" alt="{{ $label }}" style="width:100%; height:110px; object-fit:cover; border-radius:8px; margin-bottom:8px;">
                            <div style="margin-bottom:8px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteSettingImage('{{ route('admin.settings.image.delete', $key) }}')">Delete Image</button>
                            </div>
                        @else
                            <div style="font-size:12px; color:var(--muted); margin-bottom:8px;">No image set</div>
                        @endif
                        <input class="form-control" type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; color:var(--orange);">5. Support &amp; Contact Details</h3>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Support Email</label>
                    <input class="form-control" type="email" name="support_email" value="{{ $settings['support_email'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Support Phone</label>
                    <input class="form-control" type="text" name="support_phone" value="{{ $settings['support_phone'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Venue / Support Address</label>
                    <input class="form-control" type="text" name="support_address" value="{{ $settings['support_address'] ?? '' }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Footer About Text</label>
                <textarea class="form-control" name="footer_about" rows="2">{{ $settings['footer_about'] ?? '' }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="padding:14px 32px; font-size:15px;">Save All Settings</button>
    </form>

    <form id="deleteImageForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <script>
        function deleteSettingImage(actionUrl) {
            if (!confirm('Remove this image from site settings?')) return;
            const form = document.getElementById('deleteImageForm');
            form.action = actionUrl;
            form.submit();
        }
    </script>
@endsection
