<?php

namespace Database\Seeders;

use App\Models\AwardCategory;
use App\Models\ConferenceSession;
use App\Models\Speaker;
use App\Models\Sponsor;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        Speaker::truncate();
        ConferenceSession::truncate();
        Sponsor::truncate();
        AwardCategory::truncate();

        $speakers = [
            [
                'name' => 'Dr. Bosun Tijani',
                'title' => 'Honourable Minister',
                'organization' => 'Federal Ministry of Communications, Innovation & Digital Economy',
                'category' => 'keynote',
                'bio' => 'Leading Nigeria\'s digital economy blueprint, broadband expansion, and national AI & innovation policy.',
                'image_path' => 'images/speakers/speaker-1.jpeg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Dr. Aminu Maida',
                'title' => 'Executive Vice Chairman / CEO',
                'organization' => 'Nigerian Communications Commission (NCC)',
                'category' => 'keynote',
                'bio' => 'Driving telecoms regulatory excellence, quality of service, and resilient broadband infrastructure across Nigeria.',
                'image_path' => 'images/speakers/dr-aminu-maida.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Kashifu Inuwa Abdullahi',
                'title' => 'Director General / CEO',
                'organization' => 'National Information Technology Development Agency (NITDA)',
                'category' => 'keynote',
                'bio' => 'Championing digital literacy, startup ecosystem growth, and emerging technology adoption nationwide.',
                'image_path' => 'images/speakers/speaker-2.jpeg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Engr. Abisoye Coker-Odusote',
                'title' => 'Director General / CEO',
                'organization' => 'National Identity Management Commission (NIMC)',
                'category' => 'keynote',
                'bio' => 'Transforming national digital identity infrastructure for secure financial and public-sector inclusion.',
                'image_path' => 'images/speakers/speaker-3.jpeg',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Dr. Chimezie Amadi',
                'title' => 'Honourable Commissioner for Digital Economy',
                'organization' => 'Imo State Ministry of Digital Economy & E-Government',
                'category' => 'speaker',
                'bio' => 'Pioneering sub-national digital skills transformation and smart governance initiatives.',
                'image_path' => 'images/speakers/dr-chimezie-amadi.jpg',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Tim Akano',
                'title' => 'MD / CEO',
                'organization' => 'New Horizons Nigeria',
                'category' => 'speaker',
                'bio' => 'Veteran ICT capacity-building leader empowering African youth with global technology certifications.',
                'image_path' => 'images/speakers/tim-akano.jpg',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Oreoluwa Lesi',
                'title' => 'Founder & Executive Director',
                'organization' => 'Women\'s Technology Empowerment Centre (W.TEC)',
                'category' => 'panelist',
                'bio' => 'Advocating for gender inclusion in STEM, software engineering, and digital entrepreneurship.',
                'image_path' => 'images/speakers/oreoluwa-lesi.jpg',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Engr. Makinwa Adetoro',
                'title' => 'Chief Technical Officer',
                'organization' => 'Telecom & Infrastructure Leader',
                'category' => 'panelist',
                'bio' => 'Specialist in carrier-grade fibre networks, cloud interconnectivity, and resilient enterprise systems.',
                'image_path' => 'images/speakers/engr-makinwa-adetoro.jpg',
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Tinuade Oguntuyi',
                'title' => 'Head of Network Operations & Peering',
                'organization' => 'Digital Infrastructure & Cloud Exchange',
                'category' => 'panelist',
                'bio' => 'Driving internet exchange peering, low-latency routing, and regional interconnection in West Africa.',
                'image_path' => 'images/speakers/tinuade-oguntuyi.jpg',
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'name' => 'Deepak K. Mehta',
                'title' => 'Enterprise Technology Executive',
                'organization' => 'Global Telecom & ICT Solutions',
                'category' => 'panelist',
                'bio' => 'Advising telecom operators and enterprises on AI-driven automation and network modernization.',
                'image_path' => 'images/speakers/deepak-k-mehta.jpg',
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'name' => 'Chike Ajuzie',
                'title' => 'Digital Transformation Strategist',
                'organization' => 'Enterprise Connectivity & Cloud',
                'category' => 'panelist',
                'bio' => 'Helping West African enterprises scale securely with hybrid cloud and high-capacity broadband.',
                'image_path' => 'images/speakers/chike-ajuzie.jpg',
                'is_featured' => false,
                'sort_order' => 11,
            ],
            [
                'name' => 'Deborah Enyone Oni',
                'title' => 'Cybersecurity & Data Governance Lead',
                'organization' => 'Digital Trust & Compliance',
                'category' => 'panelist',
                'bio' => 'Focusing on enterprise cyber resilience, NDPA compliance, and AI risk governance.',
                'image_path' => 'images/speakers/deborah-enyone-oni.jpg',
                'is_featured' => false,
                'sort_order' => 12,
            ],
            [
                'name' => 'Amos Emmanuel',
                'title' => 'Founder & Chief Innovation Officer',
                'organization' => 'Programos Software Group',
                'category' => 'speaker',
                'bio' => 'Building indigenous enterprise software and capital-market technology platforms.',
                'image_path' => 'images/speakers/amos-emmanuel.jpg',
                'is_featured' => false,
                'sort_order' => 13,
            ],
            [
                'name' => 'Chidi Ibisi',
                'title' => 'Executive Director, Business Development',
                'organization' => 'Broadband & Digital Services',
                'category' => 'panelist',
                'bio' => 'Expanding last-mile fibre connectivity for SMEs, campuses, and smart estates.',
                'image_path' => 'images/speakers/chidi-ibisi.jpg',
                'is_featured' => false,
                'sort_order' => 14,
            ],
            [
                'name' => 'Linda Obi',
                'title' => 'Web3 & Emerging Tech Advisor',
                'organization' => 'Africa Digital Innovation Hub',
                'category' => 'panelist',
                'bio' => 'Exploring programmable finance, tokenization, and decentralized identity across Africa.',
                'image_path' => 'images/speakers/linda-obi.jpg',
                'is_featured' => false,
                'sort_order' => 15,
            ],
            [
                'name' => 'Reuben Oshomah',
                'title' => 'Vice President, Enterprise Connectivity',
                'organization' => 'Telecoms & Infrastructure',
                'category' => 'panelist',
                'bio' => 'Delivering mission-critical enterprise connectivity and managed network services.',
                'image_path' => 'images/speakers/reuben-oshomah.jpg',
                'is_featured' => false,
                'sort_order' => 16,
            ],
            [
                'name' => 'Lanre Ore',
                'title' => 'Chief Executive Officer',
                'organization' => 'Fibre & Broadband Infrastructure',
                'category' => 'panelist',
                'bio' => 'Accelerating metro fibre deployment and high-speed residential broadband.',
                'image_path' => 'images/speakers/lanre-ore.jpg',
                'is_featured' => false,
                'sort_order' => 17,
            ],
            [
                'name' => 'Tola Yusuf',
                'title' => 'Digital Policy & Media Strategist',
                'organization' => 'Tech Ecosystem Advisory',
                'category' => 'panelist',
                'bio' => 'Connecting regulators, founders, and media to amplify Africa\'s technology story.',
                'image_path' => 'images/speakers/tola-yusuf.jpg',
                'is_featured' => false,
                'sort_order' => 18,
            ],
        ];

        foreach ($speakers as $speaker) {
            Speaker::create($speaker);
        }

        $sessions = [
            [
                'title' => 'Accreditation, Networking Breakfast & Expo Doors Open',
                'description' => 'Delegate check-in, VIP lounge access, and opening of the Interactive Technology Exhibition Hall.',
                'track' => 'Networking & Expo',
                'start_time' => '09:00 AM',
                'end_time' => '10:00 AM',
                'speaker_name' => 'TOTEXPO Protocol Team',
                'speaker_role' => 'Event Operations',
                'stage' => 'Grand Foyer & Expo Hall, Oriental Hotel',
                'sort_order' => 1,
            ],
            [
                'title' => 'Opening Keynote: Quantum Shift — Shaping Nigeria\'s Digital Future',
                'description' => 'Setting the strategic vision for coordinated, system-wide digital transformation across policy, AI, and broadband infrastructure.',
                'track' => 'Keynote',
                'start_time' => '10:00 AM',
                'end_time' => '10:45 AM',
                'speaker_name' => 'Dr. Bosun Tijani & Don Pedro Aganbi',
                'speaker_role' => 'Hon. Minister of Communications & TOTEXPO Convener',
                'stage' => 'Main Ballroom, Oriental Hotel',
                'sort_order' => 2,
            ],
            [
                'title' => 'Regulatory Roundtable: Telecoms Resilience, 5G & Universal Broadband',
                'description' => 'How regulators and operators are unlocking spectrum, fibre right-of-way, and quality-of-service benchmarks for 2026 and beyond.',
                'track' => 'Infrastructure',
                'start_time' => '10:50 AM',
                'end_time' => '11:45 AM',
                'speaker_name' => 'Dr. Aminu Maida & Telecom Executives',
                'speaker_role' => 'EVC/CEO, Nigerian Communications Commission (NCC)',
                'stage' => 'Main Ballroom, Oriental Hotel',
                'sort_order' => 3,
            ],
            [
                'title' => 'AI, Sovereign Cloud & Emerging Tech Frontiers in Africa',
                'description' => 'Deploying practical Artificial Intelligence, local data centers, and sovereign compute to power enterprise productivity.',
                'track' => 'AI & Emerging Tech',
                'start_time' => '11:50 AM',
                'end_time' => '12:45 PM',
                'speaker_name' => 'Kashifu Inuwa Abdullahi & Panelists',
                'speaker_role' => 'DG/CEO, NITDA',
                'stage' => 'Main Ballroom, Oriental Hotel',
                'sort_order' => 4,
            ],
            [
                'title' => 'Interactive Expo Showcase & Executive Luncheon',
                'description' => 'Live product demos across AI, AR/VR, cybersecurity, smart devices, and enterprise connectivity booths.',
                'track' => 'Networking & Expo',
                'start_time' => '12:45 PM',
                'end_time' => '02:00 PM',
                'speaker_name' => 'Exhibitors & Sponsors',
                'speaker_role' => 'MTN, ipNX, Digital Realty, itel, FiberOne & More',
                'stage' => 'Exhibition Arena, Oriental Hotel',
                'sort_order' => 5,
            ],
            [
                'title' => 'Cybersecurity, Digital Identity & Data Protection at Scale',
                'description' => 'Securing Nigeria\'s digital public infrastructure, enterprise networks, and citizen data in an era of AI-powered threats.',
                'track' => 'Cybersecurity',
                'start_time' => '02:00 PM',
                'end_time' => '03:00 PM',
                'speaker_name' => 'Engr. Abisoye Coker-Odusote & Deborah Enyone Oni',
                'speaker_role' => 'DG/CEO, NIMC & Cybersecurity Panel',
                'stage' => 'Main Ballroom, Oriental Hotel',
                'sort_order' => 6,
            ],
            [
                'title' => 'Programmable Finance, Fintech Inclusion & Enterprise Software',
                'description' => 'Next-generation payment rails, open banking, and indigenous software engineering driving cross-border commerce.',
                'track' => 'Fintech & Policy',
                'start_time' => '03:05 PM',
                'end_time' => '04:00 PM',
                'speaker_name' => 'Amos Emmanuel, Linda Obi & Industry Leaders',
                'speaker_role' => 'Fintech & Software Innovation Panel',
                'stage' => 'Main Ballroom, Oriental Hotel',
                'sort_order' => 7,
            ],
            [
                'title' => 'Red Carpet Reception & Titans of Tech Africa Awards Gala 2026',
                'description' => 'The "Tech Industry Grammys" — celebrating Africa\'s foremost digital pioneers, telecoms trailblazers, and Lifetime Achievement honorees.',
                'track' => 'TOT Awards',
                'start_time' => '06:00 PM',
                'end_time' => '09:30 PM',
                'speaker_name' => 'TOT Awards Jury & Honorees',
                'speaker_role' => 'Titans of Tech Africa Awards Gala',
                'stage' => 'Grand Ballroom, Oriental Hotel',
                'sort_order' => 8,
            ],
        ];

        foreach ($sessions as $session) {
            ConferenceSession::create($session);
        }

        $sponsors = [
            ['name' => 'MTN Nigeria', 'tier' => 'headline', 'logo_path' => 'images/sponsors/mtn.jpg', 'website_url' => 'https://www.mtn.ng', 'sort_order' => 1],
            ['name' => 'Nigerian Communications Commission (NCC)', 'tier' => 'headline', 'logo_path' => 'images/sponsors/ncc.jpg', 'website_url' => 'https://www.ncc.gov.ng', 'sort_order' => 2],
            ['name' => 'ipNX Nigeria', 'tier' => 'platinum', 'logo_path' => 'images/sponsors/ipnx.jpg', 'website_url' => 'https://www.ipnxnigeria.net', 'sort_order' => 3],
            ['name' => 'Digital Realty', 'tier' => 'platinum', 'logo_path' => 'images/sponsors/digital-realty.png', 'website_url' => 'https://www.digitalrealty.com', 'sort_order' => 4],
            ['name' => 'itel Mobile', 'tier' => 'platinum', 'logo_path' => 'images/sponsors/itel.png', 'website_url' => 'https://www.itel-life.com', 'sort_order' => 5],
            ['name' => 'FiberOne Broadband', 'tier' => 'gold', 'logo_path' => 'images/sponsors/fiberone.jpg', 'website_url' => 'https://fiberonebroadband.com', 'sort_order' => 6],
            ['name' => 'Infratel Africa', 'tier' => 'gold', 'logo_path' => 'images/sponsors/infratel.png', 'website_url' => '#', 'sort_order' => 7],
            ['name' => 'PrimeTech', 'tier' => 'gold', 'logo_path' => 'images/sponsors/primetech.jpg', 'website_url' => '#', 'sort_order' => 8],
            ['name' => 'SwissTrade', 'tier' => 'gold', 'logo_path' => 'images/sponsors/swisstrade.jpg', 'website_url' => '#', 'sort_order' => 9],
            ['name' => 'File Solutions', 'tier' => 'partner', 'logo_path' => 'images/sponsors/filesolutions.jpg', 'website_url' => '#', 'sort_order' => 10],
            ['name' => 'AlphaTech', 'tier' => 'partner', 'logo_path' => 'images/sponsors/alphatech.jpg', 'website_url' => '#', 'sort_order' => 11],
            ['name' => 'Dunatos', 'tier' => 'partner', 'logo_path' => 'images/sponsors/dunatos.jpg', 'website_url' => '#', 'sort_order' => 12],
            ['name' => 'Tecpoint', 'tier' => 'partner', 'logo_path' => 'images/sponsors/tecpoint.jpg', 'website_url' => '#', 'sort_order' => 13],
            ['name' => 'NFIC', 'tier' => 'partner', 'logo_path' => 'images/sponsors/nfic.jpg', 'website_url' => '#', 'sort_order' => 14],
            ['name' => 'New Horizons', 'tier' => 'partner', 'logo_path' => 'images/sponsors/horizons.jpg', 'website_url' => '#', 'sort_order' => 15],
            ['name' => 'Beacon', 'tier' => 'media', 'logo_path' => 'images/sponsors/beacon.jpg', 'website_url' => '#', 'sort_order' => 16],
            ['name' => 'Invest', 'tier' => 'media', 'logo_path' => 'images/sponsors/invest.jpg', 'website_url' => '#', 'sort_order' => 17],
            ['name' => 'Telecom', 'tier' => 'media', 'logo_path' => 'images/sponsors/telecom.jpg', 'website_url' => '#', 'sort_order' => 18],
            ['name' => 'Women Who Code', 'tier' => 'partner', 'logo_path' => 'images/sponsors/women-who-code.jpg', 'website_url' => '#', 'sort_order' => 19],
        ];

        foreach ($sponsors as $sponsor) {
            Sponsor::create($sponsor);
        }

        $awards = [
            [
                'name' => 'Lifetime Achievement Award in Tech & Computer Science',
                'sector' => 'Hall of Fame',
                'description' => 'Honoring iconic pioneers whose decades of leadership laid the foundation for Africa\'s digital revolution.',
                'past_winner' => 'Prof. Adenike Osofisan',
                'year' => '2026',
                'sort_order' => 1,
            ],
            [
                'name' => 'Broadband & Fibre Connectivity Company of the Year',
                'sector' => 'Telecommunications',
                'description' => 'Recognizing excellence in high-speed fibre deployment, uptime reliability, and enterprise broadband expansion.',
                'past_winner' => 'ipNX Nigeria',
                'year' => '2026',
                'sort_order' => 2,
            ],
            [
                'name' => 'Digital Infrastructure & Data Center Leader',
                'sector' => 'Cloud & Infrastructure',
                'description' => 'Celebrating mission-critical colocation, sovereign cloud readiness, and green data center innovation.',
                'past_winner' => 'Digital Realty',
                'year' => '2026',
                'sort_order' => 3,
            ],
            [
                'name' => 'AI & Emerging Technology Innovator of the Year',
                'sector' => 'Artificial Intelligence',
                'description' => 'Awarded to organizations building transformative AI products, automation platforms, and local language models.',
                'past_winner' => 'Open for 2026 Nominations',
                'year' => '2026',
                'sort_order' => 4,
            ],
            [
                'name' => 'Cybersecurity & Digital Trust Excellence Award',
                'sector' => 'Cybersecurity',
                'description' => 'Honoring leaders protecting critical national infrastructure, financial rails, and enterprise data.',
                'past_winner' => 'Open for 2026 Nominations',
                'year' => '2026',
                'sort_order' => 5,
            ],
            [
                'name' => 'Women in Tech Leadership & Advocacy Award',
                'sector' => 'Ecosystem Impact',
                'description' => 'Celebrating women executives, founders, and organizations accelerating gender equity in African tech.',
                'past_winner' => 'W.TEC / Industry Pioneers',
                'year' => '2026',
                'sort_order' => 6,
            ],
        ];

        foreach ($awards as $award) {
            AwardCategory::create($award);
        }
    }
}
