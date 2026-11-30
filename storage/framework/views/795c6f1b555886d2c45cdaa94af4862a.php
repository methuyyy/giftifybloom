<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Dikonfirmasi</title>
</head>
<body style="margin:0; padding:0; background:#f0fdf4; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdf4; padding:40px 0;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 4px 24px rgba(5,150,105,.10); max-width:600px; width:100%;">

        
        <tr>
          <td style="background:linear-gradient(135deg,#059669 0%,#065f46 100%); padding:36px 40px; text-align:center;">
            <p style="font-size:36px; margin:0 0 6px;">✅</p>
            <h1 style="color:#ffffff; margin:0; font-size:22px; font-weight:800; letter-spacing:-0.5px;">
              Pembayaran Dikonfirmasi!
            </h1>
            <p style="color:rgba(255,255,255,.75); margin:6px 0 0; font-size:14px;">
              Pesanan kamu sedang kami proses
            </p>
          </td>
        </tr>

        
        <tr>
          <td style="padding:32px 40px;">

            <p style="color:#374151; font-size:15px; margin:0 0 24px;">
              Halo, <strong><?php echo e($order->user?->nama ?? 'Pelanggan'); ?></strong>! 🎉<br>
              Pembayaran untuk pesanan kamu telah <strong style="color:#059669;">berhasil dikonfirmasi</strong>. Kami akan segera memproses pesananmu!
            </p>

            
            <div style="background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:12px; padding:20px; margin-bottom:24px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="color:#6b7280; font-size:13px;">Kode Pesanan</td>
                  <td style="text-align:right; font-weight:800; font-size:14px; color:#065f46;"><?php echo e($order->kode_order); ?></td>
                </tr>
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-top:8px;">Total Dibayar</td>
                  <td style="text-align:right; font-weight:800; font-size:16px; color:#059669; padding-top:8px;">
                    Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                  </td>
                </tr>
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-top:8px;">Metode Pembayaran</td>
                  <td style="text-align:right; font-weight:600; font-size:13px; color:#374151; padding-top:8px;">
                    <?php echo e(strtoupper($order->payment?->metode ?? $order->metode_pembayaran ?? '—')); ?>

                  </td>
                </tr>
                <tr>
                  <td style="color:#6b7280; font-size:13px; padding-top:8px;">Waktu Pembayaran</td>
                  <td style="text-align:right; font-weight:600; font-size:13px; color:#374151; padding-top:8px;">
                    <?php echo e(($order->payment?->paid_at ?? now())->format('d M Y, H:i')); ?>

                  </td>
                </tr>
              </table>
            </div>

            <p style="color:#6b7280; font-size:14px; margin:0 0 24px; line-height:1.6;">
              🏃‍♀️ Tim kami sedang menyiapkan pesananmu. Kamu akan mendapat notifikasi email lagi saat paket dikirim.
            </p>

            
            <div style="text-align:center; margin-bottom:8px;">
              <a href="<?php echo e(route('account')); ?>#pesanan"
                 style="display:inline-block; background:linear-gradient(135deg,#059669,#065f46); color:#fff; text-decoration:none; font-size:14px; font-weight:700; padding:14px 32px; border-radius:50px; letter-spacing:.3px;">
                Pantau Status Pesanan
              </a>
            </div>
          </td>
        </tr>

        
        <tr>
          <td style="background:#f0fdf4; padding:20px 40px; text-align:center; border-top:1px solid #dcfce7;">
            <p style="margin:0; font-size:12px; color:#9ca3af;">
              Email ini dikirim otomatis oleh <strong style="color:#059669;">Giftify Bloom</strong>.
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/emails/order-paid.blade.php ENDPATH**/ ?>