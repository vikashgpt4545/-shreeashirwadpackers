<?php
/**
 * Refund and Cancellation Policy Page
 * Shree Ashirwad Packers and Movers
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php render_seo_tags('refund-and-cancellation-policy'); ?>
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main style="background:#f8fafc; padding:56px 0 72px;">
    <div class="container" style="max-width:920px; margin:0 auto; padding:0 20px;">
      <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:40px 34px; box-shadow:0 4px 16px rgba(15,34,61,0.05);">
        <nav aria-label="Breadcrumb" style="font-size:0.88rem; color:#64748b; margin-bottom:18px;">
          <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#0f223d; text-decoration:none;">Home</a> &rsaquo; <span>Refund &amp; Cancellation Policy</span>
        </nav>

        <h1 style="font-size:2.1rem; color:#0f223d; margin:0 0 12px; font-weight:800;">Refund &amp; Cancellation Policy</h1>
        <p style="color:#64748b; font-size:0.95rem; margin-bottom:28px;">Last Updated: November 27, 2026 &bull; <strong><?php echo BUSINESS_NAME; ?></strong></p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">1. Booking Cancellation Terms</h2>
        <ul style="color:#334155; line-height:1.8; padding-left:20px;">
          <li><strong>More than 48 Hours Before Scheduled Pickup:</strong> 100% refund of any booking token advance (or free rescheduling to a new date).</li>
          <li><strong>24 to 48 Hours Before Scheduled Pickup:</strong> Free rescheduling up to 30 days, or refund of booking advance after deducting minimal vehicle/crew scheduling fees (if already allocated).</li>
          <li><strong>Less than 24 Hours / After Crew Dispatch:</strong> Actual vehicle dispatch fuel and labor mobilization charges will be deducted from the booking advance, and any remaining balance will be refunded.</li>
        </ul>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">2. Free Rescheduling</h2>
        <p style="color:#334155; line-height:1.75;">We understand transfer dates and flat handovers can change unexpectedly. Customers may reschedule their confirmed move date at zero extra penalty by informing our Ranchi control desk at least 24 hours prior to dispatch.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">3. Refund Processing Timeline</h2>
        <p style="color:#334155; line-height:1.75;">All approved refunds are processed directly back to the customer's original bank account or UPI ID within <strong>5 to 7 working days</strong> of cancellation confirmation.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">4. How to Request Cancellation or Refund</h2>
        <p style="color:#334155; line-height:1.75;">Please share your Booking/Quotation Number and payment UTR reference by emailing <a href="mailto:<?php echo OFFICIAL_EMAIL; ?>" style="color:#ff6a28; font-weight:600;"><?php echo OFFICIAL_EMAIL; ?></a> or calling our accounts helpline at <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" style="color:#ff6a28; font-weight:600;"><?php echo PRIMARY_PHONE; ?></a>.</p>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
