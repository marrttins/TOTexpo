<?php

namespace Tests\Feature;

use App\Models\Speaker;
use App\Models\Sponsor;
use App\Models\TotEvent;
use App\Models\User;
use Database\Seeders\AdminAndSettingsSeeder;
use Database\Seeders\ConferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
}
