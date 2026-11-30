<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Dikirim</title>
</head>
<body style="margin:0; padding:0; background:#faf5ff; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#faf5ff; padding:40px 0;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 4px 24px rgba(139,92,246,.10); max-width:600px; width:100%;">

        {{-- Header --}}
        <tr>
          <td style="background:linear-gradient(135deg,#7c3aed 0%,#4f46e5 100%); padding:36px 40px; text-align:center;">
            <p style="font-size:36px; margin:0 0 6px;">🚚</p>
            <h1 style="color:#ffffff; margin:0; font-size:22px; font-weight:800; letter-spacing:-0.5px;">
              Pesananmu Sedang Dikirim!
            </h1>
            <p style="color:rgba(255,255,255,.75); margin:6px 0 0; font-size:14px;">
              Paket dalam perjalanan menuju kamu
            </p>
          </td>
        </tr>

        {{-- Body --}}
        <tr>
          <td style="padding:32px 40px;">

            <p style="color:#374151; font-size:15px; margin:0 0 24px;">
              Halo, <strong>{{ $order->user?->nama ?? 'Pelanggan' }}</strong>! 📦<br>
              Paketmu sudah diserahkan ke kurir dan dalam perjalanan menuju alamatmu.
            </p>

            {{-- Resi Info --}}
            @if ($order->kurir || $order->resi)
            <div style="background:#f5f3ff; border:1.5px solid #ddd6fe; border-radius:14px; padding:20px 24px; margin-bottom:24px;">
              <p style="margin:0 0 14px; font-size:13px; font-weight:700; color:#6d2857; text-transform:uppercase; letter-spacing:.8px;">
                Info Pengiriman
              </p>
              <table width="100%" cellpadding="0" cellspacing="0">
                @if ($order->kurir)
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-bottom:8px; width:40%;">Kurir</td>
                  <td style="font-weight:700; font-size:14px; color:#374151; padding-bottom:8px;">
                    {{ strtoupper($order->kurir) }}
                  </td>
                </tr>
                @endif
                @if ($order->resi)
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-bottom:8px;">No. Resi</td>
                  <td style="font-weight:800; font-size:15px; color:#7c3aed; padding-bottom:8px; letter-spacing:1px;">
                    {{ $order->resi }}
                  </td>
                </tr>
                @endif
              </table>

              @if ($order->resi && $order->kurir)
              @php
                $trackingUrl = match(strtolower($order->kurir)) {
                    'jne'       => 'https://www.jne.co.id/id/tracking/trace?from=&to=&awbNo=' . $order->resi,
                    'jnt', 'j&t'=> 'https://www.jet.co.id/track?awb=' . $order->resi,
                    'sicepat'   => 'https://www.sicepat.com/checkAwb?awb=' . $order->resi,
                    'anteraja'  => 'https://anteraja.id/tracking/' . $order->resi,
                    'pos'       => 'https://www.posindonesia.co.id/id/tracking',
                    default     => null,
                };
              @endphp
              @if ($trackingUrl)
              <div style="margin-top:12px;">
                <a href="{{ $trackingUrl }}"
                   style="display:inline-block; background:#7c3aed; color:#fff; text-decoration:none; font-size:12px; font-weight:700; padding:9px 20px; border-radius:30px;">
                  Lacak Paket →
                </a>
              </div>
              @endif
              @endif
            </div>
            @endif

            {{-- Order Summary --}}
            <div style="background:#fafafa; border-radius:12px; padding:16px 20px; margin-bottom:24px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="color:#6b7280; font-size:13px;">Kode Pesanan</td>
                  <td style="text-align:right; font-weight:700; font-size:13px; color:#374151;">{{ $order->kode_order }}</td>
                </tr>
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-top:8px;">Total</td>
                  <td style="text-align:right; font-weight:800; font-size:14px; color:#7c3aed; padding-top:8px;">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                  </td>
                </tr>
                @if ($order->address)
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-top:8px; vertical-align:top;">Alamat</td>
                  <td style="text-align:right; font-size:12px; color:#6b7280; padding-top:8px; line-height:1.5;">
                    {{ $order->address->alamat }},<br>
                    {{ $order->address->kota }}, {{ $order->address->provinsi }}
                  </td>
                </tr>
                @endif
              </table>
            </div>

            {{-- CTA --}}
            <div style="text-align:center; margin-bottom:8px;">
              <a href="{{ route('account') }}#pesanan"
                 style="display:inline-block; background:linear-gradient(135deg,#7c3aed,#4f46e5); color:#fff; text-decoration:none; font-size:14px; font-weight:700; padding:14px 32px; border-radius:50px; letter-spacing:.3px;">
                Lihat Detail Pesanan
              </a>
            </div>
          </td>
        </tr>

        {{-- Footer --}}
        <tr>
          <td style="background:#f5f3ff; padding:20px 40px; text-align:center; border-top:1px solid #ede9fe;">
            <p style="margin:0; font-size:12px; color:#9ca3af;">
              Email ini dikirim otomatis oleh <strong style="color:#7c3aed;">Giftify Bloom</strong>.
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
