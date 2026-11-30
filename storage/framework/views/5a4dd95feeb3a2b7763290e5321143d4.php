<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil Dibuat</title>
</head>
<body style="margin:0; padding:0; background:#f5f3ff; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f3ff; padding:40px 0;">
  <tr>
    <td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:20px; overflow:hidden; box-shadow:0 4px 24px rgba(91,33,182,.10); max-width:600px; width:100%;">

        
        <tr>
          <td style="background:linear-gradient(135deg,#8b5cf6 0%,#6d2857 100%); padding:36px 40px; text-align:center;">
            <p style="font-size:28px; margin:0 0 6px;">🌸</p>
            <h1 style="color:#ffffff; margin:0; font-size:22px; font-weight:800; letter-spacing:-0.5px;">
              Pesanan Berhasil Dibuat!
            </h1>
            <p style="color:rgba(255,255,255,.75); margin:6px 0 0; font-size:14px;">
              Terima kasih telah berbelanja di Giftify Bloom
            </p>
          </td>
        </tr>

        
        <tr>
          <td style="padding:32px 40px;">

            <p style="color:#374151; font-size:15px; margin:0 0 20px;">
              Halo, <strong><?php echo e($order->user?->nama ?? 'Pelanggan'); ?></strong>! 👋<br>
              Pesananmu dengan kode berikut sudah kami terima dan sedang diproses.
            </p>

            
            <div style="background:#f5f3ff; border-radius:12px; padding:16px 20px; margin-bottom:24px; text-align:center;">
              <p style="margin:0 0 4px; color:#8b7aa0; font-size:12px; text-transform:uppercase; letter-spacing:1px;">Kode Pesanan</p>
              <p style="margin:0; color:#6d2857; font-size:22px; font-weight:800; letter-spacing:1px;"><?php echo e($order->kode_order); ?></p>
            </div>

            
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
              <tr>
                <td colspan="2" style="padding-bottom:8px; border-bottom:2px solid #f5f3ff;">
                  <strong style="font-size:14px; color:#374151;">Item Pesanan</strong>
                </td>
              </tr>
              <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td style="padding:10px 0 6px; color:#6b7280; font-size:14px; border-bottom:1px solid #f9f5ff;">
                  <?php echo e($item->nama_produk); ?>

                  <span style="color:#9ca3af; font-size:12px;">× <?php echo e($item->qty); ?></span>
                </td>
                <td style="padding:10px 0 6px; text-align:right; font-weight:600; font-size:14px; color:#374151; border-bottom:1px solid #f9f5ff; white-space:nowrap;">
                  Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?>

                </td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td style="padding-top:12px; font-size:14px; color:#6b7280;">Ongkos Kirim</td>
                <td style="padding-top:12px; text-align:right; font-size:14px; color:#6b7280;">
                  <?php echo e($order->ongkir > 0 ? 'Rp ' . number_format($order->ongkir, 0, ',', '.') : 'Gratis'); ?>

                </td>
              </tr>
              <?php if($order->diskon > 0): ?>
              <tr>
                <td style="padding-top:6px; font-size:14px; color:#059669;">Diskon</td>
                <td style="padding-top:6px; text-align:right; font-size:14px; color:#059669;">- Rp <?php echo e(number_format($order->diskon, 0, ',', '.')); ?></td>
              </tr>
              <?php endif; ?>
              <tr>
                <td style="padding-top:12px; font-size:16px; font-weight:800; color:#6d2857; border-top:2px solid #f5f3ff;">TOTAL</td>
                <td style="padding-top:12px; text-align:right; font-size:16px; font-weight:800; color:#6d2857; border-top:2px solid #f5f3ff;">
                  Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                </td>
              </tr>
            </table>

            
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#fafafa; border-radius:12px; overflow:hidden; margin-bottom:28px;">
              <tr>
                <td width="50%" style="padding:12px 16px; border-right:1px solid #f0f0f0;">
                  <p style="margin:0 0 2px; font-size:11px; color:#9ca3af; text-transform:uppercase; letter-spacing:.8px;">Metode Bayar</p>
                  <p style="margin:0; font-size:13px; font-weight:600; color:#374151;"><?php echo e(strtoupper($order->metode_pembayaran ?? '—')); ?></p>
                </td>
                <td width="50%" style="padding:12px 16px;">
                  <p style="margin:0 0 2px; font-size:11px; color:#9ca3af; text-transform:uppercase; letter-spacing:.8px;">Tanggal Pesan</p>
                  <p style="margin:0; font-size:13px; font-weight:600; color:#374151;"><?php echo e($order->created_at->format('d M Y, H:i')); ?></p>
                </td>
              </tr>
            </table>

            
            <div style="text-align:center; margin-bottom:8px;">
              <a href="<?php echo e(route('account')); ?>#pesanan"
                 style="display:inline-block; background:linear-gradient(135deg,#8b5cf6,#6d2857); color:#fff; text-decoration:none; font-size:14px; font-weight:700; padding:14px 32px; border-radius:50px; letter-spacing:.3px;">
                Lihat Pesanan Saya
              </a>
            </div>
          </td>
        </tr>

        
        <tr>
          <td style="background:#f9f5ff; padding:20px 40px; text-align:center; border-top:1px solid #f0e8ff;">
            <p style="margin:0; font-size:12px; color:#9ca3af;">
              Email ini dikirim otomatis oleh <strong style="color:#8b5cf6;">Giftify Bloom</strong>.<br>
              Jika ada pertanyaan, hubungi kami lewat halaman About Us.
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\emails\order-placed.blade.php ENDPATH**/ ?>