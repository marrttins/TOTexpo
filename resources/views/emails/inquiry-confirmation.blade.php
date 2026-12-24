<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TOTEXPO 2027 Inquiry Confirmation</title>
</head>
<body style="margin:0; padding:24px; background:#f4f7fc; font-family:Arial, Helvetica, sans-serif; color:#0f172a;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <div style="background:#07193d; color:#ffffff; padding:24px 28px;">
            <div style="font-size:12px; font-weight:700; color:#facc15; text-transform:uppercase; letter-spacing:1px;">TOTCE 2027 | Digital Sovereignty</div>
            <h1 style="margin:6px 0 0; font-size:22px;">Inquiry Received</h1>
        </div>
        <div style="padding:28px;">
            <p style="margin:0 0 14px;">Hello <strong>{{ $inquiry->name }}</strong>,</p>
            <p style="margin:0 0 18px; color:#475569; line-height:1.6;">
                Thank you for contacting the <strong>Titans of Tech Conference &amp; Expo 2027</strong> secretariat. We have received your <strong>{{ ucfirst($inquiry->inquiry_type) }}</strong> inquiry and our team will respond shortly.
            </p>
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px; margin-bottom:20px; font-size:13px; color:#334155;">
                <div style="margin-bottom:6px;"><strong>Organization:</strong> {{ $inquiry->organization ?: 'N/A' }}</div>
                <div style="margin-bottom:6px;"><strong>Inquiry Type:</strong> {{ ucfirst($inquiry->inquiry_type) }}</div>
                <div><strong>Your Message:</strong><br>{{ $inquiry->message }}</div>
            </div>
            <p style="margin:0; font-size:13px; color:#64748b;">
                Event Date: July 23, 2027 &bull; Oriental Hotel, Lekki, Lagos
            </p>
        </div>
    </div>
</body>
</html>
