<?php
/**
 * Packers and Movers in Dhanbad - Shree Ashirwad Packers and Movers
 * Pure Core PHP Implementation
 * 
 * Target URL: https://www.shreeashirwadpackers.com/packers-and-movers-in-dhanbad
 * Title: Packers and Movers in Dhanbad - 8409531615
 * City/District: Dhanbad, Jharkhand (Coal Capital of India)
 * Branch Address: Bank More, Near Shramik Chowk, Dhanbad - 826001
 * Coordinates: 23.7957° N, 86.4304° E
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';

$page_title = "Packers and Movers in Dhanbad | Best Shifting Services Bank More - Shree Ashirwad";
$page_description = "Looking for the best packers and movers in Dhanbad? Shree Ashirwad Packers offers BCCL, IIT ISM & railway shifting, home, car & bike transport. Call +91 8409531615.";
$canonical_url = "https://www.shreeashirwadpackers.com/packers-and-movers-in-dhanbad";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <title><?php echo $page_title; ?></title>
  <meta name="description" content="<?php echo $page_description; ?>">
  <meta name="keywords" content="packers and movers in dhanbad, best movers and packers dhanbad, movers and packers near me in dhanbad, movers and packers dhanbad, packers and movers bank more dhanbad, packers and movers saraidhela dhanbad, packers and movers iit ism dhanbad, household shifting services dhanbad, car transport dhanbad, bike transport dhanbad, packing and moving company in dhanbad, local shifting in dhanbad">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="<?php echo htmlspecialchars(BUSINESS_NAME, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo $canonical_url; ?>">

  <!-- Open Graph / Facebook / WhatsApp Preview -->
  <meta property="og:locale" content="en_IN">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo $page_title; ?>">
  <meta property="og:description" content="<?php echo $page_description; ?>">
  <meta property="og:url" content="<?php echo $canonical_url; ?>">
  <meta property="og:site_name" content="<?php echo htmlspecialchars(BUSINESS_NAME, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image" content="<?php echo SITE_BASE_URL; ?>/images/residential-relocation-cartons-ranchi.jpg">
  <meta property="og:image:width" content="1204">
  <meta property="og:image:height" content="1600">
  <meta property="og:image:alt" content="Packers and Movers in Dhanbad Shree Ashirwad Packers">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo $page_title; ?>">
  <meta name="twitter:description" content="<?php echo $page_description; ?>">
  <meta name="twitter:image" content="<?php echo SITE_BASE_URL; ?>/images/residential-relocation-cartons-ranchi.jpg">

  <!-- Google Verification & Geo Tags -->
  <meta name="google-site-verification" content="<?php echo htmlspecialchars(GOOGLE_SITE_VERIFICATION, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="theme-color" content="#1a2b4c">
  <meta name="geo.region" content="IN-JH">
  <meta name="geo.placename" content="Dhanbad">
  <meta name="geo.position" content="23.7957;86.4304">
  <meta name="ICBM" content="23.7957, 86.4304">

  <!-- Favicons -->
  <link rel="icon" type="image/png" href="<?php echo SITE_BASE_URL; ?>/assets/images/favicon.png">
  <link rel="shortcut icon" href="<?php echo SITE_BASE_URL; ?>/favicon.ico">
  <link rel="apple-touch-icon" href="<?php echo SITE_BASE_URL; ?>/assets/images/favicon.png">

  <!-- Fonts & Core Stylesheet -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">

  <!-- Google Tag Manager / Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo GOOGLE_GTAG_ID; ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo GOOGLE_GTAG_ID; ?>');
  </script>

  <!-- Structured Data: MovingCompany / LocalBusiness Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "MovingCompany",
    "@id": "<?php echo $canonical_url; ?>/#movingcompany",
    "name": "Shree Ashirwad Packers and Movers Dhanbad",
    "alternateName": "Shree Ashirwad Packers Bank More Dhanbad",
    "url": "<?php echo $canonical_url; ?>",
    "logo": "<?php echo SITE_BASE_URL; ?>/assets/images/logo.png",
    "image": "<?php echo SITE_BASE_URL; ?>/images/residential-relocation-cartons-ranchi.jpg",
    "description": "<?php echo $page_description; ?>",
    "telephone": "<?php echo PRIMARY_PHONE_RAW; ?>",
    "email": "enquiry@shreeashirwadpackers.com",
    "priceRange": "₹₹",
    "keywords": "packers and movers in dhanbad, best packers and movers in dhanbad, movers and packers dhanbad, packers and movers bank more dhanbad, packers and movers saraidhela dhanbad, packers and movers iit ism dhanbad, household shifting services dhanbad, car transport dhanbad, bike transport dhanbad, iba approved packers and movers in dhanbad",
    "currenciesAccepted": "INR",
    "paymentAccepted": "Cash, UPI, Net Banking, Cheque",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Anandpuri Chowk, Vidyanagar Road, Harmu Housing Colony",
      "addressLocality": "Ranchi",
      "addressRegion": "Jharkhand",
      "postalCode": "834002",
      "addressCountry": "IN"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 23.3639813,
      "longitude": 85.3090259
    },
    "hasMap": "https://share.google/ThfGaS541NwFKVsQZ",
    "openingHoursSpecification": [
      {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      }
    ],
    "areaServed": [
      { "@type": "City", "name": "Dhanbad" },
      { "@type": "AdministrativeArea", "name": "Bank More" },
      { "@type": "AdministrativeArea", "name": "Saraidhela" },
      { "@type": "AdministrativeArea", "name": "Hirapur" },
      { "@type": "AdministrativeArea", "name": "IIT ISM Dhanbad" },
      { "@type": "AdministrativeArea", "name": "Jharia" },
      { "@type": "AdministrativeArea", "name": "Katras" },
      { "@type": "AdministrativeArea", "name": "Sindri" },
      { "@type": "AdministrativeArea", "name": "Govindpur" }
    ]
  }
  </script>

  <!-- Structured Data: BreadcrumbList Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "<?php echo SITE_BASE_URL; ?>/"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Jharkhand Service Areas",
        "item": "<?php echo SITE_BASE_URL; ?>/jharkhand-service-areas"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "name": "Packers and Movers in Dhanbad",
        "item": "<?php echo $canonical_url; ?>"
      }
    ]
  }
  </script>

  <!-- Structured Data: FAQPage Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "Why is Shree Ashirwad the preferred packers and movers in Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Shree Ashirwad Packers operates daily direct dispatch serving Bank More, Saraidhela, and all Dhanbad localities from our verified Bokaro branch and Ranchi HQ. We bring 15+ years of specialized experience in BCCL executive relocations, IIT (ISM) faculty transfers, IBA-approved billing, dedicated GPS container trucks, and multi-layer protective packaging."
        }
      },
      {
        "@type": "Question",
        "name": "Do you provide IBA-approved bills for BCCL, CIMFR, and Railway employee transfer claims in Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes. We provide 100% verified IBA-compliant documentation including GST tax invoices, consignment bilty, computerized itemized packing lists, and insurance certificates accepted by BCCL, CIMFR, Indian Railways, nationalized banks, and central government organizations."
        }
      },
      {
        "@type": "Question",
        "name": "What are the local house shifting charges in Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Local shifting charges in Dhanbad start from ₹3,000 to ₹4,800 for a 1 BHK, ₹5,200 to ₹9,000 for a 2 BHK, and ₹8,500 to ₹14,500 for a 3 BHK, depending on packaging material choices, floor level, and elevator availability."
        }
      },
      {
        "@type": "Question",
        "name": "Can you shift household goods and lab equipment from IIT (ISM) Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, we regularly handle faculty residential shifting, research equipment transport, and student room relocations at IIT (ISM) Dhanbad, employing anti-static packing, customized wooden crates, and express door-to-door delivery across India."
        }
      },
      {
        "@type": "Question",
        "name": "How do you protect household furniture from coal dust and road grime in Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Given Dhanbad's active mining and industrial environment, we wrap all sofas, mattresses, and wooden furniture in airtight high-tensile stretch film before applying corrugated sheets and bubble wrap. All shipments travel in hermetically sealed all-weather container trucks."
        }
      },
      {
        "@type": "Question",
        "name": "What is the cost of car and bike transport from Dhanbad to Delhi, Kolkata, or Bangalore?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Bike transportation starts from ₹2,500 to ₹4,500 for nearby states and ₹4,000 to ₹7,500 for South India. Car carriers start from ₹9,500 to ₹16,000 for Kolkata/Patna and ₹18,000 to ₹32,000 for Delhi/Bangalore, including transit insurance."
        }
      },
      {
        "@type": "Question",
        "name": "Do you serve surrounding mining towns like Jharia, Katras, Sindri, and Govindpur?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, our moving network provides complete doorstep packing and delivery services throughout Dhanbad district, including Jharia, Katras, Sindri, Govindpur, Nirsa, Chirkunda, Putki, and Maithon."
        }
      },
      {
        "@type": "Question",
        "name": "How quickly can you organize a move in Dhanbad?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "For local moves within Dhanbad, we can mobilize our packing team within 3 to 4 hours of your booking confirmation. For interstate relocations, we recommend scheduling 2 to 3 days in advance."
        }
      }
    ]
  }
  </script>
</head>
<body>

  <!-- Header Navigation -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="mainContent">

    <!-- Hero Section -->
    <section class="page-hero" style="position:relative; padding: 70px 0 50px; background: linear-gradient(135deg, #0b1727 0%, #102a45 60%, #1a3a5f 100%); color: #ffffff; overflow: hidden;">
      <div class="hero-glow hero-glow-1" style="position:absolute; top:-100px; left:-100px; width:400px; height:400px; background:radial-gradient(circle, rgba(255,106,40,0.15) 0%, rgba(255,106,40,0) 70%); border-radius:50%; pointer-events:none;"></div>
      <div class="hero-glow hero-glow-2" style="position:absolute; bottom:-100px; right:-100px; width:500px; height:500px; background:radial-gradient(circle, rgba(30,144,255,0.15) 0%, rgba(30,144,255,0) 70%); border-radius:50%; pointer-events:none;"></div>
      
      <div class="container page-hero-wrapper" style="position:relative; z-index:2; max-width:1140px; margin:0 auto; padding:0 20px;">
        <nav class="breadcrumb-trail" aria-label="Breadcrumb" style="margin-bottom:20px; font-size:0.9rem; color:#94a3b8;">
          <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#cbd5e1; text-decoration:none;">Home</a>
          <span class="breadcrumb-sep" style="margin:0 8px; color:#64748b;">&gt;</span>
          <a href="<?php echo SITE_BASE_URL; ?>/#services" style="color:#cbd5e1; text-decoration:none;">Services</a>
          <span class="breadcrumb-sep" style="margin:0 8px; color:#64748b;">&gt;</span>
          <span aria-current="page" style="color:#ff6a28; font-weight:600;">Packers and Movers in Dhanbad</span>
        </nav>
        
        <h1 class="page-hero-title" style="font-size: clamp(2rem, 4vw, 3rem); font-weight:800; line-height:1.2; margin-bottom:18px;">
          Packers and Movers in Dhanbad - <span class="gradient-text" style="background: linear-gradient(90deg, #ff6a28, #ff8c52); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Shree Ashirwad Packers</span>
        </h1>
        
        <p class="page-hero-subtitle" style="font-size:1.15rem; line-height:1.7; color:#cbd5e1; max-width:880px; margin-bottom:14px;">
          Looking for the <strong>best packers and movers in Dhanbad</strong>? We provide trusted household shifting, BCCL employee transfers, IIT ISM moves, office relocation, bike transport, car transport, and complete moving solutions at affordable prices across Dhanbad, Bank More, Saraidhela, and pan-India.
        </p>
        <p style="font-size:1.02rem; line-height:1.65; color:#cbd5e1; max-width:880px; margin-bottom:24px;">
          Our experienced team offers safe packing, loading, unloading, transportation, and unpacking services across Dhanbad and nearby areas with timely delivery support. As one of the top-rated movers and packers near Dhanbad, we help families, mining engineers, professors, and railway staff relocate locally and across Jharkhand without hassle.
        </p>

        <div class="hero-cta-buttons" style="display:flex; flex-wrap:wrap; gap:16px; align-items:center;">
          <a href="tel:+918409531615" class="btn-primary-custom" style="display:inline-flex; align-items:center; gap:10px; background:#ff6a28; color:#ffffff; padding:14px 28px; border-radius:8px; font-weight:700; text-decoration:none; box-shadow: 0 4px 15px rgba(255,106,40,0.35); transition: all 0.3s ease;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.72 11.72 0 003.68.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.68 1 1 0 01-.24 1.02l-2.23 2.09z"/></svg>
            Call Dhanbad Helpline: +91 8409531615
          </a>
          <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-custom" style="display:inline-flex; align-items:center; gap:10px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.25); color:#ffffff; padding:14px 26px; border-radius:8px; font-weight:600; text-decoration:none; backdrop-filter:blur(6px); transition: all 0.3s ease;">
            WhatsApp Moving Estimate &rarr;
          </a>
        </div>
      </div>
    </section>

    <!-- Trust Credentials Bar -->
    <section class="credentials-bar-section" style="background:#ffffff; padding:30px 0; border-bottom:1px solid #e2e8f0;">
      <div class="container" style="max-width:1140px; margin:0 auto; padding:0 20px;">
        <div class="credentials-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; align-items:center;">
          
          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#fff2eb; color:#ff6a28; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">16+ Years</div>
              <div style="font-size:0.88rem; color:#64748b;">Relocation Excellence</div>
            </div>
          </div>

          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#eff6ff; color:#2563eb; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">IBA Approved</div>
              <div style="font-size:0.88rem; color:#64748b;">100% Claim Reimbursement</div>
            </div>
          </div>

          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#f0fdf4; color:#16a34a; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">5-Layer Packing</div>
              <div style="font-size:0.88rem; color:#64748b;">Zero-Damage Guarantee</div>
            </div>
          </div>

          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#fef3c7; color:#d97706; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">Dedicated Fleet</div>
              <div style="font-size:0.88rem; color:#64748b;">Closed Container Trucks</div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Main Content Body -->
    <div class="container" style="max-width:1140px; margin:50px auto; padding:0 20px;">
      
          <!-- Competitor Ranking Keyword Content Box -->
    <section style="padding: 40px 0 20px; background: #ffffff;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 5px solid #0d47a1; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                <h3 style="color: #0f172a; font-size: 1.5rem; font-weight: 700; margin-top: 0; margin-bottom: 16px;">
                    Packers and Movers in Dhanbad
                </h3>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    Looking for the <strong>best packers and movers in Dhanbad</strong>? Shree Ashirwad Packers and Movers provides trusted <strong>household shifting</strong>, commercial <strong>office relocation</strong>, specialized <strong>bike transport</strong>, secure <strong>car transport</strong>, and complete moving solutions at affordable prices.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    Our experienced team offers safe packing, loading, unloading, direct transit transportation, and unpacking services across Dhanbad and nearby areas with timely delivery support.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    As one of the <strong>top-rated packers and movers near Dhanbad</strong>, we help families, military personnel, corporate executives, and businesses relocate locally and across Jharkhand without hassle.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    We cover major localities including Dhanbad, Jharkhand along with nearby residential colonies, commercial centers, and industrial areas for fast and reliable shifting services.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    Whether you need <strong>local shifting in Dhanbad</strong>, intercity relocation, <strong>office moving</strong>, luggage transport, or vehicle transportation, our trained staff ensures secure handling and professional support.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    Customers choose our <strong>movers and packers service in Dhanbad</strong> for transparent pricing, careful goods handling, quick booking assistance, and dependable relocation planning.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    We also provide <strong>nearby packers and movers</strong> support with <strong>pincode-based scheduling</strong>, <strong>same-day shifting assistance</strong>, <strong>floor-to-floor handling</strong>, and flexible moving options.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    From small apartments (1 BHK, 2 BHK, 3 BHK) to large bungalows and corporate setups, our <strong>packing and moving company in Dhanbad</strong> delivers affordable, safe, and stress-free relocation services.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 12px;">
                    If you are searching for reliable <strong>movers and packers near me in Dhanbad</strong>, our local team is available 24/7 for <strong>home shifting</strong>, storage, transport, and complete relocation assistance.
                </p>
                <p style="font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 0;">
                    Our <strong>professional packers and movers service in Dhanbad</strong> is designed for safe household shifting, commercial relocation, <strong>furniture moving</strong>, and <strong>long-distance transportation</strong> at verified <strong>cheap and affordable packers and movers charges in Dhanbad</strong>. Call <strong><a href="tel:+918409531615" style="color: #0d47a1; font-weight: 700; text-decoration: none;">+91 8409531615</a></strong> for an instant quotation.
                </p>
            </div>
        </div>
    </section>
    <!-- Section 1: Detailed Introduction & Local Context -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          <div>
            <span style="background:#fff2eb; color:#ff6a28; padding:4px 12px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Dhanbad Relocation Specialists
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              Reliable Packers and Movers in Dhanbad &amp; Bank More
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:16px;">
              Dhanbad is renowned as India's premier coal mining and energy hub, housing the sprawling headquarters of <strong>Bharat Coking Coal Limited (BCCL)</strong>, the prestigious <strong>Indian Institute of Technology (Indian School of Mines), Dhanbad</strong>, the <strong>Central Institute of Mining and Fuel Research (CIMFR)</strong>, and the bustling Dhanbad Railway Division of East Central Railway. The city is a vibrant nexus of engineers, scientists, miners, professors, railway personnel, and thriving business families.
            </p>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:20px;">
              Operating in Dhanbad demands specialized logistics expertise. From combating pervasive coal dust and fine road particles with airtight multi-tier wrapping to navigating dense commercial traffic near Bank More, Shramik Chowk, and Park Market, ordinary movers often fall short. Shree Ashirwad Packers and Movers has operated an on-ground regional office at <strong>Bank More, Near Shramik Chowk (PIN 826001)</strong> for over 16 years, giving our clients unmatched local responsiveness and reliability.
            </p>
            
            <!-- Quick Feature Highlight Pills -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:24px;">
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; display:flex; align-items:center; gap:10px;">
                <span style="color:#ff6a28; font-weight:800; font-size:1.1rem;">&#10003;</span>
                <span style="font-size:0.9rem; font-weight:600; color:#0f223d;">IBA Approved Invoices</span>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; display:flex; align-items:center; gap:10px;">
                <span style="color:#ff6a28; font-weight:800; font-size:1.1rem;">&#10003;</span>
                <span style="font-size:0.9rem; font-weight:600; color:#0f223d;">BCCL &amp; IIT ISM Moves</span>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; display:flex; align-items:center; gap:10px;">
                <span style="color:#ff6a28; font-weight:800; font-size:1.1rem;">&#10003;</span>
                <span style="font-size:0.9rem; font-weight:600; color:#0f223d;">Anti-Dust 5-Layer Packing</span>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; display:flex; align-items:center; gap:10px;">
                <span style="color:#ff6a28; font-weight:800; font-size:1.1rem;">&#10003;</span>
                <span style="font-size:0.9rem; font-weight:600; color:#0f223d;">NH-19 GT Road Express</span>
              </div>
            </div>

          </div>

          <!-- Image 1: Correct 3:4 Aspect Ratio Container -->
          <div style="display:flex; justify-content:center;">
            <figure style="margin:0; max-width:400px; width:100%;">
              <div style="position:relative; width:100%; aspect-ratio:3/4; border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.08); background:#f1f5f9;">
                <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/residential-relocation-cartons-ranchi.jpg" 
                  alt="Residential relocation cartons and household packing in Dhanbad" 
                  loading="lazy" 
                  style="width:100%; height:100%; object-fit:cover; display:block;"
                >
              </div>
              <figcaption style="margin-top:10px; font-size:0.85rem; color:#64748b; text-align:center; font-style:italic;">
                Heavy-duty corrugated cartons and protective packaging in Dhanbad
              </figcaption>
            </figure>
          </div>
        </div>

        <div style="background: #eff6ff; border-left: 4px solid #2563eb; padding: 22px; margin: 30px 0; border-radius: 0 8px 8px 0; border: 1px solid #dbeafe; border-left: 4px solid #2563eb;">
          <h3 style="font-size: 18px; font-weight: 700; color: #1e3a8a; margin-top: 0; margin-bottom: 12px;">Top-Rated Moving & Packing Solutions in Dhanbad</h3>
          <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 12px;">
            We cover major localities including <strong>Bank More, Saraidhela, Hirapur, Koyla Nagar, IIT ISM Campus, Park Market, Dhansar, Jharia Road, Bartand, Govindpur (GT Road), and Shramik Chowk</strong> along with nearby residential and colliery areas for fast and reliable shifting services.
          </p>
          <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 12px;">
            Whether you need local shifting in Dhanbad, intercity relocation to Bokaro Steel City (35 km), Ranchi (150 km), Asansol (60 km), Kolkata (260 km), or New Delhi, office moving, or vehicle transportation, our trained staff ensures secure handling and professional support. Customers choose our <strong>movers and packers service in Dhanbad</strong> for transparent pricing, careful goods handling, quick booking assistance, and dependable relocation planning.
          </p>
          <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 12px;">
            We also provide nearby packers and movers support with pincode-based scheduling (PIN 826001), same-day shifting assistance, floor-to-floor handling, and flexible moving options. From mining executive bungalows to modern high-rise apartments, our <strong>packing and moving company in Dhanbad</strong> delivers affordable, safe, and stress-free relocation services.
          </p>
          <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 0;">
            If you are searching for reliable <strong>movers and packers near me in Dhanbad</strong>, our local team is available 24/7 for home shifting, storage, transport, and complete relocation assistance across the Coal Capital and nationwide destinations.
          </p>
        </div>

        <!-- Three Column Key Moving Drivers Box -->
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:28px; margin-top:35px;">
          <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:16px;">
            Key Relocation Triggers in the Dhanbad Mining &amp; Academic Belt
          </h3>
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
            <div style="background:#ffffff; border:1px solid #edf2f7; border-radius:8px; padding:18px;">
              <h4 style="font-size:1.05rem; font-weight:700; color:#ff6a28; margin-bottom:8px;">BCCL &amp; Coal India Transfers</h4>
              <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">
                Regular transfers of mining engineers, general managers, and administrative officers at Koyla Bhawan and colliery areas require authorized IBA moving bills for complete reimbursement.
              </p>
            </div>
            <div style="background:#ffffff; border:1px solid #edf2f7; border-radius:8px; padding:18px;">
              <h4 style="font-size:1.05rem; font-weight:700; color:#2563eb; margin-bottom:8px;">IIT (ISM) &amp; CIMFR Faculty Moves</h4>
              <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">
                Academic professors, research scientists, and students at IIT (ISM) Dhanbad and CIMFR require specialized packing for laboratory instruments, computer hardware, and study materials.
              </p>
            </div>
            <div style="background:#ffffff; border:1px solid #edf2f7; border-radius:8px; padding:18px;">
              <h4 style="font-size:1.05rem; font-weight:700; color:#16a34a; margin-bottom:8px;">Grand Trunk Road Industrial Logistics</h4>
              <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">
                Direct access to NH-19 via Govindpur links Dhanbad directly to Kolkata, Durgapur, Asansol, and New Delhi, ensuring swift, non-stop interstate container transit.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 2: Comprehensive Relocation Services in Dhanbad -->
      <section style="margin-bottom:60px;">
        <h2 style="font-size:2rem; font-weight:800; color:#0f223d; margin-bottom:16px;">
          Comprehensive Shifting &amp; Relocation Services in Dhanbad
        </h2>
        <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:30px;">
          From private apartments in Saraidhela and Hirapur to corporate PSU townships in Koyla Nagar, we offer an exhaustive array of relocation services executed by trained in-house personnel.
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px; margin-bottom:35px;">
          
          <!-- Service Card 1 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#ff6a28; font-size:1.8rem; margin-bottom:12px;">&#127968;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/residential-shifting/" style="color:#0f223d; text-decoration:none;">Household Shifting Services</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Complete home relocation for independent houses, apartments, and government quarters in Dhanbad. We dismantle double beds, wrap wooden wardrobes, pack delicate kitchenware, and unpack everything at your destination.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/residential-shifting/" style="color:#ff6a28; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Home Shifting &rarr;</a>
          </div>

          <!-- Service Card 2 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#2563eb; font-size:1.8rem; margin-bottom:12px;">&#127973;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/business-shifting/" style="color:#0f223d; text-decoration:none;">BCCL &amp; Corporate Shifting</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Seamless commercial shifting for corporate mining offices, bank branches, and administrative departments in Dhanbad. We handle IT workstation packing, server setups, and confidential document organization.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/business-shifting/" style="color:#2563eb; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Corporate Shifting &rarr;</a>
          </div>

          <!-- Service Card 3 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#16a34a; font-size:1.8rem; margin-bottom:12px;">&#128663;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/vehicle-shifting/" style="color:#0f223d; text-decoration:none;">Car Carrier &amp; Bike Transport</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Safe, insured automobile relocation from Dhanbad to Kolkata, Ranchi, Patna, Delhi NCR, and Bengaluru. Enclosed car carriers with wheel locking mechanisms and wooden crating for two-wheelers ensure scratch-free transit.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/vehicle-shifting/" style="color:#16a34a; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Vehicle Shifting &rarr;</a>
          </div>

          <!-- Service Card 4 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#8b5cf6; font-size:1.8rem; margin-bottom:12px;">&#128230;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/packing-and-unpacking/" style="color:#0f223d; text-decoration:none;">5-Layer Protective Packaging</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Scientific packing employing virgin bubble wrap, heavy-duty corrugated sheets, corner foam protectors, and airtight stretch wraps. Specialized custom wooden crates are provided for televisions, temple mandirs, and glass tops.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/packing-and-unpacking/" style="color:#8b5cf6; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Packing Services &rarr;</a>
          </div>

          <!-- Service Card 5 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#ea580c; font-size:1.8rem; margin-bottom:12px;">&#128651;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/loading-and-unloading-services/" style="color:#0f223d; text-decoration:none;">Loading &amp; Unloading Services</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Trained laborers equipped with hydraulic trolleys, heavy lifting straps, and furniture dollies handle heavy wooden wardrobes, godrej almirahs, and washing machines safely across high-rise staircases and elevators.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/loading-and-unloading-services/" style="color:#ea580c; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Loading Services &rarr;</a>
          </div>

          <!-- Service Card 6 -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:26px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="color:#0284c7; font-size:1.8rem; margin-bottom:12px;">&#127981;</div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
                <a href="<?php echo SITE_BASE_URL; ?>/warehouse-service/" style="color:#0f223d; text-decoration:none;">Warehousing &amp; Storage</a>
              </h3>
              <p style="font-size:0.95rem; line-height:1.6; color:#475569; margin-bottom:16px;">
                Secure, moisture-protected, and 24/7 CCTV-monitored warehouse storage facility in Dhanbad. Perfect for storing household goods, office archives, or retail inventory during home renovations or job transfers.
              </p>
            </div>
            <a href="<?php echo SITE_BASE_URL; ?>/warehouse-service/" style="color:#0284c7; font-weight:600; font-size:0.92rem; text-decoration:none;">Explore Storage Solutions &rarr;</a>
          </div>

        </div>
      </section>

      <!-- Section 3: Specialized 5-Layer Packing & Second Image -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          
          <!-- Image 2: Correct 3:4 Aspect Ratio Container -->
          <div style="display:flex; justify-content:center; order:2;">
            <figure style="margin:0; max-width:400px; width:100%;">
              <div style="position:relative; width:100%; aspect-ratio:3/4; border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.08); background:#f1f5f9;">
                <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/kitchen-crockery-bubble-packing-ranchi.jpg" 
                  alt="Delicate glassware and crockery bubble wrapping in Dhanbad" 
                  loading="lazy" 
                  style="width:100%; height:100%; object-fit:cover; display:block;"
                >
              </div>
              <figcaption style="margin-top:10px; font-size:0.85rem; color:#64748b; text-align:center; font-style:italic;">
                Air-bubble cushioning and cell separators for fragile kitchen items in Dhanbad
              </figcaption>
            </figure>
          </div>

          <div style="order:1;">
            <span style="background:#fff2eb; color:#ff6a28; padding:4px 12px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Zero-Damage Methodology
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              5-Layer Protective Packing Engineered for Mining Hub Conditions
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:20px;">
              Dhanbad's active mining operations and heavy highway traffic produce elevated levels of airborne dust and soot. Our specialized 5-stage wrapping protocol ensures your costly furniture, upholstery, and fine chinaware remain spotless and completely unscratched:
            </p>

            <div style="display:flex; flex-direction:column; gap:16px;">
              <div style="display:flex; gap:14px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:#fff2eb; color:#ff6a28; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">1</div>
                <div>
                  <h4 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Airtight Cling Wrapping (Dust &amp; Moisture Seal)</h4>
                  <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">Heavy-gauge stretch film encapsulates sofas, mattresses, and dining chairs, creating an impenetrable barrier against coal dust, grease, and atmospheric moisture.</p>
                </div>
              </div>

              <div style="display:flex; gap:14px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:#fff2eb; color:#ff6a28; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">2</div>
                <div>
                  <h4 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:4px;">High-Density Bubble Cushioning</h4>
                  <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">Virgin multi-layer bubble wrap cushions glassware, kitchen appliances, marble mandirs, and electronic monitors against transit shocks along NH-19.</p>
                </div>
              </div>

              <div style="display:flex; gap:14px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:#fff2eb; color:#ff6a28; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">3</div>
                <div>
                  <h4 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:4px;">5-Ply Heavy Corrugated Boards &amp; Edge Angles</h4>
                  <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">Heavy-duty edge protectors shield wardrobe corners, tables, and refrigerator sides from blunt impact during stair climbing and truck loading.</p>
                </div>
              </div>

              <div style="display:flex; gap:14px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:#fff2eb; color:#ff6a28; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">4</div>
                <div>
                  <h4 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Custom Wooden Crating for Fragiles</h4>
                  <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">OLED/LED television screens, delicate scientific lab gear, and crystal chandeliers are packed inside tailor-built wooden frames strapped with heavy-duty bands.</p>
                </div>
              </div>

              <div style="display:flex; gap:14px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:#fff2eb; color:#ff6a28; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">5</div>
                <div>
                  <h4 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Sealed All-Weather Container Transit</h4>
                  <p style="font-size:0.92rem; line-height:1.6; color:#475569; margin:0;">Goods travel exclusively in all-weather, sealed container vehicles with zero exposure to rain or highway dust, backed by live GPS tracking.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 4: Localities Served in Dhanbad -->
      <section style="margin-bottom:60px;">
        <h2 style="font-size:2rem; font-weight:800; color:#0f223d; margin-bottom:16px;">
          Localities &amp; Industrial Townships We Serve in Dhanbad
        </h2>
        <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:30px;">
          With our primary branch situated in Bank More, our moving teams operate across every sector, colony, and township within Dhanbad district.
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px;">
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
              <span style="color:#ff6a28;">&#128205;</span> Core Urban Residential Areas
            </h3>
            <ul style="padding-left:18px; margin:0; color:#475569; font-size:0.95rem; line-height:1.9;">
              <li><strong>Bank More:</strong> Primary commercial &amp; branch office hub</li>
              <li><strong>Saraidhela:</strong> Posh residential high-rises &amp; shopping malls</li>
              <li><strong>Hirapur:</strong> Vibrant residential &amp; educational locality</li>
              <li><strong>Housing Colony:</strong> Established government &amp; private homes</li>
              <li><strong>Bartand:</strong> Central transit point &amp; bus terminal area</li>
              <li><strong>Park Market:</strong> Bustling commercial &amp; family residential belt</li>
              <li><strong>Dhansar:</strong> High-density trading &amp; residential zone</li>
            </ul>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
              <span style="color:#2563eb;">&#128205;</span> Institutional &amp; PSU Townships
            </h3>
            <ul style="padding-left:18px; margin:0; color:#475569; font-size:0.95rem; line-height:1.9;">
              <li><strong>IIT (ISM) Campus:</strong> Faculty quarters &amp; student hostel moves</li>
              <li><strong>Koyla Nagar:</strong> BCCL headquarters &amp; officer residential colony</li>
              <li><strong>CIMFR Colony:</strong> Scientific research staff &amp; lab facilities</li>
              <li><strong>Railway Colony:</strong> Dhanbad Division railway quarters</li>
              <li><strong>Kusunda &amp; Putki:</strong> BCCL mining administrative zones</li>
              <li><strong>Loyabad &amp; Sijua:</strong> Colliery employee residences</li>
            </ul>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
              <span style="color:#16a34a;">&#128205;</span> Surrounding Industrial Belts
            </h3>
            <ul style="padding-left:18px; margin:0; color:#475569; font-size:0.95rem; line-height:1.9;">
              <li><strong>Govindpur:</strong> NH-19 industrial corridor &amp; logistics parks</li>
              <li><strong>Katras:</strong> Commercial trading &amp; mining township</li>
              <li><strong>Jharia:</strong> Historic business &amp; residential hub</li>
              <li><strong>Sindri:</strong> Industrial township &amp; BIT Sindri campus</li>
              <li><strong>Chirkunda &amp; Nirsa:</strong> Border industrial zone to West Bengal</li>
              <li><strong>Maithon:</strong> Dam residential colony &amp; DVC township</li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Section 5: Transparent Pricing & Inter-City Transit Times -->
      <section style="margin-bottom:60px;">
        <h2 style="font-size:2rem; font-weight:800; color:#0f223d; margin-bottom:16px;">
          Affordable Relocation Pricing &amp; Transit Times from Dhanbad
        </h2>
        <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:30px;">
          We believe in complete billing transparency. No surprise fees, no hidden labor charges, and no fuel surcharges after booking. Here is an honest estimate for local and interstate moves from Dhanbad.
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:24px;">
          
          <!-- Local Pricing Table -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:16px;">
              Local Shifting Rates in Dhanbad &amp; Suburbs
            </h3>
            <div style="overflow-x:auto;">
              <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.92rem;">
                <thead>
                  <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                    <th style="padding:10px; color:#0f223d;">Move Size</th>
                    <th style="padding:10px; color:#0f223d;">Packing &amp; Materials</th>
                    <th style="padding:10px; color:#0f223d;">Labor Charges</th>
                    <th style="padding:10px; color:#0f223d;">Total Estimate</th>
                  </tr>
                </thead>
                <tbody>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">1 BHK Apartment</td>
                    <td style="padding:10px;">₹1,200 - ₹2,000</td>
                    <td style="padding:10px;">₹1,800 - ₹2,800</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹3,000 - ₹4,800</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">2 BHK Apartment</td>
                    <td style="padding:10px;">₹2,200 - ₹3,800</td>
                    <td style="padding:10px;">₹3,000 - ₹5,200</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹5,200 - ₹9,000</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">3 BHK Apartment</td>
                    <td style="padding:10px;">₹3,800 - ₹6,000</td>
                    <td style="padding:10px;">₹4,700 - ₹8,500</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹8,500 - ₹14,500</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">4 BHK / Bungalow</td>
                    <td style="padding:10px;">₹5,500 - ₹9,500</td>
                    <td style="padding:10px;">₹6,500 - ₹12,500</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹12,000 - ₹22,000</td>
                  </tr>
                  <tr>
                    <td style="padding:10px; font-weight:600;">Two-Wheeler Move</td>
                    <td style="padding:10px;">₹600 - ₹1,200</td>
                    <td style="padding:10px;">₹600 - ₹1,000</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹1,200 - ₹2,200</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Interstate Transit Table -->
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:16px;">
              Interstate Transit Times from Dhanbad
            </h3>
            <div style="overflow-x:auto;">
              <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.92rem;">
                <thead>
                  <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                    <th style="padding:10px; color:#0f223d;">Destination</th>
                    <th style="padding:10px; color:#0f223d;">Distance</th>
                    <th style="padding:10px; color:#0f223d;">Transit Time</th>
                    <th style="padding:10px; color:#0f223d;">Household Range</th>
                  </tr>
                </thead>
                <tbody>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">Dhanbad to Kolkata</td>
                    <td style="padding:10px;">270 km</td>
                    <td style="padding:10px;">Same Day / 24 Hours</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹11,000 - ₹22,000</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9; background:#fff7ed;">
                    <td style="padding:10px; font-weight:700;"><a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-ranchi-packers-and-movers" style="color:#c2410c; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">Dhanbad to Ranchi &rarr;</a></td>
                    <td style="padding:10px;">150 km</td>
                    <td style="padding:10px; font-weight:600; color:#15803d;">Same Day Express (3.5 - 5 Hrs)</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹7,000 - ₹17,500</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">Dhanbad to Bokaro</td>
                    <td style="padding:10px;">45 km</td>
                    <td style="padding:10px;">Same Day (3-4 Hours)</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹4,500 - ₹9,500</td>
                  </tr>
                  <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px; font-weight:600;">Dhanbad to Patna</td>
                    <td style="padding:10px;">315 km</td>
                    <td style="padding:10px;">24 - 36 Hours</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹13,500 - ₹26,000</td>
                  </tr>
                  <tr>
                    <td style="padding:10px; font-weight:600;">Dhanbad to New Delhi</td>
                    <td style="padding:10px;">1,200 km</td>
                    <td style="padding:10px;">3 - 4 Days</td>
                    <td style="padding:10px; font-weight:700; color:#ff6a28;">₹22,000 - ₹46,000</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </section>

      <!-- Section 6: Closed Containers & Third Image -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          <div>
            <span style="background:#fff2eb; color:#ff6a28; padding:4px 12px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Modern Container Fleet
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              All-Weather Sealed Container Trucks with GPS Tracking
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:16px;">
              Never risk your expensive home assets on open-body trucks exposed to rain, road debris, and soot. Shree Ashirwad Packers deploys a specialized fleet of closed, lockable container trucks equipped with live satellite tracking for complete cargo security.
            </p>
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:20px;">
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px;">
                <h4 style="font-size:0.95rem; font-weight:700; color:#0f223d; margin-bottom:4px;">100% Weatherproof Steel Body</h4>
                <p style="font-size:0.85rem; color:#64748b; margin:0; line-height:1.5;">Heavy-gauge steel container keeps rain, dirt, dust, and highway soot away from your belongings.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px;">
                <h4 style="font-size:0.95rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Real-Time GPS Tracking</h4>
                <p style="font-size:0.85rem; color:#64748b; margin:0; line-height:1.5;">Monitor your consignment's location 24/7 with automated SMS and WhatsApp milestone notifications.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px;">
                <h4 style="font-size:0.95rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Zero Transshipment Policy</h4>
                <p style="font-size:0.85rem; color:#64748b; margin:0; line-height:1.5;">Goods remain untouched inside the container from pickup in Dhanbad to delivery at your destination.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px;">
                <h4 style="font-size:0.95rem; font-weight:700; color:#0f223d; margin-bottom:4px;">Direct NH-19 Transit Routes</h4>
                <p style="font-size:0.85rem; color:#64748b; margin:0; line-height:1.5;">Direct access to the Delhi-Kolkata highway ensures fastest transit times and minimal road delays.</p>
              </div>
            </div>

            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Relocating to other major Jharkhand cities from Dhanbad? Explore our high-frequency routes to <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-bokaro" title="Packers and Movers in Bokaro" style="color: #ff6a28; font-weight: 600; text-decoration: underline;">Bokaro Steel City</a>, <a href="<?php echo SITE_BASE_URL; ?>/" title="Packers and Movers in Ranchi" style="color: #ff6a28; font-weight: 600; text-decoration: underline;">Ranchi</a>, <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-jamshedpur" title="Packers and Movers in Jamshedpur" style="color: #ff6a28; font-weight: 600; text-decoration: underline;">Jamshedpur</a>, <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-deoghar" title="Packers and Movers in Deoghar" style="color: #ff6a28; font-weight: 600; text-decoration: underline;">Deoghar</a>, and <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-giridih" title="Packers and Movers in Giridih" style="color: #ff6a28; font-weight: 600; text-decoration: underline;">Giridih</a>.
            </p>
          </div>

          <!-- Image 3: Correct 3:4 Aspect Ratio Container -->
          <div style="display:flex; justify-content:center;">
            <figure style="margin:0; max-width:400px; width:100%;">
              <div style="position:relative; width:100%; aspect-ratio:3/4; border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.08); background:#f1f5f9;">
                <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/safe-transit-container-truck-ranchi.jpg" 
                  alt="All-weather container truck for safe shifting in Dhanbad" 
                  loading="lazy" 
                  style="width:100%; height:100%; object-fit:cover; display:block;"
                >
              </div>
              <figcaption style="margin-top:10px; font-size:0.85rem; color:#64748b; text-align:center; font-style:italic;">
                Dedicated closed container vehicle for interstate transit from Dhanbad
              </figcaption>
            </figure>
          </div>
        </div>
      </section>

      <!-- Section 7: Electronics & Heavy Appliance Crating + Fourth Image -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          
          <!-- Image 4: Correct 3:4 Aspect Ratio Container -->
          <div style="display:flex; justify-content:center; order:2;">
            <figure style="margin:0; max-width:400px; width:100%;">
              <div style="position:relative; width:100%; aspect-ratio:3/4; border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.08); background:#f1f5f9;">
                <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/electronics-led-tv-crating-jharkhand.jpg" 
                  alt="Custom wooden crating for LED TVs and electronics in Dhanbad" 
                  loading="lazy" 
                  style="width:100%; height:100%; object-fit:cover; display:block;"
                >
              </div>
              <figcaption style="margin-top:10px; font-size:0.85rem; color:#64748b; text-align:center; font-style:italic;">
                Customized wooden crating for high-end smart TVs and IT equipment
              </figcaption>
            </figure>
          </div>

          <div style="order:1;">
            <span style="background:#fff2eb; color:#ff6a28; padding:4px 12px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Valuable Asset Care
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              Expert Protection for Smart TVs, Lab Equipment &amp; Appliances
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:20px;">
              High-end modern appliances and laboratory equipment require technical handling rather than generic packing. We construct tailor-made wooden cases and apply anti-static foam wraps to guarantee complete transit safety:
            </p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
                <h4 style="font-size:1rem; color:#0f223d; font-weight:700; margin-bottom:6px;">Smart LED &amp; OLED TV Crating</h4>
                <p style="color:#64748b; font-size:0.88rem; line-height:1.55; margin:0;">Screens are shielded with thermo-foam sheeting, wrapped in bubble layers, and encased inside bespoke wooden ply frames.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
                <h4 style="font-size:1rem; color:#0f223d; font-weight:700; margin-bottom:6px;">Scientific &amp; IT Equipment</h4>
                <p style="color:#64748b; font-size:0.88rem; line-height:1.55; margin:0;">Anti-static bubble film, moisture-absorbing silica gel packs, and shock dampers safeguard sensitive computers and IIT ISM research devices.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
                <h4 style="font-size:1rem; color:#0f223d; font-weight:700; margin-bottom:6px;">Refrigerators &amp; Washers</h4>
                <p style="color:#64748b; font-size:0.88rem; line-height:1.55; margin:0;">Drum transit bolts are secured, condenser coils shielded with thick corrugated pads, and bases elevated to prevent bottom vibration damage.</p>
              </div>
              <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
                <h4 style="font-size:1rem; color:#0f223d; font-weight:700; margin-bottom:6px;">Heavy Solid Teak Furniture</h4>
                <p style="color:#64748b; font-size:0.88rem; line-height:1.55; margin:0;">Polished wooden dining sets and wardrobes receive foam edge angles, protective fabric blankets, and heavy stretch film for scratchless moving.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 8: Step-by-Step Moving Process -->
      <section style="margin-bottom:60px;">
        <h2 style="font-size:2rem; font-weight:800; color:#0f223d; margin-bottom:16px; text-align:center;">
          How Our Dhanbad Moving Service Works
        </h2>
        <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:30px; text-align:center; max-width:750px; margin-left:auto; margin-right:auto;">
          We simplify moving into a hassle-free, four-stage workflow managed by experienced supervisors from start to finish.
        </p>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px;">
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px; box-shadow:0 3px 12px rgba(15, 34, 61, 0.03);">
            <div style="width:36px; height:36px; background:#ff6a28; color:#ffffff; font-weight:800; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:14px;">1</div>
            <h4 style="font-size:1.1rem; font-weight:700; color:#0f223d; margin-bottom:8px;">Free Pre-Move Survey</h4>
            <p style="font-size:0.9rem; line-height:1.6; color:#64748b; margin:0;">Contact our Bank More office. We perform a free doorstep assessment or virtual video survey to inspect goods volume and deliver an all-inclusive quote.</p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px; box-shadow:0 3px 12px rgba(15, 34, 61, 0.03);">
            <div style="width:36px; height:36px; background:#ff6a28; color:#ffffff; font-weight:800; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:14px;">2</div>
            <h4 style="font-size:1.1rem; font-weight:700; color:#0f223d; margin-bottom:8px;">Professional 5-Layer Packing</h4>
            <p style="font-size:0.9rem; line-height:1.6; color:#64748b; margin:0;">On move day, our trained crew arrives on time with high-grade packing materials, color-coded stickers, and specialized tools for dismantling.</p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px; box-shadow:0 3px 12px rgba(15, 34, 61, 0.03);">
            <div style="width:36px; height:36px; background:#ff6a28; color:#ffffff; font-weight:800; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:14px;">3</div>
            <h4 style="font-size:1.1rem; font-weight:700; color:#0f223d; margin-bottom:8px;">Sealed GPS Container Transit</h4>
            <p style="font-size:0.9rem; line-height:1.6; color:#64748b; margin:0;">Your items are loaded systematically into our all-weather closed container truck, locked with security seals, and tracked live via satellite GPS.</p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px; box-shadow:0 3px 12px rgba(15, 34, 61, 0.03);">
            <div style="width:36px; height:36px; background:#ff6a28; color:#ffffff; font-weight:800; border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:14px;">4</div>
            <h4 style="font-size:1.1rem; font-weight:700; color:#0f223d; margin-bottom:8px;">Doorstep Unpacking &amp; Setup</h4>
            <p style="font-size:0.9rem; line-height:1.6; color:#64748b; margin:0;">At your new address, we unpack every box, reassemble beds and heavy tables, position furniture in designated rooms, and remove all discarded packing trash.</p>
          </div>
        </div>
      </section>

      <!-- Section 9: Dhanbad Map & Branch Details -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          <div>
            <span style="background:#fff2eb; color:#ff6a28; padding:4px 12px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Visit Our Regional Office
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              Shree Ashirwad Packers Dhanbad Branch
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:16px;">
              Our permanent branch office in Bank More ensures prompt physical surveys, rapid team dispatch, and direct face-to-face customer support.
            </p>

            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:22px; margin-bottom:20px;">
              <h4 style="color:#0f223d; font-size:1.1rem; font-weight:700; margin-bottom:12px;">Dhanbad Regional Hub</h4>
              <p style="color:#475569; font-size:0.92rem; line-height:1.6; margin-bottom:8px;">
                <strong>Address:</strong> Bank More, Near Shramik Chowk, Dhanbad, Jharkhand - 826001<br>
                <strong>Direct Booking Helpline:</strong> <a href="tel:8409531615" style="color: #ff6a28; font-weight: 700; text-decoration: none;">+91 8409531615</a><br>
                <strong>Email Support:</strong> support@shreeashirwadpackers.com<br>
                <strong>Operating Hours:</strong> Open 24/7 (365 Days)
              </p>
              <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:14px;">
                <span style="background:rgba(255,106,40,0.1); color:#ff6a28; font-size:0.8rem; font-weight:600; padding:4px 10px; border-radius:4px;">Bank More</span>
                <span style="background:rgba(255,106,40,0.1); color:#ff6a28; font-size:0.8rem; font-weight:600; padding:4px 10px; border-radius:4px;">Saraidhela</span>
                <span style="background:rgba(255,106,40,0.1); color:#ff6a28; font-size:0.8rem; font-weight:600; padding:4px 10px; border-radius:4px;">Hirapur</span>
                <span style="background:rgba(255,106,40,0.1); color:#ff6a28; font-size:0.8rem; font-weight:600; padding:4px 10px; border-radius:4px;">IIT (ISM)</span>
                <span style="background:rgba(255,106,40,0.1); color:#ff6a28; font-size:0.8rem; font-weight:600; padding:4px 10px; border-radius:4px;">BCCL Hub</span>
              </div>
            </div>

            <a href="tel:8409531615" class="btn-primary-custom" style="display:inline-flex; align-items:center; gap:10px; background:#ff6a28; color:#ffffff; padding:14px 28px; border-radius:8px; font-weight:700; text-decoration:none; box-shadow: 0 4px 15px rgba(255,106,40,0.35);">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.72 11.72 0 003.68.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.68 1 1 0 01-.24 1.02l-2.23 2.09z"/></svg>
              Speak with Dhanbad Branch Manager
            </a>
          </div>

          <div style="border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.08); height:380px;">
            <iframe 
              src="https://maps.google.com/maps?q=Dhanbad%2C+Jharkhand&t=&z=13&ie=UTF8&iwloc=&output=embed" 
              title="Google Map of Dhanbad Jharkhand" 
              loading="lazy" 
              style="width:100%; height:100%; border:0;"
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </section>

      <!-- Section 10: Frequently Asked Questions -->
      <section style="margin-bottom:60px;">
        <h2 style="font-size:2rem; font-weight:800; color:#0f223d; margin-bottom:16px; text-align:center;">
          Frequently Asked Questions — Dhanbad Relocations
        </h2>
        <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:30px; text-align:center; max-width:750px; margin-left:auto; margin-right:auto;">
          Find prompt answers to essential questions regarding residential shifting, vehicle transport, and corporate transfers in Dhanbad.
        </p>

        <div style="display:flex; flex-direction:column; gap:16px; max-width:900px; margin:0 auto;">
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              Why is Shree Ashirwad the preferred packers and movers in Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Shree Ashirwad Packers maintains an active on-ground branch in Bank More, near Shramik Chowk, Dhanbad. We bring 16+ years of specialized experience in BCCL executive relocations, IIT (ISM) faculty transfers, IBA-approved billing, dedicated GPS container trucks, and multi-layer protective packaging.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              Do you provide IBA-approved bills for BCCL, CIMFR, and Railway employee transfer claims in Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Yes. We provide 100% verified IBA-compliant documentation including GST tax invoices, consignment bilty, computerized itemized packing lists, and insurance certificates accepted by BCCL, CIMFR, Indian Railways, nationalized banks, and central government organizations.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              What are the local house shifting charges in Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Local shifting charges in Dhanbad start from ₹3,000 to ₹4,800 for a 1 BHK, ₹5,200 to ₹9,000 for a 2 BHK, and ₹8,500 to ₹14,500 for a 3 BHK, depending on packaging material choices, floor level, and elevator availability.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              Can you shift household goods and lab equipment from IIT (ISM) Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Yes, we regularly handle faculty residential shifting, research equipment transport, and student room relocations at IIT (ISM) Dhanbad, employing anti-static packing, customized wooden crates, and express door-to-door delivery across India.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              How do you protect household furniture from coal dust and road grime in Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Given Dhanbad's active mining and industrial environment, we wrap all sofas, mattresses, and wooden furniture in airtight high-tensile stretch film before applying corrugated sheets and bubble wrap. All shipments travel in hermetically sealed all-weather container trucks.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              What is the cost of car and bike transport from Dhanbad to Delhi, Kolkata, or Bangalore?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Bike transportation starts from ₹2,500 to ₹4,500 for nearby states and ₹4,000 to ₹7,500 for South India. Car carriers start from ₹9,500 to ₹16,000 for Kolkata/Patna and ₹18,000 to ₹32,000 for Delhi/Bangalore, including transit insurance.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              Do you serve surrounding mining towns like Jharia, Katras, Sindri, and Govindpur?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              Yes, our moving network provides complete doorstep packing and delivery services throughout Dhanbad district, including Jharia, Katras, Sindri, Govindpur, Nirsa, Chirkunda, Putki, and Maithon.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:22px;">
            <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:8px;">
              How quickly can you organize a move in Dhanbad?
            </h3>
            <p style="font-size:0.95rem; line-height:1.7; color:#475569; margin:0;">
              For local moves within Dhanbad, we can mobilize our packing team within 3 to 4 hours of your booking confirmation. For interstate relocations, we recommend scheduling 2 to 3 days in advance.
            </p>
          </div>
        </div>
      </section>

      <!-- Inter-District Express Highway Corridor Highlight -->
      <section style="background:#fff7ed; border:2px solid #fdba74; border-radius:14px; padding:32px 28px; margin-bottom:45px;">
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:20px;">
          <div style="max-width:720px;">
            <span style="background:#ffedd5; color:#c2410c; padding:4px 12px; border-radius:9999px; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; display:inline-block; margin-bottom:8px;">
              Direct Express Highway Service
            </span>
            <h3 style="font-size:1.45rem; font-weight:800; color:#0f223d; margin:0 0 8px;">
              Looking for Dhanbad to Ranchi Packers and Movers?
            </h3>
            <p style="font-size:0.98rem; line-height:1.65; color:#475569; margin:0;">
              Transferring from Bank More, Saraidhela, or BCCL Koyla Nagar to Ranchi? Experience our same-day express relocation corridor (3.5 to 5 hours transit) via NH-320 with soot-proof container trucks, 5-layer packing, and 100% genuine IBA-approved documentation.
            </p>
          </div>
          <div style="display:flex; flex-direction:column; gap:8px;">
            <a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-ranchi-packers-and-movers" style="background:#ff6a28; color:#ffffff; padding:12px 20px; border-radius:8px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:8px; white-space:nowrap; box-shadow:0 4px 14px rgba(255,106,40,0.3);">
              Dhanbad &rarr; Ranchi Movers
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="<?php echo SITE_BASE_URL; ?>/ranchi-to-dhanbad-packers-and-movers" style="background:#0f223d; color:#ffffff; padding:12px 20px; border-radius:8px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:8px; white-space:nowrap;">
              Ranchi &rarr; Dhanbad Movers
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <!-- Specialized Dhanbad Services & Interstate Corridors -->
        <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #fed7aa; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
          <span style="font-size: 13px; font-weight: 700; color: #7c2d12;">More Dhanbad Routes &amp; Services:</span>
          <a href="<?php echo SITE_BASE_URL; ?>/household-shifting-services-in-dhanbad" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">Household Shifting</a>
          <a href="<?php echo SITE_BASE_URL; ?>/car-transport-in-dhanbad" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">Car Carrier</a>
          <a href="<?php echo SITE_BASE_URL; ?>/bike-transport-in-dhanbad" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">Bike Parcel</a>
          <a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-kolkata-packers-and-movers" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">To Kolkata</a>
          <a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-delhi-packers-and-movers" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">To Delhi NCR</a>
          <a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-patna-packers-and-movers" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">To Patna</a>
          <a href="<?php echo SITE_BASE_URL; ?>/dhanbad-to-bokaro-packers-and-movers" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">To Bokaro</a>
          <a href="<?php echo SITE_BASE_URL; ?>/complete-guide-to-house-shifting-in-dhanbad" style="color: #c2410c; background: #ffedd5; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">House Shifting Guide</a>
        </div>
      </section>

      <!-- Section 11: Call to Action Banner -->
      <section style="background:linear-gradient(135deg, #0f223d 0%, #1e3a5f 100%); border-radius:14px; padding:45px 30px; text-align:center; color:#ffffff; margin-bottom:40px; box-shadow:0 8px 30px rgba(15,34,61,0.2);">
        <h2 style="font-size:clamp(1.8rem, 3.5vw, 2.4rem); font-weight:800; margin-bottom:14px;">
          Ready for a Smooth Move in Dhanbad?
        </h2>
        <p style="font-size:1.05rem; color:#cbd5e1; max-width:700px; margin:0 auto 28px; line-height:1.6;">
          Contact Shree Ashirwad Packers and Movers today for a free, zero-obligation moving survey. Get genuine IBA-approved bills, verified 5-layer packing, and dependable door-to-door delivery.
        </p>
        <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
          <a href="tel:<?php echo SECONDARY_PHONE_RAW; ?>" class="btn-hero-call" style="background:#ff6a28; color:#ffffff; padding:14px 30px; border-radius:8px; font-weight:700; text-decoration:none; font-size:1rem; box-shadow:0 4px 15px rgba(255,106,40,0.4);">
            Call: 8409531615
          </a>
          <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener noreferrer" class="btn-hero-whatsapp" style="background:#25d366; color:#ffffff; padding:14px 28px; border-radius:8px; font-weight:700; text-decoration:none; font-size:1rem; box-shadow:0 4px 15px rgba(37,211,102,0.3);">
            WhatsApp Free Quote
          </a>
          <a href="<?php echo SITE_BASE_URL; ?>/contact" style="background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.3); color:#ffffff; padding:14px 26px; border-radius:8px; font-weight:600; text-decoration:none; font-size:1rem;">
            Contact Us &rarr;
          </a>
        </div>
      </section>

    </div>

  </main>

  <!-- Footer Navigation -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?php echo SITE_BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
