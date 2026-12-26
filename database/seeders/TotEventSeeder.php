<?php

namespace Database\Seeders;

use App\Models\TotEvent;
use Illuminate\Database\Seeder;

class TotEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'slug' => 'executive-fireside-chat',
                'title' => 'Executive Fireside Chat',
                'subtitle' => 'THE SOVEREIGNTY QUESTION: WHO CONTROLS NIGERIA’S DIGITAL FUTURE?',
                'category' => 'TOTCE 2027 | DIGITAL SOVEREIGNTY',
                'date_label' => 'July 23, 2027',
                'time_label' => 'Morning Session • 9:00 AM – 4:00 PM',
                'venue' => 'Oriental Hotel, Lekki, Lagos',
                'image_path' => 'images/events/executive-fireside-chat.jpeg',
                'summary' => 'Influential policymakers, technology leaders and industry stakeholders in a compelling conversation on digital sovereignty and Nigeria’s position in the global digital economy.',
                'description' => "As digital technologies redefine economies, national security and global power, the question of who controls the digital ecosystem has never been more important.\n\nFrom data and digital infrastructure to artificial intelligence, cloud computing and financial technology, Nigeria’s digital future will depend on the choices we make today.\n\nThe Executive Fireside Chat brings together influential policymakers, technology leaders and industry stakeholders for a compelling conversation on digital sovereignty, strategic independence and Nigeria’s position in the evolving global digital economy.",
                'highlights' => "Contribute to conversations influencing policy, investment and industry direction.\nBuild strategic relationships and partnerships across the digital ecosystem.\nEngage with policymakers, industry captains and technology decision-makers.\nExplore emerging opportunities in digital infrastructure, AI, cloud and data economies.",
                'value_proposition' => "Participants will gain valuable perspectives, connect with key decision-makers, discover emerging opportunities and contribute to shaping the conversations that will define Nigeria’s digital sovereignty.\n\nBe in the room where Nigeria’s digital future is discussed, challenged and shaped.",
                'accent_color' => '#F97316',
                'sort_order' => 1,
            ],
            [
                'slug' => 'women-in-digital-inclusion-forum',
                'title' => 'Women in Technology & Digital Inclusion Forum',
                'subtitle' => 'EMPOWERING WOMEN, SECURING NIGERIA’S DIGITAL FUTURE',
                'category' => 'TOTCE 2027 | DIGITAL SOVEREIGNTY',
                'date_label' => 'July 23, 2027',
                'time_label' => 'Morning Session • 9:00 AM – 4:00 PM',
                'venue' => 'Oriental Hotel, Lekki, Lagos',
                'image_path' => 'images/gallery/event-03.jpg',
                'summary' => 'Bringing together influential women leaders, policymakers, technology executives, entrepreneurs and development stakeholders to advance women’s participation in Nigeria’s digital ecosystem.',
                'description' => "Nigeria’s digital future cannot be fully secured without the active participation, leadership and empowerment of women.\n\nAs technology transforms industries, economies and societies, bridging the gender digital divide is essential to building an inclusive, innovative and competitive digital economy.\n\nThe Women in Technology & Digital Inclusion Forum brings together influential women leaders, policymakers, technology executives, entrepreneurs and development stakeholders to explore opportunities, address barriers and advance women’s participation in Nigeria’s digital ecosystem.",
                'highlights' => "Gain insights from influential women shaping the technology landscape.\nConnect with policymakers, industry leaders, investors and innovators.\nDiscover opportunities in technology entrepreneurship, leadership and digital careers.\nExplore strategies for bridging the gender digital divide.\nBuild meaningful partnerships, networks and collaborations.\nContribute to conversations advancing women’s economic empowerment and digital inclusion.",
                'value_proposition' => "This is more than a conversation about women and technology. It is a platform for empowerment, visibility, opportunity and influence.\n\nParticipants will gain strategic insights, access valuable networks, discover emerging opportunities and contribute to building a digital ecosystem where women are not merely participants but creators, innovators, decision-makers and leaders.\n\nBe part of the movement empowering women and shaping a more inclusive digital future for Nigeria.",
                'accent_color' => '#EC008C',
                'sort_order' => 2,
            ],
            [
                'slug' => 'next-gen-leaders-roundtable',
                'title' => 'NextGen Leaders Roundtable',
                'subtitle' => 'YOUTH, INNOVATION & THE NEW DIGITAL ECONOMY',
                'category' => 'TOTCE 2027 | DIGITAL SOVEREIGNTY',
                'date_label' => 'July 23, 2027',
                'time_label' => 'Morning Session • 9:00 AM – 4:00 PM',
                'venue' => 'Oriental Hotel, Lekki, Lagos',
                'image_path' => 'images/gallery/event-07.jpg',
                'summary' => 'Bringing together young technology leaders, entrepreneurs, innovators, policymakers and industry stakeholders to examine how youth-led innovation can accelerate Nigeria’s digital transformation.',
                'description' => "The future of Nigeria’s digital economy will be shaped by the ideas, creativity and innovations of today’s young generation.\n\nAs emerging technologies create new industries, business models and opportunities, young people must move beyond being consumers of technology to becoming creators, innovators, entrepreneurs and leaders.\n\nThe NextGen Leaders Roundtable brings together young technology leaders, entrepreneurs, innovators, policymakers and industry stakeholders to explore opportunities, exchange ideas and examine how youth-led innovation can accelerate Nigeria’s digital transformation.",
                'highlights' => "Connect with influential young leaders, innovators and industry decision-makers.\nDiscover emerging opportunities in technology, entrepreneurship and the digital economy.\nGain insights into AI, emerging technologies, digital skills and future careers.\nExplore pathways to funding, investment, mentorship and business growth.\nShowcase ideas, innovations and youth-led solutions.\nBuild strategic networks, partnerships and collaborative opportunities.",
                'value_proposition' => "This is more than a youth conversation. It is a platform for ideas, access, visibility and opportunity.\n\nParticipants will gain valuable industry insights, connect with potential mentors and partners, discover emerging opportunities and contribute to shaping a digital economy where young Nigerians are not just beneficiaries of innovation but active creators of value, technology and economic growth.\n\nBe in the room where the next generation of digital leaders, innovators and entrepreneurs shape what comes next.",
                'accent_color' => '#1D4ED8',
                'sort_order' => 3,
            ],
            [
                'slug' => 'tot-africa-awards',
                'title' => 'Titans of Tech Africa Awards (TOTA)',
                'subtitle' => '23 YEARS OF CELEBRATING TECHNOLOGY EXCELLENCE',
                'category' => 'TOTCE 2027 | 23RD EDITION',
                'date_label' => 'July 23, 2027',
                'time_label' => 'Evening Session • 6:00 PM – 8:00 PM',
                'venue' => 'Grand Ballroom, Oriental Hotel, Lekki, Lagos',
                'image_path' => 'images/banners/totaward-2026.jpeg',
                'summary' => 'Popularly regarded as Nigeria’s Tech Industry Grammy — 23 editions and over two decades of celebrating pioneers, innovators, icons, and institutions shaping Africa’s technology landscape.',
                'description' => "Popularly regarded as Nigeria’s Tech Industry Grammy, the Titans of Tech Africa Awards (TOTA) is one of Nigeria’s longest-running platforms for recognising, honouring and celebrating excellence in the technology industry.\n\nNow in its 23rd edition, TOTA represents over two decades of an enduring commitment to spotlighting the pioneers, innovators, visionaries, industry icons, organisations and institutions shaping the technology landscape.\n\nOver the years, the Awards have remained committed to recognising outstanding individuals and organisations whose ideas, innovations, leadership and technological contributions are transforming industries, advancing the digital economy and improving the quality of life in society.\n\nBeyond celebrating achievements, TOTA serves as a platform for preserving industry legacies, inspiring the next generation of innovators, promoting excellence and recognising the transformative power of technology in driving economic growth and societal advancement.\n\nAs it evolves into a broader African platform, TOTA continues to celebrate the people, ideas and institutions moving the continent’s technology ecosystem forward.",
                'highlights' => "Red carpet and corporate networking.\nAwards presentation.\nCorporate recognition.\nSpecial industry honours.\nDinner and entertainment.\nExecutive networking and celebration.",
                'value_proposition' => "23 Editions. Over Two Decades. One Enduring Commitment to Technology Excellence.\n\nTOTA is more than just an awards ceremony. It is a legacy of recognition, a celebration of innovation and a tribute to the people shaping Africa’s digital future.",
                'external_url' => 'https://www.titansoftechawards.com',
                'accent_color' => '#E9A824',
                'sort_order' => 4,
            ],
            [
                'slug' => 'quantum-shift-main-conference',
                'title' => 'Quantum Shift Main Conference',
                'subtitle' => 'Plenary Keynotes on AI, Infrastructure & Digital Trust',
                'category' => 'Main Plenary',
                'date_label' => 'July 17, 2026',
                'time_label' => '10:00 AM – 04:00 PM',
                'venue' => 'Main Ballroom, Oriental Hotel, Lagos',
                'image_path' => 'images/banners/shift-1.jpeg',
                'summary' => 'Flagship conference plenary featuring Ministers, NCC, NITDA, NIMC, and global tech executives.',
                'description' => 'The centerpiece of TOTEXPO 2026, the Quantum Shift Main Conference delivers high-impact keynotes and regulatory panels spanning Artificial Intelligence, telecommunications, cybersecurity, and programmable finance.',
                'highlights' => "Opening Keynote on Nigeria's 2026 Digital Blueprint\nRegulatory Roundtable with NCC, NITDA & NIMC\nCybersecurity & NDPC data governance deep dive\n1,500+ delegates and C-suite decision-makers",
                'accent_color' => '#00579A',
                'sort_order' => 5,
            ],
            [
                'slug' => 'interactive-tech-expo',
                'title' => 'Interactive Tech Expo',
                'subtitle' => 'Live Product Demos, Hardware & Enterprise Pavilions',
                'category' => 'Exhibition',
                'date_label' => 'July 17, 2026',
                'time_label' => '09:00 AM – 05:00 PM',
                'venue' => 'Exhibition Arena, Oriental Hotel, Lagos',
                'image_path' => 'images/banners/shift-2.jpeg',
                'summary' => 'Hands-on technology exhibition showcasing fibre networks, AI solutions, smart devices, and cloud platforms.',
                'description' => 'Explore the Exhibition Arena where leading sponsors and innovators—including MTN, ipNX, Digital Realty, itel, FiberOne, and PrimeTech—demonstrate live enterprise solutions, hardware, and connectivity platforms.',
                'highlights' => "Live AI, AR/VR & smart device demonstrations\nEnterprise fibre & data center colocation booths\nDirect B2B & B2G procurement meetings\nCustom 3x3m & 6x3m exhibitor pavilions",
                'accent_color' => '#3CB5D0',
                'sort_order' => 6,
            ],
        ];

        foreach ($events as $event) {
            TotEvent::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
