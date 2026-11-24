@php
    $s = $booking->screening;
@endphp
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#0d0d0d;font-family:Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#0d0d0d;padding:30px 0">
  <tr><td align="center">
  <table width="560" cellpadding="0" cellspacing="0" style="background:#1a1a2e;border-radius:12px;overflow:hidden">

    <tr>
      <td style="background:linear-gradient(135deg,#e07b39,#c0392b);padding:28px 32px;text-align:center">
        <div style="font-size:44px;line-height:1">🎟️</div>
        <h1 style="color:#fff;margin:10px 0 4px;font-size:26px;letter-spacing:2px">BOOKING CONFIRMED</h1>
        <p style="color:rgba(255,255,255,.75);margin:0;font-size:13px;letter-spacing:1px">{{ strtoupper(config('app.name')) }} · BOOKING #{{ $booking->id }}</p>
      </td>
    </tr>

    <tr>
      <td style="padding:28px 32px">
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td width="130" valign="top" style="padding-right:20px">
              <img src="{{ $s->movie->poster_url }}" alt="Movie poster" width="120"
                   style="display:block;width:120px;max-width:120px;height:auto;border:2px solid #e07b39">
            </td>
            <td valign="top">
              <h2 style="color:#e07b39;margin:0 0 16px;font-size:19px">{{ $s->movie->title }}</h2>
              <table cellpadding="0" cellspacing="0">
                <tr><td style="color:#888;font-size:13px;padding:0 12px 10px 0">📅 Date &amp; Time</td><td style="color:#fff;font-size:13px;padding-bottom:10px">{{ $s->starts_at->format('d M Y, H:i') }}</td></tr>
                <tr><td style="color:#888;font-size:13px;padding:0 12px 10px 0">🏛 Hall</td><td style="color:#fff;font-size:13px;padding-bottom:10px">{{ $s->hall->name }}</td></tr>
                <tr><td style="color:#888;font-size:13px;padding:0 12px 10px 0">👤 Name</td><td style="color:#fff;font-size:13px;padding-bottom:10px">{{ $booking->name }}</td></tr>
                <tr><td style="color:#888;font-size:13px;padding:0 12px 0 0">🎫 Tickets</td><td style="color:#fff;font-size:13px">{{ $booking->ticketCount() }} seat(s)</td></tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <tr>
      <td style="padding:0 32px 24px">
        <h3 style="color:#fff;margin:0 0 12px;font-size:14px;letter-spacing:1px;border-bottom:1px solid #2a2a3e;padding-bottom:10px">🪑 YOUR SEATS</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#111827;border-radius:8px;overflow:hidden">
          <tr style="background:#0f172a">
            <th style="padding:10px 16px;color:#666;font-size:11px;text-align:left;font-weight:normal">ROW</th>
            <th style="padding:10px 16px;color:#666;font-size:11px;text-align:left;font-weight:normal">SEAT</th>
            <th style="padding:10px 16px;color:#666;font-size:11px;text-align:left;font-weight:normal">TYPE</th>
            <th style="padding:10px 16px;color:#666;font-size:11px;text-align:right;font-weight:normal">PRICE</th>
          </tr>
          @foreach ($booking->seat_list as $seat)
            <tr>
              <td style="padding:10px 16px;border-bottom:1px solid #2a2a3e;color:#fff;font-size:14px">Row {{ $seat['row'] }}</td>
              <td style="padding:10px 16px;border-bottom:1px solid #2a2a3e;color:#fff;font-size:14px">Seat {{ $seat['seat'] }}</td>
              <td style="padding:10px 16px;border-bottom:1px solid #2a2a3e;font-size:14px;color:{{ $seat['type'] === 'premium' ? '#c9a0ff' : '#bbb' }}">{{ $seat['type'] === 'premium' ? '★ Premium' : 'Standard' }}</td>
              <td style="padding:10px 16px;border-bottom:1px solid #2a2a3e;color:#fff;font-size:14px;text-align:right">{{ number_format($seat['price'], 2) }} €</td>
            </tr>
          @endforeach
        </table>
      </td>
    </tr>

    <tr>
      <td style="padding:0 32px 28px">
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td valign="middle">
              <div style="background:#111827;border-radius:8px;padding:16px 20px">
                <div style="color:#888;font-size:12px;letter-spacing:1px;margin-bottom:4px">TOTAL PAID</div>
                <div style="color:#e07b39;font-size:28px;font-weight:bold">{{ number_format($booking->total_price, 2) }} €</div>
              </div>
            </td>
            <td align="right" valign="middle">
              <img src="{{ $qrUrl }}" alt="QR code" style="width:130px;height:130px;border-radius:8px;border:3px solid #e07b39;display:block;margin:0 auto">
              <div style="color:#666;font-size:11px;margin-top:6px;letter-spacing:1px;text-align:center">SCAN AT ENTRANCE</div>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <tr>
      <td style="background:#111;padding:18px 32px;text-align:center;border-top:1px solid #2a2a3e">
        <p style="color:#555;font-size:12px;margin:0">Please show this email or QR code at the cinema entrance.</p>
        <p style="color:#444;font-size:11px;margin:6px 0 0">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
      </td>
    </tr>
  </table>
  </td></tr>
</table>
</body>
</html>
