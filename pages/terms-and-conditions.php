<?php
/**
 * Terms and Conditions Page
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
  <?php render_seo_tags('terms-and-conditions'); ?>
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main style="background:#f8fafc; padding:56px 0 72px;">
    <div class="container" style="max-width:920px; margin:0 auto; padding:0 20px;">
      <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:40px 34px; box-shadow:0 4px 16px rgba(15,34,61,0.05);">
        <nav aria-label="Breadcrumb" style="font-size:0.88rem; color:#64748b; margin-bottom:18px;">
          <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#0f223d; text-decoration:none;">Home</a> &rsaquo; <span>Terms &amp; Conditions</span>
        </nav>

        <h1 style="font-size:2.1rem; color:#0f223d; margin:0 0 12px; font-weight:800;">Terms and Conditions</h1>
        <p style="color:#64748b; font-size:0.95rem; margin-bottom:28px;">Last Updated: November 27, 2026 &bull; <strong><?php echo BUSINESS_NAME; ?></strong></p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">1. Quotations &amp; Pre-Move Surveys</h2>
        <p style="color:#334155; line-height:1.75;">Online calculator figures are indicative estimates based on average household/vehicle sizes. Final binding quotations are confirmed in writing after a physical or video pre-move inventory survey confirming exact item volume, packing tier, floor levels, lift access, and truck parking distance.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">2. Prohibited &amp; Restricted Items</h2>
        <p style="color:#334155; line-height:1.75;">In compliance with Indian transport and highway safety laws, our vehicles do <strong>not</strong> transport cash, gold/jewelry, original legal deeds, firearms/ammunition, pressurized LPG cylinders, flammable fuels, acids, explosives, perishable food, or live animals. Two-wheeler tanks must contain less than 0.5 liters of petrol prior to dispatch.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">3. Documentation &amp; Taxes</h2>
        <p style="color:#334155; line-height:1.75;">Customers relocating vehicles interstate must provide copies of valid RC, Insurance, PUC, and owner government ID. GST is applicable as per prevailing Government of India tax regulations (5% GTA freight or 18% composite packing and shifting services). Official LR Bilty, GST Tax Invoices, and Money Receipts are issued for bank, PSU, defense, and corporate claims.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">4. Transit Insurance &amp; Liability</h2>
        <p style="color:#334155; line-height:1.75;">While our crews follow strict 5-layer protective packing protocols, highway transit involves external road and weather risks. Comprehensive All-Risk Transit Insurance is strongly recommended (1.5% to 3% of declared item value). Uninsured consignments are carried strictly at Owner's Risk under the Carriage by Road Act, 2007.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">5. Payment, Delivery &amp; Jurisdiction</h2>
        <p style="color:#334155; line-height:1.75;">All payments should be made exclusively to our official Axis Bank Current Account or authorized UPI/cash receipt issued by <?php echo BUSINESS_NAME; ?>. Please review our <a href="<?php echo SITE_BASE_URL; ?>/refund-and-cancellation-policy" style="color:#ff6a28; font-weight:600;">Refund &amp; Cancellation Policy</a> before booking. All disputes are subject to the exclusive jurisdiction of courts in Ranchi, Jharkhand.</p>

        <p style="color:#475569; font-size:0.95rem; margin-top:20px;"><strong>Support Helpline:</strong> <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" style="color:#ff6a28; font-weight:600;"><?php echo PRIMARY_PHONE; ?></a> &bull; <strong>Email:</strong> <a href="mailto:<?php echo OFFICIAL_EMAIL; ?>" style="color:#ff6a28; font-weight:600;"><?php echo OFFICIAL_EMAIL; ?></a></p>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
