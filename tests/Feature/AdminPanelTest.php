<?php

namespace Tests\Feature;

use App\Mail\BroadcastMail;
use App\Models\EventVideo;
use App\Models\GalleryCategory;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Sponsor;
use App\Models\TotEvent;
use App\Models\User;
use Database\Seeders\AdminAndSettingsSeeder;
use Database\Seeders\ConferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ConferenceSeeder::class);
        $this->seed(AdminAndSettingsSeeder::class);
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->get('/admin/speakers')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_access_all_management_pages(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@totexpo.com.ng',
            'password' => 'Totexpo@2026',
        ])->assertRedirect('/admin');

        $pages = [
            '/admin',
            '/admin/settings',
            '/admin/speakers',
            '/admin/speakers/create',
            '/admin/events',
            '/admin/events/create',
            '/admin/sessions',
            '/admin/sessions/create',
            '/admin/sponsors',
            '/admin/sponsors/create',
            '/admin/gallery',
            '/admin/awards',
            '/admin/awards/create',
            '/admin/registrations',
            '/admin/inquiries',
            '/admin/broadcast',
            '/admin/profile',
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_admin_can_update_settings_seo_tagline_and_logo(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/settings', [
            'site_title' => 'TOTEXPO UPDATED',
            'tagline' => 'New Quantum Tagline 2026',
            'meta_title' => 'Updated SEO Title',
            'support_email' => 'support@totexpo.com.ng',
            'logo_path' => UploadedFile::fake()->image('new-logo.png', 200, 80),
        ])->assertRedirect('/admin/settings');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'tagline',
            'value' => 'New Quantum Tagline 2026',
        ]);

        $this->get('/')->assertDontSee('TOTEXPO UPDATED')->assertSee('New Quantum Tagline 2026');

        $this->actingAs($admin)->delete('/admin/settings/image/logo_path')
            ->assertRedirect('/admin/settings');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'logo_path',
            'value' => null,
        ]);

        $this->get('/')->assertSee('TOTEXPO UPDATED');

        $this->actingAs($admin)->delete('/admin/settings/image/hero_banner_path')
            ->assertRedirect('/admin/settings');

        $this->get('/')->assertDontSee('shift-1.jpeg');

        $this->actingAs($admin)->delete('/admin/settings/image/flier_image_path')
            ->assertRedirect('/admin/settings');

        $this->get('/')->assertDontSee('tot-flier-2026.webp');

        $this->actingAs($admin)->delete('/admin/settings/image/awards_banner_path')
            ->assertRedirect('/admin/settings');

        $this->get('/awards')->assertDontSee('totaward-2026.jpeg');
    }

    public function test_admin_can_create_and_delete_speaker(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/speakers', [
            'name' => 'Dr. Ada Lovelace',
            'title' => 'Chief AI Architect',
            'organization' => 'Quantum Labs',
            'category' => 'keynote',
            'bio' => 'Pioneering computing.',
            'is_featured' => '1',
            'sort_order' => 99,
        ])->assertRedirect('/admin/speakers');

        $speaker = Speaker::where('name', 'Dr. Ada Lovelace')->first();
        $this->assertNotNull($speaker);

        $this->actingAs($admin)->delete("/admin/speakers/{$speaker->id}")
            ->assertRedirect('/admin/speakers');

        $this->assertDatabaseMissing('speakers', ['id' => $speaker->id]);
    }

    public function test_admin_can_create_edit_and_delete_event(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/events', [
            'title' => 'AI Sovereignty Summit',
            'subtitle' => 'Building Sovereign AI',
            'category' => 'TOTCE 2027',
            'date_label' => 'July 23, 2027',
            'time_label' => '11:00 AM',
            'venue' => 'Oriental Hotel, Lagos',
            'summary' => 'Deep dive on sovereign AI.',
            'description' => 'Full introduction text.',
            'highlights' => "Point 1\nPoint 2",
            'value_proposition' => 'Key takeaway.',
            'gallery_images' => [
                UploadedFile::fake()->image('gal1.jpg', 400, 300),
                UploadedFile::fake()->image('gal2.jpg', 400, 300),
            ],
        ])->assertRedirect('/admin/events');

        $event = TotEvent::where('slug', 'ai-sovereignty-summit')->first();
        $this->assertNotNull($event);
        $this->assertCount(2, $event->galleryImages);

        $this->get('/events/ai-sovereignty-summit')
            ->assertStatus(200)
            ->assertSee('AI Sovereignty Summit')
            ->assertSee('Key takeaway.')
            ->assertSee('Gallery');

        $firstImg = $event->galleryImages->first();
        $this->actingAs($admin)->delete("/admin/events/{$event->id}/gallery/{$firstImg->id}")
            ->assertRedirect("/admin/events/{$event->id}/edit");

        $this->assertCount(1, $event->fresh()->galleryImages);

        $this->actingAs($admin)->put("/admin/events/{$event->id}", [
            'title' => 'AI Sovereignty Summit Updated',
            'slug' => 'ai-sovereignty-summit',
            'category' => 'TOTCE 2027',
            'date_label' => 'July 23, 2027',
            'venue' => 'Oriental Hotel, Lagos',
            'summary' => 'Updated summary.',
            'description' => 'Updated description.',
        ])->assertRedirect('/admin/events');

        $this->assertDatabaseHas('tot_events', ['title' => 'AI Sovereignty Summit Updated']);

        $this->actingAs($admin)->delete("/admin/events/{$event->id}")
            ->assertRedirect('/admin/events');

        $this->assertDatabaseMissing('tot_events', ['id' => $event->id]);
    }

    public function test_admin_can_create_edit_and_delete_sponsor(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/sponsors', [
            'name' => 'Sovereign Cloud Ltd',
            'tier' => 'platinum',
            'website_url' => 'https://sovereigncloud.ng',
            'logo' => UploadedFile::fake()->image('sc-logo.png', 200, 80),
        ])->assertRedirect('/admin/sponsors');

        $sponsor = Sponsor::where('name', 'Sovereign Cloud Ltd')->first();
        $this->assertNotNull($sponsor);

        $this->get('/expo')
            ->assertStatus(200)
            ->assertSee('Sovereign Cloud Ltd');

        $this->actingAs($admin)->put("/admin/sponsors/{$sponsor->id}", [
            'name' => 'Sovereign Cloud Africa',
            'tier' => 'headline',
            'website_url' => 'https://sovereigncloud.ng',
        ])->assertRedirect('/admin/sponsors');

        $this->get('/expo')->assertSee('Sovereign Cloud Africa');

        $this->actingAs($admin)->delete("/admin/sponsors/{$sponsor->id}")
            ->assertRedirect('/admin/sponsors');

        $this->assertDatabaseMissing('sponsors', ['id' => $sponsor->id]);
    }

    public function test_admin_upload_rejects_non_jpg_png_webp_files(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/sponsors', [
            'name' => 'Bad File Sponsor',
            'tier' => 'gold',
            'logo' => UploadedFile::fake()->create('logo.gif', 100, 'image/gif'),
        ])->assertSessionHasErrors('logo');

        $this->actingAs($admin)->post('/admin/speakers', [
            'name' => 'Bad File Speaker',
            'title' => 'CTO',
            'organization' => 'Org',
            'category' => 'speaker',
            'image' => UploadedFile::fake()->create('portrait.svg', 50, 'image/svg+xml'),
        ])->assertSessionHasErrors('image');

        $this->actingAs($admin)->post('/admin/settings', [
            'logo_path' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('logo_path');
    }

    public function test_admin_can_send_broadcast_email(): void
    {
        Mail::fake();
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        Registration::create([
            'full_name' => 'Broadcast User 1',
            'email' => 'u1@example.com',
            'phone' => '+2348000000011',
            'organization' => 'Org 1',
            'ticket_type' => 'delegate',
            'reference_code' => 'TOT-2027-BC0001',
            'status' => 'confirmed',
        ]);
        Registration::create([
            'full_name' => 'Broadcast User 2',
            'email' => 'u2@example.com',
            'phone' => '+2348000000012',
            'organization' => 'Org 2',
            'ticket_type' => 'vip',
            'reference_code' => 'TOT-2027-BC0002',
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)->post('/admin/broadcast', [
            'audience' => 'registrations',
            'subject' => 'TOTEXPO 2027 Update',
            'message' => 'See you at Oriental Hotel!',
        ])->assertRedirect('/admin/broadcast')->assertSessionHas('success');

        Mail::assertSent(BroadcastMail::class, 2);

        $this->actingAs($admin)->post('/admin/broadcast', [
            'audience' => 'custom',
            'custom_emails' => '9jabaymall@gmail.com, test2@example.com',
            'subject' => 'Custom Test',
            'message' => 'Testing custom list.',
        ])->assertRedirect('/admin/broadcast')->assertSessionHas('success');

        Mail::assertSent(BroadcastMail::class, 4);
    }

    public function test_admin_can_create_rename_and_filter_gallery_categories(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/gallery/categories', [
            'title' => 'TOTEXPO 2027 Preview',
            'sort_order' => 10,
        ])->assertRedirect('/admin/gallery');

        $cat = GalleryCategory::where('title', 'TOTEXPO 2027 Preview')->first();
        $this->assertNotNull($cat);

        $this->actingAs($admin)->post('/admin/gallery', [
            'title' => 'Stage Highlight',
            'gallery_category_id' => $cat->id,
            'image' => UploadedFile::fake()->image('stage.jpg', 800, 600),
        ])->assertRedirect('/admin/gallery');

        $this->actingAs($admin)->put("/admin/gallery/categories/{$cat->id}", [
            'title' => 'TOTEXPO 2027 Renamed',
            'sort_order' => 10,
        ])->assertRedirect('/admin/gallery');

        $cat->refresh();
        $this->assertSame('TOTEXPO 2027 Renamed', $cat->title);

        $this->get('/gallery?category=' . $cat->slug)
            ->assertStatus(200)
            ->assertSee('TOTEXPO 2027 Renamed')
            ->assertSee('Stage Highlight');
    }

    public function test_admin_login_shows_logo_and_forgot_password_flow(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('images/logos/totce-logo.png')
            ->assertSee('Forgot password?');

        $this->get('/admin/forgot-password')
            ->assertStatus(200)
            ->assertSee('Send Password Reset Link');

        $this->post('/admin/forgot-password', [
            'email' => 'notanadmin@example.com',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/forgot-password', [
            'email' => 'admin@totexpo.com.ng',
        ])->assertSessionHas('status');
    }

    public function test_admin_can_update_profile_and_password(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->put('/admin/profile', [
            'name' => 'TOTEXPO Super Admin',
            'email' => 'superadmin@totexpo.com.ng',
            'phone' => '+2348012345678',
        ])->assertRedirect('/admin/profile')->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('TOTEXPO Super Admin', $admin->name);
        $this->assertSame('superadmin@totexpo.com.ng', $admin->email);
        $this->assertSame('+2348012345678', $admin->phone);

        $this->actingAs($admin)->put('/admin/profile/password', [
            'current_password' => 'WrongPassword',
            'password' => 'NewPass@2027',
            'password_confirmation' => 'NewPass@2027',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->put('/admin/profile/password', [
            'current_password' => 'Totexpo@2026',
            'password' => 'NewPass@2027',
            'password_confirmation' => 'NewPass@2027',
        ])->assertRedirect('/admin/profile')->assertSessionHas('success');
    }

    public function test_admin_can_save_tags_scripts_and_social_links(): void
    {
        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/settings', [
            'google_site_verification' => 'verify-token-2027',
            'google_adsense_id' => 'ca-pub-9876543210987654',
            'google_analytics_id' => 'G-TOTEXPO27',
            'header_scripts' => '<meta name="custom-head-tag" content="tot-head">',
            'body_scripts' => '<div id="custom-body-tag" data-active="1"></div>',
            'footer_scripts' => '<script>window.__totFooterTag = true;</script>',
            'social_facebook' => 'https://facebook.com/totexpo2027',
            'social_x' => 'https://x.com/totexpo2027',
            'social_linkedin' => 'https://linkedin.com/company/totexpo2027',
        ])->assertRedirect('/admin/settings')->assertSessionHas('success');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<meta name="google-site-verification" content="verify-token-2027">', false)
            ->assertSee('<meta name="google-adsense-account" content="ca-pub-9876543210987654">', false)
            ->assertSee('adsbygoogle.js?client=ca-pub-9876543210987654', false)
            ->assertSee('G-TOTEXPO27', false)
            ->assertSee('<meta name="custom-head-tag" content="tot-head">', false)
            ->assertSee('<div id="custom-body-tag" data-active="1"></div>', false)
            ->assertSee('window.__totFooterTag = true;', false)
            ->assertSee('https://facebook.com/totexpo2027', false)
            ->assertSee('https://x.com/totexpo2027', false)
            ->assertSee('https://linkedin.com/company/totexpo2027', false);
    }

    public function test_admin_can_add_and_delete_event_videos_and_public_pages_display_them(): void
    {
        $this->seed(\Database\Seeders\EventVideoSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('https://www.youtube.com/embed/j8vnhJpYDs0', false)
            ->assertSee('https://www.youtube.com/embed/ywaNOXeKuyE', false)
            ->assertSee('https://www.youtube.com/embed/UTjHhIazcwA', false)
            ->assertSee('https://www.youtube.com/embed/hh_taMnBVmI', false);

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('https://www.youtube.com/embed/j8vnhJpYDs0', false);

        $admin = User::where('email', 'admin@totexpo.com.ng')->first();

        $this->actingAs($admin)->post('/admin/videos', [
            'title' => 'Invalid Video',
            'youtube_url' => 'https://example.com/not-youtube',
        ])->assertSessionHasErrors('youtube_url');

        $this->actingAs($admin)->post('/admin/videos', [
            'title' => 'TOTEXPO 2027 Preview Clip',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'category' => 'Teaser',
            'sort_order' => 5,
        ])->assertRedirect('/admin/videos')->assertSessionHas('success');

        $video = EventVideo::where('youtube_id', 'dQw4w9WgXcQ')->first();
        $this->assertNotNull($video);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('TOTEXPO 2027 Preview Clip')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false);

        $this->actingAs($admin)->delete("/admin/videos/{$video->id}")
            ->assertRedirect('/admin/videos')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('event_videos', ['id' => $video->id]);
    }
}
