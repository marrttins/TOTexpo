@extends('admin.layout')

@section('title', 'Site Settings, SEO & Logos')
@section('page_title', 'Site Settings, Branding, SEO & Media')

@section('content')
    <style>
        .settings-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            border-bottom: 1px solid var(--metis-border);
            padding-bottom: 14px;
            margin-bottom: 22px;
        }
        .settings-tab {
            background: transparent;
            border: 1px solid var(--metis-border);
            color: var(--metis-muted);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.15s ease;
        }
        .settings-tab:hover {
            background: var(--metis-subtle);
            color: var(--metis-text);
        }
        .settings-tab.active {
            background: var(--metis-accent);
            border-color: var(--metis-accent);
            color: #ffffff;
        }
        .settings-panel { display: none; }
        .settings-panel.active { display: block; }
        .media-tile {
            background: var(--metis-subtle);
            border: 1px solid var(--metis-border);
            border-radius: 10px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .media-preview {
            height: 110px;
            background: var(--metis-surface);
            border: 1px solid var(--metis-border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .media-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        .media-preview.logo-fit img {
            object-fit: contain;
            padding: 8px;
        }
    </style>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="settings-tabs mb-0 pb-0 border-0" id="settingsTabs">
                <button type="button" class="settings-tab active" data-tab="brand"><i class="bi bi-palette"></i> Brand &amp; Logos</button>
                <button type="button" class="settings-tab" data-tab="event"><i class="bi bi-calendar-event"></i> Event &amp; Hero</button>
                <button type="button" class="settings-tab" data-tab="media"><i class="bi bi-images"></i> Banners &amp; Images</button>
                <button type="button" class="settings-tab" data-tab="seo"><i class="bi bi-search"></i> SEO &amp; Meta</button>
                <button type="button" class="settings-tab" data-tab="scripts"><i class="bi bi-code-slash"></i> Tags &amp; Scripts</button>
                <button type="button" class="settings-tab" data-tab="social"><i class="bi bi-share"></i> Social Media</button>
                <button type="button" class="settings-tab" data-tab="support"><i class="bi bi-headset"></i> Support &amp; Footer</button>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle"></i> Save All Settings
            </button>
        </div>

        <!-- TAB 1: BRAND & LOGOS -->
        <div class="settings-panel active" id="panel-brand">
            <div class="card">
                <h5 class="fw-bold mb-1">Brand Identity</h5>
                <p class="small text-secondary mb-4">When a Main Logo is uploaded, it replaces the Site Title in the header &amp; footer.</p>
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
                        <label class="form-label">Theme / Tagline</label>
                        <input class="form-control" type="text" name="tagline" value="{{ $settings['tagline'] ?? '' }}">
                    </div>
                </div>
            </div>

            <div class="card">
                <h5 class="fw-bold mb-1">Logos &amp; Favicon</h5>
                <p class="small text-secondary mb-4">Accepted formats: JPG, PNG, WEBP.</p>
                <div class="grid-3">
                    @foreach([
                        'logo_path' => ['label' => 'Main Site Logo', 'size' => 'Recommended: 300 × 90 px (PNG/WEBP, transparent)'],
                        'favicon_path' => ['label' => 'Browser Favicon', 'size' => 'Recommended: 64 × 64 px or 128 × 128 px (1:1 PNG)'],
                        'techtv_logo_path' => ['label' => 'Producer / TechTV Logo', 'size' => 'Recommended: 240 × 100 px (PNG/JPG)'],
                        'powered_by_logo_path' => ['label' => 'Footer "Powered By" Logo', 'size' => 'Footer • Recommended: 220 × 70 px (PNG/JPG)'],
                    ] as $key => $meta)
                        <div class="media-tile">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">{{ $meta['label'] }}</label>
                                    @if(!empty($settings[$key]))
                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteSettingImage('{{ route('admin.settings.image.delete', $key) }}')">Delete</button>
                                    @endif
                                </div>
                                <div class="media-preview logo-fit">
                                    @if(!empty($settings[$key]))
                                        <img src="{{ asset($settings[$key]) }}" alt="{{ $meta['label'] }}">
                                    @else
                                        <span class="small text-secondary">No image set</span>
                                    @endif
                                </div>
                            </div>
                            <input class="form-control form-control-sm" type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                            <div class="small text-secondary mt-2" style="font-size:11px;">{{ $meta['size'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 2: EVENT & HERO -->
        <div class="settings-panel" id="panel-event">
            <div class="card">
                <h5 class="fw-bold mb-1">Event Schedule &amp; Venue</h5>
                <p class="small text-secondary mb-4">Controls event dates, venue, and convener details across the website.</p>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">Edition / Pill Label</label>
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
            </div>

            <div class="card">
                <h5 class="fw-bold mb-1">Hero Headline &amp; Intro</h5>
                <p class="small text-secondary mb-4">Displayed at the top of the public homepage.</p>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Hero Title Highlight</label>
                        <input class="form-control" type="text" name="hero_title_highlight" value="{{ $settings['hero_title_highlight'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hero Title Rest (Optional)</label>
                        <input class="form-control" type="text" name="hero_title_rest" value="{{ $settings['hero_title_rest'] ?? '' }}">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Hero Description</label>
                    <textarea class="form-control" name="hero_description" rows="3">{{ $settings['hero_description'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- TAB 3: BANNERS & MEDIA -->
        <div class="settings-panel" id="panel-media">
            <div class="card">
                <h5 class="fw-bold mb-1">Page Banners &amp; Section Images</h5>
                <p class="small text-secondary mb-4">Upload JPG, PNG, or WEBP images, or delete any banner to fall back to clean brand gradients.</p>
                <div class="grid-3">
                    @foreach([
                        'hero_banner_path' => ['label' => 'Hero Background Banner', 'size' => 'Homepage Hero • Recommended: 1920 × 900 px (16:9 wide)'],
                        'flier_image_path' => ['label' => 'Flier Card Image', 'size' => 'Homepage Prologue • Recommended: 1024 × 691 px (3:2)'],
                        'expo_banner_path' => ['label' => 'Expo Showcase Banner', 'size' => '/expo Page • Recommended: 1200 × 800 px (3:2)'],
                        'awards_banner_path' => ['label' => 'Awards Page Banner', 'size' => '/awards Header • Recommended: 1920 × 600 px (Wide)'],
                        'award_trophy_path' => ['label' => 'Awards Trophy Image', 'size' => '/awards Page • Recommended: 800 × 800 px (1:1)'],
                        'about_hero_path' => ['label' => 'About Page Image', 'size' => '/about Page • Recommended: 1200 × 800 px (3:2)'],
                        'contact_banner_path' => ['label' => 'Contact Page Banner', 'size' => '/contact Page • Recommended: 1200 × 675 px (16:9)'],
                    ] as $key => $meta)
                        <div class="media-tile">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">{{ $meta['label'] }}</label>
                                    @if(!empty($settings[$key]))
                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteSettingImage('{{ route('admin.settings.image.delete', $key) }}')">Delete</button>
                                    @endif
                                </div>
                                <div class="media-preview">
                                    @if(!empty($settings[$key]))
                                        <img src="{{ asset($settings[$key]) }}" alt="{{ $meta['label'] }}">
                                    @else
                                        <span class="small text-secondary">No image set</span>
                                    @endif
                                </div>
                            </div>
                            <input class="form-control form-control-sm" type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                            <div class="small text-secondary mt-2" style="font-size:11px;">{{ $meta['size'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- TAB 4: SEO & META -->
        <div class="settings-panel" id="panel-seo">
            <div class="card">
                <h5 class="fw-bold mb-1">Search Engine Optimization (SEO)</h5>
                <p class="small text-secondary mb-4">Controls HTML title, meta description, and search keywords.</p>
                <div class="form-group">
                    <label class="form-label">Meta Title</label>
                    <input class="form-control" type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Meta Description</label>
                    <textarea class="form-control" name="meta_description" rows="3">{{ $settings['meta_description'] ?? '' }}</textarea>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Meta Keywords</label>
                    <input class="form-control" type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? '' }}">
                </div>
            </div>
        </div>

        <!-- TAB 5: TAGS, SHORTCODES & GOOGLE INTEGRATIONS -->
        <div class="settings-panel" id="panel-scripts">
            <div class="card">
                <h5 class="fw-bold mb-1">Google Search Console, AdSense &amp; Analytics</h5>
                <p class="small text-secondary mb-4">Enter just the ID/verification code or paste the full HTML tag — both are supported automatically.</p>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">Google Search Console Tag / Code</label>
                        <input class="form-control" type="text" name="google_site_verification" value="{{ $settings['google_site_verification'] ?? '' }}" placeholder='e.g. abc123... or <meta name="google-site-verification" ...>'>
                        <div class="small text-secondary mt-1" style="font-size:11px;">Injected inside <code>&lt;head&gt;</code> for domain/site ownership verification.</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Google AdSense Publisher ID / Tag</label>
                        <input class="form-control" type="text" name="google_adsense_id" value="{{ $settings['google_adsense_id'] ?? '' }}" placeholder="e.g. ca-pub-1234567890123456 or full script tag">
                        <div class="small text-secondary mt-1" style="font-size:11px;">Adds AdSense meta &amp; Auto-Ads script in <code>&lt;head&gt;</code>.</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Google Analytics / Tag Manager ID</label>
                        <input class="form-control" type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="e.g. G-XXXXXXXXXX, GTM-XXXXXXX, or full tag">
                        <div class="small text-secondary mt-1" style="font-size:11px;">Supports GA4 (<code>G-</code>), GTM (<code>GTM-</code>), or custom snippet.</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h5 class="fw-bold mb-1">Custom Header, Body &amp; Footer Tags / Shortcodes</h5>
                <p class="small text-secondary mb-4">Paste verification meta tags, tracking pixels (Meta/LinkedIn), chat widgets, or custom HTML/JS snippets into specific page sections.</p>
                <div class="form-group">
                    <label class="form-label">Header Scripts / Tags (injected before <code>&lt;/head&gt;</code>)</label>
                    <textarea class="form-control font-monospace" name="header_scripts" rows="4" placeholder="<!-- Custom <meta>, <link>, <script>, or verification tags -->">{{ $settings['header_scripts'] ?? '' }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Body Scripts / Shortcodes (injected right after <code>&lt;body&gt;</code>)</label>
                    <textarea class="form-control font-monospace" name="body_scripts" rows="4" placeholder="<!-- e.g. Google Tag Manager (noscript) or top-of-body embeds -->">{{ $settings['body_scripts'] ?? '' }}</textarea>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Footer Scripts / Tags (injected before <code>&lt;/body&gt;</code>)</label>
                    <textarea class="form-control font-monospace" name="footer_scripts" rows="4" placeholder="<!-- e.g. Live chat widgets, analytics, or custom footer scripts -->">{{ $settings['footer_scripts'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- TAB 6: SOCIAL MEDIA -->
        <div class="settings-panel" id="panel-social">
            <div class="card">
                <h5 class="fw-bold mb-1">Social Media Links &amp; Icons</h5>
                <p class="small text-secondary mb-4">Add your official social profile URLs. Active links automatically display as icons in the website footer and Organization SEO schema.</p>
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-facebook text-primary"></i> Facebook URL</label>
                        <input class="form-control" type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/totexpo">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-twitter-x"></i> X (Twitter) URL</label>
                        <input class="form-control" type="url" name="social_x" value="{{ $settings['social_x'] ?? '' }}" placeholder="https://x.com/totexpo">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-linkedin text-info"></i> LinkedIn URL</label>
                        <input class="form-control" type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/totexpo">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-instagram text-danger"></i> Instagram URL</label>
                        <input class="form-control" type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" placeholder="https://instagram.com/totexpo">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-youtube text-danger"></i> YouTube URL</label>
                        <input class="form-control" type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/@totexpo">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-tiktok"></i> TikTok URL</label>
                        <input class="form-control" type="url" name="social_tiktok" value="{{ $settings['social_tiktok'] ?? '' }}" placeholder="https://tiktok.com/@totexpo">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label"><i class="bi bi-whatsapp text-success"></i> WhatsApp Link</label>
                        <input class="form-control" type="url" name="social_whatsapp" value="{{ $settings['social_whatsapp'] ?? '' }}" placeholder="https://wa.me/2348000000000">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: SUPPORT & FOOTER -->
        <div class="settings-panel" id="panel-support">
            <div class="card">
                <h5 class="fw-bold mb-1">Secretariat Contact &amp; Footer</h5>
                <p class="small text-secondary mb-4">Displayed on the Contact page, Registration sidebar, and site Footer.</p>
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
                <div class="form-group mb-0">
                    <label class="form-label">Footer About Text</label>
                    <textarea class="form-control" name="footer_about" rows="3">{{ $settings['footer_about'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle"></i> Save All Settings
            </button>
        </div>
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

        document.querySelectorAll('#settingsTabs .settings-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('#settingsTabs .settings-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                const panel = document.getElementById('panel-' + this.dataset.tab);
                if (panel) panel.classList.add('active');
            });
        });
    </script>
@endsection
