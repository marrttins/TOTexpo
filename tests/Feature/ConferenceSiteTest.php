<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConferenceSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\ConferenceSeeder::class);
        $this->seed(\Database\Seeders\AdminAndSettingsSeeder::class);
        $this->seed(\Database\Seeders\TotEventSeeder::class);
    }
    public function test_all_public_pages_load_successfully(): void
    {
        $routes = [
            '/',
            '/about',
            '/speakers',
            '/speakers?category=keynote',
            '/agenda',
            '/agenda?track=Keynote',
            '/expo',
            '/awards',
            '/gallery',
            '/register',
            '/contact',
            '/events/executive-fireside-chat',
            '/events/women-in-digital-inclusion-forum',
            '/events/next-gen-leaders-roundtable',
            '/events/tot-africa-awards',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }

        $this->get('/')
            ->assertSee('TRANSFORMING BUSINESS AROUND')
            ->assertSee('Nigeria')
            ->assertSee('OUR')
            ->assertSee('Executive Fireside Chat')
            ->assertSee('Women in Technology & Digital Inclusion Forum')
            ->assertSee('NextGen Leaders Roundtable')
            ->assertSee('Titans of Tech Africa Awards (TOTA)')
            ->assertSee('EVENT')
            ->assertSee('Morning Session')
            ->assertSee('23rd edition');

        $this->get('/agenda')
            ->assertSee('EVENT')
            ->assertSee('Morning Session')
            ->assertSee('Evening Session');
    }

    public function test_registration_persists_to_database(): void
    {
        $this->withSession(['register_captcha' => 9])
            ->post('/register', [
                'full_name' => 'Test Delegate',
                'email' => 'delegate@example.com',
                'phone' => '+2348000000001',
                'organization' => 'TechTV Test',
                'job_title' => 'Director',
                'ticket_type' => 'delegate',
                'notes' => 'Test note',
                'captcha' => 99,
            ])
            ->assertSessionHasErrors('captcha');

        $response = $this->withSession(['register_captcha' => 9])
            ->post('/register', [
                'full_name' => 'Test Delegate',
                'email' => 'delegate@example.com',
                'phone' => '+2348000000001',
                'organization' => 'TechTV Test',
                'job_title' => 'Director',
                'ticket_type' => 'delegate',
                'notes' => 'Test note',
                'captcha' => 9,
            ]);

        $response->assertRedirect('/register');
        $response->assertSessionHas('registration_success');
        $this->assertDatabaseHas('registrations', [
            'email' => 'delegate@example.com',
            'organization' => 'TechTV Test',
        ]);
    }

    public function test_contact_inquiry_persists_to_database(): void
    {
        $response = $this->withSession(['contact_captcha' => 7])
            ->post('/contact', [
                'name' => 'Test Partner',
                'email' => 'partner@example.com',
                'phone' => '+2348000000002',
                'organization' => 'Partner Corp',
                'inquiry_type' => 'sponsorship',
                'message' => 'Please share the 2027 sponsorship deck.',
                'captcha' => 7,
            ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('inquiries', [
            'email' => 'partner@example.com',
            'inquiry_type' => 'sponsorship',
        ]);
    }
}
