<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New restock request</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#faf5ee; margin:0; padding:24px; color:#2a1a1b;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #eadfd2; border-radius:10px; overflow:hidden;">
        <div style="background:#7a1e2b; color:#ffffff; padding:18px 22px;">
            <div style="font-size:11px; letter-spacing:.08em; text-transform:uppercase; color:#e9c27a; font-weight:700;">English Meat Shop</div>
            <div style="font-size:20px; font-weight:700; margin-top:4px;">New restock request</div>
        </div>
        <div style="padding:22px;">
            <p style="margin:0 0 12px; font-size:14px;">A shop has requested a restock:</p>
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <tr><td style="padding:6px 0; color:#8a6a4f; width:140px;">Shop</td><td style="padding:6px 0; font-weight:600;">{{ $restockRequest->store?->name ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:#8a6a4f;">Product</td><td style="padding:6px 0; font-weight:600;">{{ $restockRequest->product?->name ?? '—' }}</td></tr>
                <tr><td style="padding:6px 0; color:#8a6a4f;">Quantity</td><td style="padding:6px 0; font-weight:600;">{{ number_format((float) $restockRequest->quantity_kg, 3) }} kg</td></tr>
                <tr><td style="padding:6px 0; color:#8a6a4f;">Requested by</td><td style="padding:6px 0;">{{ $restockRequest->requester?->name ?? '—' }}</td></tr>
                @if ($restockRequest->notes)
                    <tr><td style="padding:6px 0; color:#8a6a4f;">Notes</td><td style="padding:6px 0;">{{ $restockRequest->notes }}</td></tr>
                @endif
            </table>
            <p style="margin:18px 0 0;">
                <a href="{{ url('/admin/restock-requests') }}" style="display:inline-block; background:#7a1e2b; color:#ffffff; text-decoration:none; padding:10px 16px; border-radius:6px; font-size:14px; font-weight:600;">Open restock requests</a>
            </p>
        </div>
    </div>
</body>
</html>
