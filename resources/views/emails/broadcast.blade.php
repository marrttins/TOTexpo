<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $emailSubject }}</title>
</head>
<body style="margin:0; padding:24px; background:#f4f7fc; font-family:Arial, Helvetica, sans-serif; color:#0f172a;">
    <div style="max-width:620px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <div style="background:#07193d; color:#ffffff; padding:24px 28px;">
            <div style="font-size:12px; font-weight:700; color:#facc15; text-transform:uppercase; letter-spacing:1px;">Titans of Tech Conference &amp; Expo 2027</div>
            <h1 style="margin:6px 0 0; font-size:20px;">{{ $emailSubject }}</h1>
        </div>
        <div style="padding:28px; color:#334155; font-size:15px; line-height:1.7;">
            {!! nl2br(e($emailBody)) !!}
        </div>
        <div style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px 28px; font-size:12px; color:#64748b;">
            TOTCE 2027 | Digital Sovereignty &bull; July 23, 2027 &bull; Oriental Hotel, Lekki, Lagos
        </div>
    </div>
</body>
</html>
