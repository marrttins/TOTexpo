<!-- WHY TITANS OF TECH? -->
<section class="tp-section-light" id="why-totexpo" style="border-top:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0; padding:72px 0;">
    <div class="container">
        <h2 class="tp-heading" style="color:#0A2558; font-family:'Montserrat',sans-serif; font-weight:900; text-transform:uppercase; margin:0 0 10px;">WHY TITANS OF TECH?</h2>
        <p class="tp-sub" style="color:#475569; margin:0 0 36px;">Six reasons to participate:</p>

        <div class="grid-3" style="gap:20px;">
            @php
                $whyReasons = [
                    ['num' => '1', 'title' => 'Global Technology Partnerships', 'desc' => 'Connect with international technology companies, industry leaders and strategic partners.'],
                    ['num' => '2', 'title' => "Access to Africa's Digital Economy", 'desc' => "Explore emerging markets, business opportunities and Africa's expanding technology ecosystem."],
                    ['num' => '3', 'title' => 'Strategic Investment Opportunities', 'desc' => 'Discover investment prospects, innovative ventures and opportunities for business expansion.'],
                    ['num' => '4', 'title' => 'Executive Networking', 'desc' => 'Engage with CEOs, policymakers, investors, entrepreneurs and influential industry stakeholders.'],
                    ['num' => '5', 'title' => 'Technology Exhibition & Product Showcase', 'desc' => 'Demonstrate innovations, launch solutions and showcase products to a diverse business audience.'],
                    ['num' => '6', 'title' => 'Policy & Regulatory Engagement', 'desc' => 'Engage with regulators, policymakers and institutional leaders shaping the digital economy.'],
                ];
            @endphp
            @foreach($whyReasons as $reason)
                <div class="card" style="padding:24px;">
                    <div style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:8px; background:#0A2558; color:#FACC15; font-family:'Montserrat',sans-serif; font-weight:900; font-size:15px; margin-bottom:14px;">
                        {{ $reason['num'] }}
                    </div>
                    <h3 style="margin:0 0 8px; font-size:18px; color:#0A2558;">{{ $reason['title'] }}</h3>
                    <p style="margin:0; font-size:14px; color:#475569; line-height:1.6;">{{ $reason['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
