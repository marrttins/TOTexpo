<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TOTEXPO 2027 Registration Confirmed</title>
</head>
<body style="margin:0; padding:24px; background:#f4f7fc; font-family:Arial, Helvetica, sans-serif; color:#0f172a;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <div style="background:#07193d; color:#ffffff; padding:24px 28px;">
            <div style="font-size:12px; font-weight:700; color:#facc15; text-transform:uppercase; letter-spacing:1px;">TOTCE 2027 | Digital Sovereignty</div>
            <h1 style="margin:6px 0 0; font-size:22px;">Registration Confirmed</h1>
        </div>

        <div style="padding:28px;">
            <p style="margin:0 0 14px;">Hello <strong>{{ $registration->full_name }}</strong>,</p>
            <p style="margin:0 0 18px; color:#475569; line-height:1.6;">
                Your registration for <strong>Titans of Tech Conference &amp; Expo 2027</strong> is confirmed. Please present the gate pass barcode below at the entrance for check-in.
            </p>

            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:18px; margin-bottom:20px;">
                <div style="font-size:13px; margin-bottom:6px;"><strong>Reference Code:</strong> {{ $registration->reference_code }}</div>
                <div style="font-size:13px; margin-bottom:6px;"><strong>Organization:</strong> {{ $registration->organization }}</div>
                <div style="font-size:13px; margin-bottom:6px;"><strong>Pass Category:</strong> {{ strtoupper(str_replace('_', ' ', $registration->ticket_type)) }}</div>
                <div style="font-size:13px; margin-bottom:6px;"><strong>Date:</strong> July 23, 2027 (Morning: 9:00 AM &bull; Gala: 6:00 PM)</div>
                <div style="font-size:13px;"><strong>Venue:</strong> Oriental Hotel, Lekki, Lagos</div>
            </div>

            <div style="text-align:center; padding:16px; border:1px dashed #cbd5e1; border-radius:10px; margin-bottom:20px;">
                <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748b; margin-bottom:8px;">Entrance Gate Pass Barcode</div>
                <div style="display:inline-block;">{!! $barcodeSvg !!}</div>
            </div>

            <div style="text-align:center;">
                <a href="{{ route('gate-pass.show', $registration->reference_code) }}" style="display:inline-block; background:#f97316; color:#ffffff; text-decoration:none; padding:12px 24px; border-radius:999px; font-weight:700; font-size:14px;">
                    Open Printable Gate Pass
                </a>
            </div>
        </div>
    </div>
</body>
</html>
