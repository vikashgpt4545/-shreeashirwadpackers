<?php
/**
 * Jharkhand Service Areas & Regional Network Hub
 * Shree Ashirwad Packers and Movers
 * Central hub for all 24 Jharkhand districts, Ranchi localities, Bokaro sectors & sub-divisions
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/cluster-helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php render_seo_tags('jharkhand-service-areas'); ?>
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <main style="background:#f8fafc; padding:52px 0 68px;">
    <div class="container" style="max-width:1140px; margin:0 auto; padding:0 20px;">
      <nav aria-label="Breadcrumb" style="font-size:0.9rem; color:#64748b; margin-bottom:18px;">
        <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#0f223d; text-decoration:none;">Home</a> &rsaquo; <span>Jharkhand Service Areas</span>
      </nav>

      <div style="background:linear-gradient(135deg,#0f223d 0%,#1a365d 100%); color:#ffffff; border-radius:16px; padding:42px 32px; margin-bottom:36px;">
        <h1 style="font-size:2.2rem; margin:0 0 12px; color:#ffffff; font-weight:800;">Jharkhand Service Areas &amp; Relocation Network</h1>
        <p style="font-size:1.05rem; color:#cbd5e1; max-width:820px; line-height:1.7; margin:0 0 20px;">
          Dispatched directly from our verified <strong>Ranchi Headquarters (Harmu Housing Colony)</strong> and <strong>Bokaro Steel City Branch (Sector 12/A)</strong>, Shree Ashirwad Packers and Movers serves all 24 districts, municipal towns, industrial townships, and major blocks across Jharkhand.
        </p>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" class="btn-hero-call">Call: <?php echo PRIMARY_PHONE; ?></a>
          <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener noreferrer" class="btn-hero-whatsapp">WhatsApp Free Quote</a>
        </div>
      </div>

      <section style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:30px; margin-bottom:30px;">
        <h2 style="font-size:1.55rem; color:#0f223d; margin:0 0 14px;">Verified Physical Offices</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:20px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="margin:0 0 8px; color:#0f223d; font-size:1.15rem;"><a href="<?php echo SITE_BASE_URL; ?>/" style="color:#0f223d; text-decoration:none;">Ranchi Headquarters (Harmu)</a></h3>
            <p style="margin:0 0 8px; color:#475569; font-size:0.95rem;"><?php echo RANCHI_HQ_FULL_ADDRESS; ?></p>
            <a href="<?php echo GOOGLE_MAPS_DIRECTIONS_URL; ?>" target="_blank" rel="noopener noreferrer" style="color:#ff6a28; font-weight:700; font-size:0.9rem;">Get Directions &rarr;</a>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="margin:0 0 8px; color:#0f223d; font-size:1.15rem;"><a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-bokaro" style="color:#0f223d; text-decoration:none;">Bokaro Steel City Branch (Sector 12/A)</a></h3>
            <p style="margin:0 0 8px; color:#475569; font-size:0.95rem;"><?php echo BOKARO_BRANCH_FULL_ADDRESS; ?></p>
            <a href="<?php echo BOKARO_MAPS_DIRECTIONS_URL; ?>" target="_blank" rel="noopener noreferrer" style="color:#ff6a28; font-weight:700; font-size:0.9rem;">Get Directions &rarr;</a>
          </div>
        </div>
      </section>

      <section style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:30px; margin-bottom:30px;">
        <h2 style="font-size:1.55rem; color:#0f223d; margin:0 0 14px;">Major Ranchi Residential &amp; Commercial Localities</h2>
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-harmu-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Harmu Housing Colony</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-morabadi-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Morabadi</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-bariatu-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Bariatu</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-kanke" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Kanke Road</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-lalpur-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Lalpur</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-doranda-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Doranda</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-ashok-nagar-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Ashok Nagar</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-hatia-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Hatia / Dhurwa</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-namkum" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Namkum</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-booty-more-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Booty More</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-kokar-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Kokar</a>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-ratu-road-ranchi" style="padding:8px 14px; background:#f1f5f9; border-radius:8px; color:#0f223d; text-decoration:none; font-weight:600; font-size:0.9rem;">Ratu Road</a>
        </div>
      </section>

      <section style="background:#0f223d; border-radius:14px; padding:30px; color:#ffffff;">
        <h2 style="font-size:1.55rem; color:#ffffff; margin:0 0 12px;">All 24 Jharkhand Districts &amp; Block Directory</h2>
        <p style="color:#cbd5e1; margin:0 0 18px; font-size:0.95rem;">Select your district or town below to view tailored local &amp; intercity relocation details:</p>
        <?php render_footer_district_directory(); ?>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
