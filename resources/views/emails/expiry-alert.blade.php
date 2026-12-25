<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Expiry alert</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#faf5ee; margin:0; padding:24px; color:#2a1a1b;">
    <div style="max-width:640px; margin:0 auto; background:#ffffff; border:1px solid #eadfd2; border-radius:10px; overflow:hidden;">
        <div style="background:#7a1e2b; color:#ffffff; padding:18px 22px;">
            <div style="font-size:11px; letter-spacing:.08em; text-transform:uppercase; color:#e9c27a; font-weight:700;">English Meat Shop</div>
            <div style="font-size:20px; font-weight:700; margin-top:4px;">Weekly expiry alert — {{ $shopName }}</div>
        </div>
        <div style="padding:22px;">
            <p style="margin:0 0 12px; font-size:14px;">
                {{ $itemCount }} stock layer(s) at <strong>{{ $shopName }}</strong> expire within 7 days. Sell these first (FEFO) or consider an expiry discount:
            </p>
            <ul style="margin:0 0 16px; padding-left:18px; font-size:14px; line-height:1.6;">
                @foreach ($lines as $line)
                    <li style="margin-bottom:8px;">{{ $line }}</li>
                @endforeach
            </ul>
            <p style="margin:0 0 16px;">
                <a href="{{ url('/admin/expiry-tracker-page') }}" style="display:inline-block; background:#7a1e2b; color:#ffffff; text-decoration:none; padding:10px 16px; border-radius:6px; font-size:14px; font-weight:600;">Open expiry tracker</a>
                &nbsp;
                <a href="{{ url('/admin/stock-page') }}" style="display:inline-block; background:#c9963c; color:#2a0f14; text-decoration:none; padding:10px 16px; border-radius:6px; font-size:14px; font-weight:600;">View stock levels</a>
            </p>
            <p style="margin:0; font-size:13px; color:#8a7a6a;">{{ $summary }}</p>
            <p style="margin:10px 0 0; font-size:12px; color:#8a7a6a;">Sent weekly to shop managers.</p>
        </div>
    </div>
</body>
</html>
