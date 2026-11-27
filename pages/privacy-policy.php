<?php
/**
 * Privacy Policy Page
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
  <?php render_seo_tags('privacy-policy'); ?>
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main style="background:#f8fafc; padding:56px 0 72px;">
    <div class="container" style="max-width:920px; margin:0 auto; padding:0 20px;">
      <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:40px 34px; box-shadow:0 4px 16px rgba(15,34,61,0.05);">
        <nav aria-label="Breadcrumb" style="font-size:0.88rem; color:#64748b; margin-bottom:18px;">
          <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#0f223d; text-decoration:none;">Home</a> &rsaquo; <span>Privacy Policy</span>
        </nav>

        <h1 style="font-size:2.1rem; color:#0f223d; margin:0 0 12px; font-weight:800;">Privacy Policy</h1>
        <p style="color:#64748b; font-size:0.95rem; margin-bottom:28px;">Last Updated: November 27, 2026 &bull; Applicable to <strong><?php echo BUSINESS_NAME; ?></strong> (<code>www.shreeashirwadpackers.com</code>)</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">1. Information We Collect</h2>
        <p style="color:#334155; line-height:1.75;">When you request a shifting quotation, schedule a pre-move survey, contact us via phone/WhatsApp, or confirm an invoice payment, we may collect your name, mobile number, email address, pickup and delivery addresses, inventory details, and payment transaction reference (UTR/Transaction ID). We do not store credit/debit card numbers or banking passwords on our website.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">2. How We Use Your Information</h2>
        <ul style="color:#334155; line-height:1.8; padding-left:20px;">
          <li>To calculate accurate packing, labor, vehicle, and transit insurance quotations.</li>
          <li>To coordinate doorstep pickup, container dispatch, GPS transit updates, and destination delivery.</li>
          <li>To issue official GST tax invoices, Consignment Notes (LR/Bilty), IBA-compliant reimbursement dossiers, and money receipts.</li>
          <li>To provide customer support and resolve transit insurance or service queries.</li>
        </ul>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">3. Data Protection &amp; Zero-Spam Commitment</h2>
        <p style="color:#334155; line-height:1.75;">Unlike third-party broker aggregators, <?php echo BUSINESS_NAME; ?> does <strong>not sell, rent, or distribute</strong> your phone number or inquiry data to external moving vendors or telemarketing agencies. Your contact details are used strictly by our authorized operational staff in Ranchi and Bokaro.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">4. Cookies &amp; Website Analytics</h2>
        <p style="color:#334155; line-height:1.75;">We use Google Analytics 4 and Google Ads conversion measurement cookies to understand website traffic, improve page performance, and measure service inquiries. You may disable cookies at any time through your browser settings.</p>

        <h2 style="font-size:1.35rem; color:#0f223d; margin:26px 0 10px;">5. Data Deletion &amp; Contact</h2>
        <p style="color:#334155; line-height:1.75;">To update or delete your inquiry details from our records, please email <a href="mailto:<?php echo OFFICIAL_EMAIL; ?>" style="color:#ff6a28; font-weight:600;"><?php echo OFFICIAL_EMAIL; ?></a> or call <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" style="color:#ff6a28; font-weight:600;"><?php echo PRIMARY_PHONE; ?></a>.</p>
        <p style="color:#475569; font-size:0.95rem; margin-top:16px;"><strong>Headquarters:</strong> <?php echo RANCHI_HQ_FULL_ADDRESS; ?><br><strong>Bokaro Branch:</strong> <?php echo BOKARO_BRANCH_FULL_ADDRESS; ?></p>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
