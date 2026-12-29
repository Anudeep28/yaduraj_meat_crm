<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Expiry alert &mdash; {{ $shopName }}</title>
</head>
<body style="margin:0; padding:0; background-color:#faf5ee; color:#2a1a1b; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse; background-color:#faf5ee;">
        <tr>
            <td align="center" style="padding:20px 8px;">
                <table role="presentation" width="640" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:640px; border-collapse:collapse; background-color:#ffffff; border:1px solid #eadfd2; border-radius:12px;">
                    <tr>
                        <td style="background-color:#7a1e2b; padding:20px 18px 18px 18px; border-bottom:4px solid #c9963c; border-radius:12px 12px 0 0;">
                            <div style="font-size:11px; line-height:1.4; letter-spacing:.12em; text-transform:uppercase; color:#e9c27a; font-weight:700;">English Meat Shop</div>
                            <div style="font-size:23px; line-height:1.25; font-weight:700; color:#ffffff; margin-top:6px;">Weekly expiry alert</div>
                            <div style="margin-top:10px;">
                                <span style="display:inline-block; background-color:#8f2c3a; border:1px solid #a94a57; border-radius:999px; padding:3px 11px; font-size:12px; line-height:1.4; font-weight:600; color:#ffffff;">{{ $shopName }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 16px 18px 16px;">
                            <p style="margin:0 0 14px 0; font-size:14px; line-height:1.6; color:#2a1a1b;">
                                <strong>{{ $itemCount }} stock layer(s)</strong> at <strong>{{ $shopName }}</strong> expire within 7 days. Sell these first (FEFO) or consider an expiry discount:
                            </p>

                            @php
                                $expiredTotal = 0;
                                $urgentTotal = 0;
                                $upcomingTotal = 0;

                                foreach ($items as $item) {
                                    if ($item['days'] < 0) {
                                        $expiredTotal++;
                                    } elseif ($item['days'] <= 3) {
                                        $urgentTotal++;
                                    } elseif ($item['days'] <= 7) {
                                        $upcomingTotal++;
                                    }
                                }
                            @endphp

                            @if (count($items) > 0)
                                <div style="margin:0 0 14px 0;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:separate; border-spacing:5px 0;">
                                        <tr>
                                            <td valign="top" style="padding:8px 8px; background-color:#fdecea; border:1px solid #f3c5bf; border-radius:6px;">
                                                <div style="font-size:18px; line-height:1.2; font-weight:700; color:#c0392b;">{{ $expiredTotal }}</div>
                                                <div style="font-size:10px; line-height:1.4; letter-spacing:.06em; text-transform:uppercase; font-weight:700; color:#93443a; margin-top:2px;">Expired</div>
                                            </td>
                                            <td valign="top" style="padding:8px 8px; background-color:#fdecea; border:1px solid #f3c5bf; border-radius:6px;">
                                                <div style="font-size:18px; line-height:1.2; font-weight:700; color:#c0392b;">{{ $urgentTotal }}</div>
                                                <div style="font-size:10px; line-height:1.4; letter-spacing:.06em; text-transform:uppercase; font-weight:700; color:#93443a; margin-top:2px;">&le;3 days</div>
                                            </td>
                                            <td valign="top" style="padding:8px 8px; background-color:#fdf3e0; border:1px solid #eddcb8; border-radius:6px;">
                                                <div style="font-size:18px; line-height:1.2; font-weight:700; color:#9a6712;">{{ $upcomingTotal }}</div>
                                                <div style="font-size:10px; line-height:1.4; letter-spacing:.06em; text-transform:uppercase; font-weight:700; color:#8a5a12; margin-top:2px;">4&ndash;7 days</div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div style="margin:0 0 4px 0;">
                                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse; border:1px solid #eadfd2; font-size:12px; line-height:1.4; color:#2a1a1b;">
                                        <tr style="background-color:#f7efe5;">
                                            <th align="left" width="29%" style="padding:8px 4px; border-bottom:1px solid #dfd0bd; font-size:9px; line-height:1.35; letter-spacing:.04em; text-transform:uppercase; color:#7a5a4a; font-weight:700;">Product</th>
                                            <th align="left" width="21%" style="padding:8px 4px; border-bottom:1px solid #dfd0bd; font-size:9px; line-height:1.35; letter-spacing:.04em; text-transform:uppercase; color:#7a5a4a; font-weight:700;">Batch</th>
                                            <th align="right" width="16%" style="padding:8px 4px; border-bottom:1px solid #dfd0bd; font-size:9px; line-height:1.35; letter-spacing:.04em; text-transform:uppercase; color:#7a5a4a; font-weight:700; text-align:right;">Remaining</th>
                                            <th align="left" width="18%" style="padding:8px 4px; border-bottom:1px solid #dfd0bd; font-size:9px; line-height:1.35; letter-spacing:.04em; text-transform:uppercase; color:#7a5a4a; font-weight:700;">Expiry</th>
                                            <th align="right" width="16%" style="padding:8px 4px; border-bottom:1px solid #dfd0bd; font-size:9px; line-height:1.35; letter-spacing:.04em; text-transform:uppercase; color:#7a5a4a; font-weight:700; text-align:right;">Days left</th>
                                        </tr>
                                        @foreach ($items as $item)
                                            <tr style="background-color:{{ $loop->even ? '#fdfaf6' : '#ffffff' }};">
                                                <td style="padding:9px 4px; border-bottom:1px solid #f1e8dc; vertical-align:top; font-weight:600; color:#2a1a1b; word-break:break-word; overflow-wrap:break-word;">{{ $item['product'] }}</td>
                                                <td style="padding:9px 4px; border-bottom:1px solid #f1e8dc; vertical-align:top; font-size:11px; color:#8a7a6a; word-break:break-all;">{{ $item['batch'] }}</td>
                                                <td align="right" style="padding:9px 4px; border-bottom:1px solid #f1e8dc; vertical-align:top; text-align:right; font-weight:600; color:#2a1a1b;">{{ number_format((float) $item['remaining'], 3) }} <span style="font-weight:400; font-size:10px; color:#8a7a6a;">{{ $item['unit'] }}</span></td>
                                                <td style="padding:9px 4px; border-bottom:1px solid #f1e8dc; vertical-align:top; color:#5a473a;">{{ $item['expiry_label'] }}</td>
                                                <td align="right" style="padding:9px 4px; border-bottom:1px solid #f1e8dc; vertical-align:top; text-align:right;">
                                                    @if ($item['badge_tone'] === 'danger')
                                                        <span style="display:inline-block; padding:2px 6px; border-radius:999px; background-color:#fdecea; border:1px solid #f3c5bf; color:#c0392b; font-size:10px; line-height:1.35; font-weight:700; white-space:nowrap;">{{ $item['days_label'] }}</span>
                                                    @elseif ($item['badge_tone'] === 'warning')
                                                        <span style="display:inline-block; padding:2px 6px; border-radius:999px; background-color:#fdf3e0; border:1px solid #eddcb8; color:#8a5a12; font-size:10px; line-height:1.35; font-weight:700; white-space:nowrap;">{{ $item['days_label'] }}</span>
                                                    @else
                                                        <span style="display:inline-block; padding:2px 6px; border-radius:999px; background-color:#f3ede4; border:1px solid #e2d6c6; color:#6f5e4f; font-size:10px; line-height:1.35; font-weight:700; white-space:nowrap;">{{ $item['days_label'] }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            @elseif (count($lines) > 0)
                                {{-- Legacy callers that only pass pre-formatted lines still get a clean bordered list (no bullet markup). --}}
                                <div style="margin:0 0 4px 0;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse; border:1px solid #eadfd2; font-size:13px; line-height:1.55; color:#2a1a1b;">
                                        @foreach ($lines as $line)
                                            <tr>
                                                <td style="padding:10px 12px; border-bottom:1px solid #f1e8dc; border-left:3px solid #c9963c; word-break:break-word;">{{ $line }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            @else
                                <div style="margin:0 0 4px 0; padding:14px 16px; background-color:#faf5ee; border:1px solid #eadfd2; border-radius:8px; font-size:13px; line-height:1.55; color:#6f5e4f;">
                                    No stock layers are due to expire within 7 days.
                                </div>
                            @endif

                            <p style="margin:20px 0 0 0;">
                                <a href="{{ url('/admin/expiry-tracker-page') }}" style="display:inline-block; background-color:#7a1e2b; color:#ffffff; text-decoration:none; padding:10px 14px; border-radius:6px; font-size:13px; line-height:1.3; font-weight:700;">Open expiry tracker</a>
                                &nbsp;
                                <a href="{{ url('/admin/stock-page') }}" style="display:inline-block; background-color:#c9963c; color:#2a0f14; text-decoration:none; padding:10px 14px; border-radius:6px; font-size:13px; line-height:1.3; font-weight:700;">View stock levels</a>
                            </p>

                            <div style="margin:18px 0 0 0; padding:12px 14px; background-color:#faf5ee; border:1px solid #eadfd2; border-radius:8px; font-size:13px; line-height:1.55; color:#6f5e4f;">{{ $summary }}</div>

                            <p style="margin:16px 0 0 0; padding-top:12px; border-top:1px solid #f0e6da; font-size:12px; line-height:1.55; color:#8a7a6a;">
                                Sent weekly to shop managers. This is an automated message from English Meat Shop.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
