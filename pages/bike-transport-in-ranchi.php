<?php
/**
 * Bike Transport in Ranchi - Shree Ashirwad Packers and Movers
 * Pure Core PHP Implementation
 * 
 * Target URL: https://www.shreeashirwadpackers.com/bike-transport-in-ranchi
 * Title: Bike Transport in Ranchi (Exact keyword only as specified)
 * Head Office: Anandpuri Chowk, Vidyanagar Road, Harmu, Ranchi, Jharkhand - 834002
 * Coordinates: 23.3639813° N, 85.3090259° E
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';

$page_title = "Bike Transport in Ranchi - 8409531615 | Shree Ashirwad Packers";
$page_description = "Specialized bike transport in Ranchi by Shree Ashirwad Packers. 5-layer protective packing, custom wooden crating, enclosed container trucks, door-to-door pickup, and IBA approved bills across India.";
$canonical_url = PRODUCTION_CANONICAL_DOMAIN . "/bike-transport-in-ranchi";
$meta_keywords = "bike transport in ranchi, two wheeler transport in ranchi, motorcycle transport in ranchi, scooty parcel in ranchi, bike shifting services in ranchi, bike parcel service ranchi, vehicle shifting services in ranchi, packers and movers in ranchi";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
  <title><?php echo $page_title; ?></title>
  <meta name="description" content="<?php echo $page_description; ?>">
  <meta name="keywords" content="<?php echo $meta_keywords; ?>">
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
  <meta property="og:image" content="<?php echo SITE_BASE_URL; ?>/images/bike-packing-shree-ashirwad-packers-jharkhand.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="800">
  <meta property="og:image:alt" content="Bike Transport in Ranchi Shree Ashirwad Packers">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo $page_title; ?>">
  <meta name="twitter:description" content="<?php echo $page_description; ?>">
  <meta name="twitter:image" content="<?php echo SITE_BASE_URL; ?>/images/bike-packing-shree-ashirwad-packers-jharkhand.jpg">

  <!-- Verification & Geo Tags -->
  <meta name="google-site-verification" content="<?php echo htmlspecialchars(GOOGLE_SITE_VERIFICATION, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="theme-color" content="#1a2b4c">
  <meta name="geo.region" content="IN-JH">
  <meta name="geo.placename" content="Ranchi">
  <meta name="geo.position" content="23.3639813;85.3090259">
  <meta name="ICBM" content="23.3639813, 85.3090259">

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

  <!-- Structured Data: MovingCompany / AutoTransport Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "MovingCompany",
    "@id": "<?php echo $canonical_url; ?>/#movingcompany",
    "name": "Shree Ashirwad Packers and Movers - Bike Transport Ranchi",
    "alternateName": "Shree Ashirwad Bike Transport Services Ranchi",
    "url": "<?php echo $canonical_url; ?>",
    "logo": "<?php echo SITE_BASE_URL; ?>/assets/images/logo.png",
    "image": "<?php echo SITE_BASE_URL; ?>/images/bike-packing-shree-ashirwad-packers-jharkhand.jpg",
    "description": "<?php echo $page_description; ?>",
    "telephone": "<?php echo PRIMARY_PHONE_RAW; ?>",
    "email": "enquiry@shreeashirwadpackers.com",
    "priceRange": "₹₹",
    "keywords": "bike transport in ranchi, two wheeler transport in ranchi, motorcycle transport in ranchi, bike parcel service ranchi, vehicle shifting services in ranchi",
    "currenciesAccepted": "INR",
    "paymentAccepted": "Cash, UPI, Net Banking, Cheque",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Anandpuri Chowk, Vidyanagar Road, Harmu",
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
    "hasMap": "https://maps.google.com/?q=23.3639813,85.3090259",
    "openingHoursSpecification": [
      {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "00:00",
        "closes": "23:59"
      }
    ],
    "areaServed": [
      { "@type": "City", "name": "Ranchi" },
      { "@type": "AdministrativeArea", "name": "Ranchi District" },
      { "@type": "State", "name": "Jharkhand" }
    ]
  }
  </script>

  <!-- Structured Data: Service Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Service",
    "@id": "<?php echo $canonical_url; ?>/#service",
    "serviceType": "Two Wheeler and Motorcycle Transportation",
    "name": "Bike Transport in Ranchi",
    "provider": {
      "@type": "MovingCompany",
      "@id": "<?php echo PRODUCTION_CANONICAL_DOMAIN; ?>/#movingcompany",
      "name": "<?php echo BUSINESS_NAME; ?>",
      "telephone": "<?php echo PRIMARY_PHONE_RAW; ?>",
      "url": "<?php echo PRODUCTION_CANONICAL_DOMAIN; ?>/",
      "image": "<?php echo PRODUCTION_CANONICAL_DOMAIN; ?>/assets/images/logo.png",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Anandpuri Chowk, Vidyanagar Road, Harmu",
        "addressLocality": "Ranchi",
        "addressRegion": "Jharkhand",
        "postalCode": "834002",
        "addressCountry": "IN"
      }
    },
    "areaServed": {
      "@type": "City",
      "name": "Ranchi"
    },
    "description": "Certified bike transport in Ranchi providing multi-layer bubble wrapping, customized wooden crating, specialized enclosed vehicle container shipping, and doorstep delivery across India.",
    "hasOfferCatalog": {
      "@type": "OfferCatalog",
      "name": "Two Wheeler Transport Services",
      "itemListElement": [
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Commuter Bike & Scooter Transport in Ranchi" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Cruiser & Royal Enfield Transport in Ranchi" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Sports Bike & Superbike Crated Parcel from Ranchi" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Electric Scooter & EV Shifting in Ranchi" } }
      ]
    }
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
        "name": "Vehicle Shifting",
        "item": "<?php echo SITE_BASE_URL; ?>/vehicle-shifting/"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "name": "Bike Transport in Ranchi",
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
        "name": "What is the cost of bike transport in Ranchi?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The cost of bike transport in Ranchi generally ranges between ₹2,500 and ₹4,500 for regional relocations under 500 km, ₹4,500 to ₹7,500 for mid-distance interstate transit (such as Ranchi to Kolkata, Patna, or Lucknow), and ₹6,500 to ₹12,000 for long-distance transport to cities like Bangalore, Mumbai, Pune, or Hyderabad. Pricing depends on motorcycle engine capacity (cc), weight, packaging tier (bubble wrap vs. wooden crating), and transit insurance value."
        }
      },
      {
        "@type": "Question",
        "name": "Can I transport my scooter or scooty with household goods in Ranchi?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, Shree Ashirwad Packers regularly coordinates combined relocations where your scooty or motorcycle is transported in the same dedicated closed container truck alongside your household belongings. The two-wheeler is immobilized using heavy-duty wheel chocks and 4-point ratchet tie-down straps to ensure zero movement and zero scratches during transit."
        }
      },
      {
        "@type": "Question",
        "name": "How much petrol should be in the fuel tank during bike transport?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "For safety and compliance with central motor transport and fire hazard guidelines, fuel tanks must be almost completely drained before transit. We require that you leave less than 0.5 to 1 liter of petrol in the tank—just enough to ride the motorcycle to the nearest petrol station upon delivery at your destination."
        }
      },
      {
        "@type": "Question",
        "name": "What documents are required for two-wheeler transport from Ranchi?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "To transport your bike from Ranchi to any destination in India, you need to provide clear photocopies of: 1) Vehicle Registration Certificate (RC Book or Smart Card), 2) Valid Two-Wheeler Insurance Policy, 3) Current Pollution Under Control (PUC) Certificate, and 4) Owner's Government-issued Photo ID (Aadhar Card, PAN Card, or Driving License)."
        }
      },
      {
        "@type": "Question",
        "name": "Is wooden crating necessary for bike shifting?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "While our standard 4-layer packing (foam sheets, high-density bubble wrap, corrugated sheets, and industrial stretch film) provides robust protection for standard commuter bikes, custom wooden crating is strongly advised for premium cruisers (Royal Enfield 350/650, Jawa), sports motorcycles (KTM, Yamaha R15, Ninja), and luxury superbikes. Wooden crates create a rigid outer cage preventing any external impact from touching delicate fairings or mirrors."
        }
      },
      {
        "@type": "Question",
        "name": "How many days does it take to transport a bike from Ranchi to Bangalore or Delhi?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Transit from Ranchi to Delhi NCR typically takes 3 to 5 business days, while transit from Ranchi to Bangalore, Pune, or Hyderabad takes approximately 5 to 7 business days. We provide active tracking updates throughout the highway journey."
        }
      },
      {
        "@type": "Question",
        "name": "Do you provide doorstep bike pickup across all areas of Ranchi?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, our team offers full doorstep bike pickup and door-to-door delivery across all residential localities and suburban sectors of Ranchi, including Harmu, Morabadi, Kanke Road, Lalpur, Doranda, Hinoo, Ratu Road, Bariatu, Dhurwa, Tupudana, Namkum, Ashok Nagar, and Booty More."
        }
      },
      {
        "@type": "Question",
        "name": "Do you provide IBA approved bills for two-wheeler transportation reimbursement?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, Shree Ashirwad Packers provides 100% authentic IBA-approved bills, GST invoices, consignment notes (bilty/LR), and vehicle condition inspection reports accepted by all public sector undertakings (PSUs), central and state government departments, banks, armed forces, and multinational corporations for moving allowance claims."
        }
      },
      {
        "@type": "Question",
        "name": "Are electric scooters like Ola and Ather transported safely by your team?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, we specialize in EV scooter relocation. Electric two-wheelers require gentle handling to protect lithium-ion battery packs and digital touchscreens. Our crew secures the power isolation switch, wraps digital consoles with anti-static foam, and fastens the chassis using soft non-abrasive harness straps."
        }
      },
      {
        "@type": "Question",
        "name": "Can I keep my helmet or personal items in the bike carrier?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "You may lock your helmet and riding jacket inside the motorcycle side boxes or top rack storage box. However, we advise against keeping expensive electronics, tools, or flammable substances inside the vehicle compartments during interstate transit."
        }
      }
    ]
  }
  </script>
</head>
<body>

  <!-- 1. Global Header Navigation -->
  <?php include __DIR__ . '/../includes/header.php'; ?>

  <!-- Breadcrumbs -->
  <div class="breadcrumb-container" style="background: #f8fafc; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb" style="display: flex; flex-wrap: wrap; list-style: none; margin: 0; padding: 0; font-size: 0.9rem;">
          <li class="breadcrumb-item" style="margin-right: 8px;"><a href="<?php echo SITE_BASE_URL; ?>/" style="color: #0284c7; text-decoration: none;"><i class="fa fa-home"></i> Home</a> <span style="color: #94a3b8; margin-left: 6px;">/</span></li>
          <li class="breadcrumb-item" style="margin-right: 8px;"><a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-ranchi" style="color: #0284c7; text-decoration: none;">Packers and Movers in Ranchi</a> <span style="color: #94a3b8; margin-left: 6px;">/</span></li>
          <li class="breadcrumb-item active" aria-current="page" style="color: #64748b; font-weight: 600;">Bike Transport in Ranchi</li>
        </ol>
      </nav>
    </div>
  </div>

  <main id="mainContent">

    <!-- 2. Page Hero Section -->
    <section class="page-hero" style="position:relative; padding: 75px 0 55px; background: linear-gradient(135deg, #0b1727 0%, #102a45 60%, #1a3a5f 100%); color: #ffffff; overflow: hidden;">
      <div class="hero-glow hero-glow-1" style="position:absolute; top:-100px; left:-100px; width:450px; height:450px; background:radial-gradient(circle, rgba(255,106,40,0.18) 0%, rgba(255,106,40,0) 70%); border-radius:50%; pointer-events:none;"></div>
      <div class="hero-glow hero-glow-2" style="position:absolute; bottom:-100px; right:-100px; width:500px; height:500px; background:radial-gradient(circle, rgba(30,144,255,0.18) 0%, rgba(30,144,255,0) 70%); border-radius:50%; pointer-events:none;"></div>
      
      <div class="container page-hero-wrapper" style="position:relative; z-index:2; max-width:1140px; margin:0 auto; padding:0 20px;">
        <nav class="breadcrumb-trail" aria-label="Breadcrumb" style="margin-bottom:20px; font-size:0.9rem; color:#94a3b8;">
          <a href="<?php echo SITE_BASE_URL; ?>/" style="color:#cbd5e1; text-decoration:none;">Home</a>
          <span class="breadcrumb-sep" style="margin:0 8px; color:#64748b;">&gt;</span>
          <a href="<?php echo SITE_BASE_URL; ?>/packers-and-movers-in-ranchi" style="color:#cbd5e1; text-decoration:none;">Packers and Movers in Ranchi</a>
          <span class="breadcrumb-sep" style="margin:0 8px; color:#64748b;">&gt;</span>
          <span aria-current="page" style="color:#ff6a28; font-weight:600;">Bike Transport in Ranchi</span>
        </nav>
        
        <h1 class="page-hero-title" style="font-size: clamp(2.1rem, 4.2vw, 3.2rem); font-weight:800; line-height:1.2; margin-bottom:18px;">
          Bike Transport in Ranchi
        </h1>
        
        <p class="page-hero-subtitle" style="font-size:1.15rem; line-height:1.75; color:#cbd5e1; max-width:880px; margin-bottom:28px;">
          Certified, scratch-free two-wheeler and motorcycle relocation by Shree Ashirwad Packers and Movers. Equipped with 5-layer protective packing, custom wooden crating, specialized enclosed vehicle carriers, GPS tracking, and pan-India doorstep delivery backed by genuine IBA approved billing.
        </p>

        <div class="hero-cta-buttons" style="display:flex; flex-wrap:wrap; gap:16px; align-items:center;">
          <a href="tel:<?php echo SECONDARY_PHONE_RAW; ?>" class="btn-primary-custom" style="display:inline-flex; align-items:center; gap:10px; background:#ff6a28; color:#ffffff; padding:14px 28px; border-radius:8px; font-weight:700; text-decoration:none; box-shadow: 0 4px 15px rgba(255,106,40,0.35); transition: all 0.3s ease;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.72 11.72 0 003.68.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.68 1 1 0 01-.24 1.02l-2.23 2.09z"/></svg>
            Call Bike Specialist: 8409531615
          </a>
          <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="nofollow noopener noreferrer" class="btn-outline-custom" style="display:inline-flex; align-items:center; gap:10px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.25); color:#ffffff; padding:14px 26px; border-radius:8px; font-weight:600; text-decoration:none; backdrop-filter:blur(6px); transition: all 0.3s ease;">
            WhatsApp Free Bike Quote &rarr;
          </a>
        </div>
      </div>
    </section>

    <!-- 3. Key Credentials & Trust Stats Bar -->
    <section class="credentials-bar-section" style="background:#ffffff; padding:32px 0; border-bottom:1px solid #e2e8f0;">
      <div class="container" style="max-width:1140px; margin:0 auto; padding:0 20px;">
        <div class="credentials-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; align-items:center;">
          
          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#fff2eb; color:#ff6a28; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">12,500+</div>
              <div style="font-size:0.88rem; color:#64748b;">Bikes Transported Safely</div>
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
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">5-Layer Armor</div>
              <div style="font-size:0.88rem; color:#64748b;">Zero Scratch Guarantee</div>
            </div>
          </div>

          <div class="credential-item" style="display:flex; align-items:center; gap:16px;">
            <div style="background:#fef3c7; color:#d97706; width:52px; height:52px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
            </div>
            <div>
              <div style="font-size:1.4rem; font-weight:800; color:#0f223d;">Enclosed Transit</div>
              <div style="font-size:0.88rem; color:#64748b;">Hydraulic Carrier Trucks</div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Main Content Body -->
    <div class="container" style="max-width:1140px; margin:55px auto; padding:0 20px;">
      
      <!-- Section 1: In-Depth Overview & Local Shifting Context -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:40px; align-items:center;">
          <div>
            <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:14px; letter-spacing:0.5px;">
              Premier Two-Wheeler Logistics
            </span>
            <h2 style="font-size:clamp(1.85rem, 3vw, 2.4rem); font-weight:800; color:#0f223d; margin-bottom:20px; line-height:1.25;">
              Reliable, Certified Bike Transport in Ranchi for All Two-Wheelers
            </h2>
            <p style="font-size:1.05rem; line-height:1.8; color:#334155; margin-bottom:18px;">
              Ranchi, the rapidly expanding capital of Jharkhand, is home to thousands of working professionals, defense personnel, PSU officials, university students, and business entrepreneurs who depend daily on their motorcycles and scooters. When career advancements, job transfers, educational programs, or permanent household moves necessitate relocating to another city or state, transporting a personal two-wheeler presents significant logistical challenges.
            </p>
            <p style="font-size:1.02rem; line-height:1.75; color:#475569; margin-bottom:18px;">
              Attempting to ride a motorcycle over hundreds or thousands of kilometers across unfamiliar highways like NH-33, NH-20, or the Grand Trunk Road poses severe physical exhaustion, mechanical breakdowns, unpredictable weather, and accident vulnerabilities. Similarly, traditional railway parcel booking frequently subjects valued two-wheelers to rough handling on open railway platforms, careless stacking, scratched fuel tanks, broken clutch levers, and convoluted paperwork.
            </p>
            <p style="font-size:1.02rem; line-height:1.75; color:#475569; margin-bottom:22px;">
              <strong>Shree Ashirwad Packers and Movers</strong> delivers a specialized, professional alternative with our dedicated <strong>bike transport in Ranchi</strong>. Operating from our central headquarters at Harmu Housing Colony, Vidyanagar Road, we provide end-to-end, doorstep two-wheeler relocation. From technical inspection and multi-layer protective packaging right at your home to transportation in closed, hydraulic-ramp container carriers and final delivery at your new address anywhere in India, we ensure your motorcycle arrives in immaculate showroom condition.
            </p>
            <div style="display:flex; gap:14px; flex-wrap:wrap;">
              <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" style="background:#0f223d; color:#ffffff; padding:12px 24px; border-radius:8px; font-weight:700; text-decoration:none; font-size:0.95rem; display:inline-flex; align-items:center; gap:8px;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.72 11.72 0 003.68.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.68 1 1 0 01-.24 1.02l-2.23 2.09z"/></svg>
                Direct Booking: 9835565233
              </a>
              <a href="#pricing-section" style="background:#f1f5f9; color:#1e293b; padding:12px 22px; border-radius:8px; font-weight:600; text-decoration:none; font-size:0.95rem;">
                View Rate Chart &darr;
              </a>
            </div>
          </div>
          <div>
            <div style="position:relative; border-radius:16px; overflow:hidden; box-shadow:0 12px 35px rgba(15,34,61,0.15); border:1px solid #e2e8f0;">
              <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/bike-packing-shree-ashirwad-packers-jharkhand.jpg" alt="Bike Transport in Ranchi Professional Two Wheeler Packing" style="width:100%; height:260px; max-height:300px; display:block; object-fit:cover;">
              <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top, rgba(15,34,61,0.92) 0%, rgba(15,34,61,0) 100%); padding:24px 20px 16px; color:#ffffff;">
                <div style="font-size:1.1rem; font-weight:700; margin-bottom:4px;">Multi-Layer Motorcycle Packaging in Progress</div>
                <div style="font-size:0.88rem; color:#cbd5e1;">High-density foam, heavy-duty bubble wrap, and wheel-chock stabilization in Ranchi</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 2: Diverse Categories of Two-Wheelers We Relocate -->
      <section style="margin-bottom:60px; background:#f8fafc; border-radius:16px; padding:45px 35px; border:1px solid #e2e8f0;">
        <div style="text-align:center; max-width:820px; margin:0 auto 36px;">
          <span style="background:#e0f2fe; color:#0369a1; padding:4px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Comprehensive Vehicle Expertise
          </span>
          <h2 style="font-size:clamp(1.75rem, 2.8vw, 2.2rem); font-weight:800; color:#0f223d; margin-bottom:14px;">
            Every Class of Two-Wheeler Handled with Customized Care
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            Different motorcycles have distinct engineering specifications, weights, ground clearances, and delicate cosmetic elements. Our bike transport in Ranchi utilizes custom packaging and loading protocols tailored to each vehicle category:
          </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:24px;">
          
          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#fff2eb; color:#ff6a28; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="5" cy="18" r="3"/><circle cx="19" cy="18" r="3"/><path d="M12 18V9l-3 4-4-1"/><path d="M19 18l-4-9h-5"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Commuter Motorcycles</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              High-frequency transit for daily commuting heroes including Hero Splendor, HF Deluxe, Honda Shine, TVS Raider, and Bajaj Platina. 4-layer impact cushioning guarantees scratch-free delivery to any destination.
            </p>
          </div>

          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#eff6ff; color:#2563eb; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Gearless Scooters & Scooties</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              Specialized packing for Honda Activa, TVS Jupiter, Suzuki Access, Yamaha Fascino, and Burgman. Fiber-body panels receive extra foam wrapping to prevent hairline cracks or clip breakages during highway motion.
            </p>
          </div>

          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#fef3c7; color:#d97706; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Cruisers & Royal Enfield</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              Heavyweight handling for Royal Enfield Classic 350, Bullet, Hunter, Meteor, Himalayan 450, Jawa, and Yezdi. Reinforced tie-down straps anchor high-mass engines firmly to prevent suspension stress.
            </p>
          </div>

          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#f0fdf4; color:#16a34a; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Sports Bikes & Superbikes</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              White-glove crated shipping for KTM Duke/RC, Yamaha R15, Kawasaki Ninja, BMW G310R, and Triumph Speed 400. Custom wooden skeletal crates provide an impenetrable protective shell.
            </p>
          </div>

          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#faf5ff; color:#9333ea; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Electric Scooters (EVs)</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              Certified electric vehicle handling for Ola S1, Ather 450X, TVS iQube, and Chetak EV. Anti-static packaging protects sensitive battery management systems and digital TFT instrument clusters.
            </p>
          </div>

          <div style="background:#ffffff; border-radius:12px; padding:26px 22px; border:1px solid #e2e8f0; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="background:#ecfdf5; color:#059669; width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:700; color:#0f223d; margin-bottom:10px;">Vintage & Collector Rides</h3>
            <p style="font-size:0.92rem; line-height:1.65; color:#64748b; margin:0;">
              Dedicated preservation transport for classic Bajaj Chetak scooters, vintage Yezdi Roadkings, and restored RD350s. Tailored support buffers safeguard irreplaceable original paint and chrome trim.
            </p>
          </div>

        </div>
      </section>

      <!-- Section 3: Proprietary 5-Layer Motorcycle Armor Packing Process -->
      <section style="margin-bottom:60px;">
        <div style="text-align:center; max-width:850px; margin:0 auto 38px;">
          <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Engineered Safety Standards
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Our Proprietary 5-Layer Bike Packaging Protocol
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            The secret to our flawless zero-damage track record across more than 12,500 two-wheeler relocations lies in our rigorous, multi-tiered protective wrapping procedure. Every single bike shifting assignment in Ranchi adheres strictly to these five sequential layers:
          </p>
        </div>

        <div style="display:flex; flex-direction:column; gap:20px;">
          
          <div style="display:grid; grid-template-columns:80px 1fr; gap:22px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); align-items:center;">
            <div style="background:#0f223d; color:#ffffff; width:68px; height:68px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800;">
              01
            </div>
            <div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:6px;">Layer 1: High-Density EPE Foam Edge Buffering</h3>
              <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
                All protruding, sensitive metallic and plastic components—including rearview mirrors, clutch and front brake levers, turn signal indicators, gear shift pedals, exhaust pipes, and footrests—are wrapped in 8mm thick expanded polyethylene (EPE) foam. This absorbs sudden mechanical shocks and prevents bending or breaking under transit pressure.
              </p>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:80px 1fr; gap:22px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); align-items:center;">
            <div style="background:#ff6a28; color:#ffffff; width:68px; height:68px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800;">
              02
            </div>
            <div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:6px;">Layer 2: Heavy-Duty Multi-Chamber Air Bubble Shield</h3>
              <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
                Next, the metallic petrol tank, side fairing panels, headlight casing, and instrument speedometer console are enveloped in premium 100-micron air bubble film. The air cushions provide continuous surface protection against friction, scratches, abrasions, and road vibration during highway transport.
              </p>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:80px 1fr; gap:22px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); align-items:center;">
            <div style="background:#0f223d; color:#ffffff; width:68px; height:68px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800;">
              03
            </div>
            <div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:6px;">Layer 3: Double-Walled Heavy Corrugated Fiberboard Shell</h3>
              <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
                Our technicians cut and shape heavy-duty, double-walled corrugated fiber sheets around the entire perimeter of the bike. This rigid cardboard armor acts as an exterior deflector plate that disperses any incidental physical contact and reinforces vulnerable areas such as the front fork, mudguards, and rear taillight assembly.
              </p>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:80px 1fr; gap:22px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); align-items:center;">
            <div style="background:#ff6a28; color:#ffffff; width:68px; height:68px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800;">
              04
            </div>
            <div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:6px;">Layer 4: Industrial Moisture & Dust Shrink-Wrap Sealing</h3>
              <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
                The entire packaging assembly is tightly bound with high-tensile industrial stretch film. This transparent hermetic seal bonds all protective layers into a single cohesive unit, completely repelling highway dust, soot, rain moisture, humidity, and accidental chemical exposure during interstate transit.
              </p>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:80px 1fr; gap:22px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); align-items:center;">
            <div style="background:#0f223d; color:#ffffff; width:68px; height:68px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800;">
              05
            </div>
            <div>
              <h3 style="font-size:1.25rem; font-weight:700; color:#0f223d; margin-bottom:6px;">Layer 5: Customized Wooden Skeleton Crating (Cruisers & Superbikes)</h3>
              <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
                For premium motorcycles, cruisers (like Royal Enfield 650 Twins, Harley-Davidson, or Triumph), and performance superbikes, our team constructs a tailor-made heavy pine-wood skeletal crate. Fitted with internal base tire channels and crossbeam braces, the crate isolates the motorcycle in its own impenetrable protective frame.
              </p>
            </div>
          </div>

        </div>
      </section>

      <!-- Section 4: Loading Mechanism, Ratchet Strapping & Enclosed Carriers -->
      <section style="margin-bottom:60px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:36px; align-items:center;">
          <div>
            <div style="position:relative; border-radius:16px; overflow:hidden; box-shadow:0 12px 35px rgba(15,34,61,0.15); border:1px solid #e2e8f0;">
              <img loading="lazy" decoding="async" src="<?php echo SITE_BASE_URL; ?>/images/scooter-bike-safe-transit-packing-jharkhand.jpg" alt="Scooter and Bike Safe Transit in Enclosed Container Ranchi" style="width:100%; height:260px; max-height:300px; display:block; object-fit:cover;">
              <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top, rgba(15,34,61,0.92) 0%, rgba(15,34,61,0) 100%); padding:24px 20px 16px; color:#ffffff;">
                <div style="font-size:1.1rem; font-weight:700; margin-bottom:4px;">Secure Closed-Container Transit</div>
                <div style="font-size:0.88rem; color:#cbd5e1;">All-weather covered carrier fleets protecting bikes against heat, dust, and highway hazards</div>
              </div>
            </div>
          </div>
          <div>
            <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:14px;">
              Zero-Odometer Transit Security
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:18px; line-height:1.25;">
              Hydraulic Ramp Loading & 4-Point Ratchet Immobilization
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#334155; margin-bottom:16px;">
              Proper packing is only the first stage of secure motorcycle transport. The method used to load and fasten your bike inside the vehicle carrier determines whether it sustains internal shock or frame twisting over hundreds of highway miles.
            </p>
            <p style="font-size:1.02rem; line-height:1.75; color:#475569; margin-bottom:16px;">
              Unlike informal transport contractors who lift motorcycles manually—risking dropped bikes, cracked engine crankcases, or bent stands—Shree Ashirwad Packers utilizes dedicated aluminum loading ramps and hydraulic tail-lift equipment. Your motorcycle is smoothly wheeled into the container at a low incline, completely eliminating ground impact.
            </p>
            <p style="font-size:1.02rem; line-height:1.75; color:#475569; margin-bottom:20px;">
              Once inside our closed container carrier, the motorcycle's front wheel is positioned into a heavy steel wheel chock. Our technicians then apply four heavy-duty industrial polyester ratchet straps rated for 1,500 kg tensile strength: two anchoring the front suspension fork crown and two stabilizing the rear swingarm or chassis frame. This 4-point triangular harness compresses the suspension slightly, ensuring zero bounce, zero sway, and zero contact with adjacent cargo regardless of potholes, sharp braking, or highway turns.
            </p>
            <div style="background:#eff6ff; border-left:4px solid #2563eb; padding:14px 18px; border-radius:0 8px 8px 0;">
              <div style="font-weight:700; color:#1e40af; font-size:0.95rem; margin-bottom:4px;">100% Enclosed Container Truck Guarantee:</div>
              <div style="font-size:0.9rem; color:#3b82f6; line-height:1.5;">We never transport customer two-wheelers in open-top open tarpaulin trucks. All vehicles travel inside weather-sealed, locked metal containers.</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 5: Major Inter-State Moving Routes & Timelines from Ranchi -->
      <section style="margin-bottom:60px; background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; padding:45px 35px; box-shadow:0 4px 20px rgba(0,0,0,0.04);">
        <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
          <span style="background:#f0fdf4; color:#16a34a; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Pan-India Highway Network
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Key Bike Transport Routes & Transit Timelines from Ranchi
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            Shree Ashirwad Packers and Movers operates high-frequency, scheduled vehicle transit schedules connecting Ranchi with every metropolitan, commercial, and industrial center in India. Below are standard highway transit timelines for two-wheeler relocations dispatched from our Ranchi terminal:
          </p>
        </div>

        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.96rem;">
            <thead>
              <tr style="background:#0f223d; color:#ffffff;">
                <th style="padding:16px 18px; border-top-left-radius:8px;">Destination Route</th>
                <th style="padding:16px 18px;">Approx. Distance</th>
                <th style="padding:16px 18px;">Transit Duration</th>
                <th style="padding:16px 18px;">Frequency</th>
                <th style="padding:16px 18px; border-top-right-radius:8px;">Tracking & Delivery</th>
              </tr>
            </thead>
            <tbody>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Bangalore (Bengaluru)</td>
                <td style="padding:14px 18px; color:#475569;">~1,850 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">5 to 7 Days</td>
                <td style="padding:14px 18px; color:#475569;">3 Dispatches / Week</td>
                <td style="padding:14px 18px; color:#475569;">GPS Highway Updates + Door Delivery</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Delhi NCR (Noida/Gurgaon)</td>
                <td style="padding:14px 18px; color:#475569;">~1,250 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">3 to 5 Days</td>
                <td style="padding:14px 18px; color:#475569;">Daily Scheduled Fleet</td>
                <td style="padding:14px 18px; color:#475569;">Direct NH-19 Transit + Doorstep Delivery</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Kolkata (West Bengal)</td>
                <td style="padding:14px 18px; color:#475569;">~410 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">24 to 48 Hours</td>
                <td style="padding:14px 18px; color:#475569;">Daily Express Transit</td>
                <td style="padding:14px 18px; color:#475569;">Overnight Highway Run + Local Delivery</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Patna (Bihar)</td>
                <td style="padding:14px 18px; color:#475569;">~320 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">24 to 36 Hours</td>
                <td style="padding:14px 18px; color:#475569;">Daily Express Transit</td>
                <td style="padding:14px 18px; color:#475569;">NH-20 Express Corridors</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Pune & Mumbai</td>
                <td style="padding:14px 18px; color:#475569;">~1,650 - 1,750 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">5 to 7 Days</td>
                <td style="padding:14px 18px; color:#475569;">3 Dispatches / Week</td>
                <td style="padding:14px 18px; color:#475569;">Enclosed Car/Bike Carriers</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Hyderabad (Telangana)</td>
                <td style="padding:14px 18px; color:#475569;">~1,350 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">4 to 6 Days</td>
                <td style="padding:14px 18px; color:#475569;">3 Dispatches / Week</td>
                <td style="padding:14px 18px; color:#475569;">Full Transit Milestone Alerts</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Ranchi to Chennai & Coimbatore</td>
                <td style="padding:14px 18px; color:#475569;">~1,650 - 1,850 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">6 to 8 Days</td>
                <td style="padding:14px 18px; color:#475569;">2 Dispatches / Week</td>
                <td style="padding:14px 18px; color:#475569;">Dedicated Southern Freight Corridor</td>
              </tr>
              <tr style="background:#f8fafc;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Intra-Jharkhand (Bokaro, Jamshedpur, Dhanbad)</td>
                <td style="padding:14px 18px; color:#475569;">120 - 170 km</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:600;">Same Day / 24 Hours</td>
                <td style="padding:14px 18px; color:#475569;">Daily Intra-District Feeder</td>
                <td style="padding:14px 18px; color:#475569;">Immediate Doorstep Handover</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Section 6: Comprehensive Step-by-Step Preparation Checklist for Bike Owners -->
      <section style="margin-bottom:60px;">
        <div style="background:#0f223d; border-radius:16px; padding:45px 35px; color:#ffffff;">
          <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
            <span style="background:rgba(255,106,40,0.2); color:#ff6a28; border:1px solid #ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
              Customer Guidelines
            </span>
            <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#ffffff; margin-bottom:16px;">
              Essential Pre-Shifting Checklist for Bike Owners in Ranchi
            </h2>
            <p style="font-size:1.02rem; line-height:1.75; color:#cbd5e1;">
              To ensure a seamless, fully compliant, and completely safe relocation experience, we encourage customers to follow these simple preparation steps prior to handing over their vehicle to our Ranchi pickup team:
            </p>
          </div>

          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:24px;">
            
            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">1</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Drain the Petrol Tank</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Keep less than 0.5 to 1 liter of fuel in the tank. Excessive petrol in a sealed container creates hazardous fumes and violates central transportation fire safety norms. Emptying the tank prevents leakage during transit.
              </p>
            </div>

            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">2</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Remove Loose Accessories</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Dismantle aftermarket mobile phone holders, detachable luggage racks, tank bags, auxiliary fog lights, and GoPro mounts. Store them securely in personal luggage or hand them to our packers for separate carton packing.
              </p>
            </div>

            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">3</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Thorough Bike Cleaning</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Wash your two-wheeler before the inspection. A clean bike enables our surveyor and you to clearly document existing minor scratches, paint chips, or dents on the Vehicle Condition Report without ambiguity.
              </p>
            </div>

            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">4</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Prepare Mandatory Documents</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Keep clear photocopies of your Registration Certificate (RC), comprehensive insurance policy, valid Pollution Under Control (PUC) certificate, and photo ID. These documents accompany the consignment note for RTO highway checks.
              </p>
            </div>

            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">5</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Inspect Tire Pressure & Battery</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Maintain standard tire pressure to prevent rim damage during loading and unloading. For vintage motorcycles or long-haul journeys over seven days, our crew may disconnect the battery terminals to prevent passive drain.
              </p>
            </div>

            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:24px;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span style="background:#ff6a28; color:#ffffff; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem;">6</span>
                <h3 style="font-size:1.15rem; font-weight:700; color:#ffffff; margin:0;">Sign Condition Report</h3>
              </div>
              <p style="font-size:0.92rem; line-height:1.65; color:#cbd5e1; margin:0;">
                Prior to packing, our field technician fills out a detailed two-wheeler inspection checklist noting fuel level, odometer reading, and exterior condition. You receive a verified signed copy alongside your official consignment note.
              </p>
            </div>

          </div>
        </div>
      </section>

      <!-- Section 7: Transparent Pricing Breakdown & Estimated Cost Table -->
      <section id="pricing-section" style="margin-bottom:60px;">
        <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
          <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            100% Transparent Estimates
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Bike Transport Charges in Ranchi - Estimated Price Chart
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            We believe in honest, upfront pricing with zero hidden surcharges. The exact cost of bike transport in Ranchi depends on vehicle weight and dimensions, destination distance, packaging tier (bubble wrapping vs. wooden crating), and transit insurance coverage value:
          </p>
        </div>

        <div style="overflow-x:auto; margin-bottom:28px;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.96rem; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden;">
            <thead>
              <tr style="background:#0f223d; color:#ffffff;">
                <th style="padding:16px 18px;">Two-Wheeler Segment</th>
                <th style="padding:16px 18px;">Local / Intra-State (&lt; 300 km)</th>
                <th style="padding:16px 18px;">Regional Interstate (300 - 800 km)</th>
                <th style="padding:16px 18px;">Long-Haul Metro (800 - 1,500 km)</th>
                <th style="padding:16px 18px;">Pan-India Distance (&gt; 1,500 km)</th>
              </tr>
            </thead>
            <tbody>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Standard Scooters & Mopeds<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Activa, Jupiter, Access, Pleasure (100cc - 125cc)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹2,200 - ₹3,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹3,500 - ₹5,200</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹5,000 - ₹7,200</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹6,800 - ₹9,500</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Commuter Motorcycles<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Splendor, Shine, Platina, Pulsar 125/150 (100cc - 160cc)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹2,500 - ₹3,800</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹3,800 - ₹5,800</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹5,500 - ₹7,800</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹7,200 - ₹10,200</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Sports & Performance Bikes<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Yamaha R15, KTM Duke 200/390, Pulsar NS200 (180cc - 390cc)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹3,000 - ₹4,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹4,500 - ₹6,800</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹6,500 - ₹9,200</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹8,500 - ₹12,000</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Heavy Cruisers & Royal Enfield<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Classic 350, Bullet, Hunter, Meteor, Himalayan, Jawa (350cc - 650cc)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹3,500 - ₹5,000</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹5,200 - ₹7,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹7,200 - ₹10,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹9,500 - ₹13,500</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Electric Scooters (EVs)<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Ola S1, Ather 450X, TVS iQube, Chetak EV (Anti-static packing)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹2,800 - ₹4,200</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹4,200 - ₹6,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹6,000 - ₹8,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹8,000 - ₹11,500</td>
              </tr>
              <tr style="background:#f8fafc;">
                <td style="padding:15px 18px; font-weight:700; color:#0f223d;">
                  Superbikes & Premium Imports<br>
                  <span style="font-size:0.82rem; color:#64748b; font-weight:400;">Kawasaki Ninja, Triumph, Ducati, BMW (Includes Custom Wooden Crate)</span>
                </td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹6,500 - ₹9,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹9,500 - ₹14,000</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹13,500 - ₹18,500</td>
                <td style="padding:15px 18px; color:#16a34a; font-weight:700;">₹16,500 - ₹24,000</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:18px;">
            <div style="font-weight:700; color:#0f223d; margin-bottom:6px; display:flex; align-items:center; gap:8px;">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="#16a34a"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
              Included in Every Quote:
            </div>
            <p style="font-size:0.88rem; color:#64748b; line-height:1.6; margin:0;">
              Doorstep pickup across Ranchi, 4-layer premium packing materials, hydraulic loading, container freight, unloading, and door delivery at destination.
            </p>
          </div>

          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:18px;">
            <div style="font-weight:700; color:#0f223d; margin-bottom:6px; display:flex; align-items:center; gap:8px;">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="#2563eb"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
              Optional Add-On Services:
            </div>
            <p style="font-size:0.88rem; color:#64748b; line-height:1.6; margin:0;">
              Full wooden skeleton crating (₹1,500 - ₹2,500), transit insurance coverage (approx. 1.5% to 3% of declared vehicle value), and expedited express delivery.
            </p>
          </div>
        </div>
      </section>

      <!-- Section 8: IBA Approved Billing & Transit Insurance for Corporate / PSU Clients -->
      <section style="margin-bottom:60px;">
        <div style="background:linear-gradient(135deg, #102a45 0%, #1a3a5f 100%); border-radius:16px; padding:45px 35px; color:#ffffff;">
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:36px; align-items:center;">
            <div>
              <span style="background:rgba(255,255,255,0.15); color:#ffffff; padding:4px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:14px;">
                Government & Corporate Certified
              </span>
              <h2 style="font-size:clamp(1.75rem, 2.8vw, 2.2rem); font-weight:800; color:#ffffff; margin-bottom:18px; line-height:1.25;">
                100% Genuine IBA Approved Billing for Relocation Claims
              </h2>
              <p style="font-size:1.02rem; line-height:1.75; color:#cbd5e1; margin-bottom:16px;">
                Transferring employees of public sector undertakings (such as SAIL Bokaro, CMPDI, CCL, MECON, HEC), nationalized banks (SBI, PNB, Bank of India), armed forces, central paramilitary units (CRPF, CISF), and corporate entities in Ranchi require authentic, audit-compliant moving documentation to claim vehicle shifting allowances.
              </p>
              <p style="font-size:1rem; line-height:1.7; color:#cbd5e1; margin-bottom:20px;">
                Shree Ashirwad Packers and Movers provides complete documentation with every motorcycle transport booking, including:
              </p>
              <ul style="list-style:none; padding:0; margin:0 0 24px; display:flex; flex-direction:column; gap:10px; font-size:0.95rem; color:#e2e8f0;">
                <li style="display:flex; align-items:center; gap:10px;">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="#ff6a28"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  <span><strong>Official IBA Consignment Note (Bilty / LR):</strong> Complete with transit origin, destination, and vehicle engine/chassis numbers.</span>
                </li>
                <li style="display:flex; align-items:center; gap:10px;">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="#ff6a28"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  <span><strong>GST Compliant Tax Invoice:</strong> Valid GST registration with itemized freight and packing breakdown.</span>
                </li>
                <li style="display:flex; align-items:center; gap:10px;">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="#ff6a28"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  <span><strong>Pre-Move Two-Wheeler Inspection Sheet:</strong> Signed pre-transit vehicle condition report confirming cosmetic baseline.</span>
                </li>
                <li style="display:flex; align-items:center; gap:10px;">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="#ff6a28"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                  <span><strong>Comprehensive Transit Insurance Policy:</strong> Official policy certificate protecting against fire, theft, or transit accidents.</span>
                </li>
              </ul>
              <a href="tel:<?php echo SECONDARY_PHONE_RAW; ?>" style="background:#ff6a28; color:#ffffff; padding:12px 26px; border-radius:8px; font-weight:700; text-decoration:none; font-size:0.95rem; display:inline-flex; align-items:center; gap:8px;">
                Request Corporate Moving Quote &rarr;
              </a>
            </div>

            <div style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.15); border-radius:14px; padding:30px;">
              <h3 style="font-size:1.3rem; font-weight:700; color:#ffffff; margin-bottom:16px;">Corporate & PSU Entities Served</h3>
              <p style="font-size:0.92rem; line-height:1.7; color:#cbd5e1; margin-bottom:20px;">
                We have successfully processed hundreds of two-wheeler shifting claims for personnel transferred from:
              </p>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; font-size:0.9rem; color:#f1f5f9; font-weight:600;">
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• CCL Ranchi</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• MECON Limited</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• CMPDI Ranchi</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• HEC Dhurwa</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• SAIL BSL Bokaro</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• SBI Local HQ</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• Indian Railways</div>
                <div style="background:rgba(255,255,255,0.08); padding:10px; border-radius:6px;">• Defense & Paramilitary</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section 9: Local Doorstep Pickup & Delivery Localities Across Ranchi -->
      <section style="margin-bottom:60px; background:#f8fafc; border-radius:16px; padding:45px 35px; border:1px solid #e2e8f0;">
        <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
          <span style="background:#e0f2fe; color:#0369a1; padding:4px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Complete City Coverage
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Doorstep Bike Pickup Across Every Ranchi Neighborhood
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            You don't need to ride your motorcycle to a noisy transport hub or struggle through congested market yards. Our specialized vehicle pickup crew brings packing supplies directly to your doorstep anywhere in Ranchi and surrounding blocks:
          </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px;">
          
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:8px; display:flex; align-items:center; gap:8px;">
              <span style="color:#ff6a28;">📍</span> Central & West Ranchi
            </h3>
            <p style="font-size:0.88rem; line-height:1.65; color:#64748b; margin:0;">
              Harmu Housing Colony, Vidyanagar, Argora Chowk, Ashok Nagar, Kadru, Ratu Road, Pandra, Hehal, Kathal More, and Sukhdeo Nagar.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:8px; display:flex; align-items:center; gap:8px;">
              <span style="color:#ff6a28;">📍</span> North & Cantonment
            </h3>
            <p style="font-size:0.88rem; line-height:1.65; color:#64748b; margin:0;">
              Morabadi, Kanke Road, Bariyatu (Bariatu), Booty More, Chiraundi, Tagore Hill, Cheshire Home Road, and Gandhi Nagar.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:8px; display:flex; align-items:center; gap:8px;">
              <span style="color:#ff6a28;">📍</span> South & Industrial Hubs
            </h3>
            <p style="font-size:0.88rem; line-height:1.65; color:#64748b; margin:0;">
              Doranda, Hinoo, Birsa Chowk, Airport Road, Hatia, Dhurwa, Tupudana Industrial Area, Singh More, and Jagannathpur.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
            <h3 style="font-size:1.05rem; font-weight:700; color:#0f223d; margin-bottom:8px; display:flex; align-items:center; gap:8px;">
              <span style="color:#ff6a28;">📍</span> East & Sub-Urban Belts
            </h3>
            <p style="font-size:0.88rem; line-height:1.65; color:#64748b; margin:0;">
              Lalpur, Circular Road, Kantatoli, Old Hazaribagh Road, Namkum, Tatisilwai, Ormanjhi, Angada, Silli, and Mesra.
            </p>
          </div>

        </div>
      </section>

      <!-- Section 10: Comparison Table: Shree Ashirwad vs Railway Parcel vs Local Brokers -->
      <section style="margin-bottom:60px;">
        <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
          <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Informed Decision Making
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Comparing Two-Wheeler Relocation Options in Ranchi
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            When planning bike transport from Ranchi, understanding the practical differences between professional moving companies, Indian Railways parcel luggage, and unorganized local truck brokers will protect your investment:
          </p>
        </div>

        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.94rem; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
            <thead>
              <tr style="background:#0f223d; color:#ffffff;">
                <th style="padding:16px 18px;">Comparison Factor</th>
                <th style="padding:16px 18px; background:#ff6a28;">Shree Ashirwad Packers</th>
                <th style="padding:16px 18px;">Indian Railway Parcel</th>
                <th style="padding:16px 18px;">Unorganized Truck Brokers</th>
              </tr>
            </thead>
            <tbody>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Doorstep Pickup in Ranchi</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Yes, 100% Home Pickup</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ No, Must Ride to Railway Station</td>
                <td style="padding:14px 18px; color:#f59e0b;">⚠️ Inconsistent / Extra Charge</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Packaging Standard</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ 5-Layer Foam & Bubble Armor</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Basic Gunny Burlap Bagging Only</td>
                <td style="padding:14px 18px; color:#f59e0b;">⚠️ Single Layer Corrugated Sheet</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Wooden Crating Option</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Available on Request for Cruisers</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Not Offered by Railway Staff</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Rarely Provided</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Transit Vehicle Type</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Enclosed Metal Container Truck</td>
                <td style="padding:14px 18px; color:#f59e0b;">⚠️ Train Brake Van / Luggage Coach</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Open Open-Body Trucks with Tarpaulin</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Fastening & Chocking</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Steel Chocks & 4 Ratchet Straps</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Hand-Tied Ropes, Stacked Bikes</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Loose Coir Rope Anchoring</td>
              </tr>
              <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Doorstep Delivery at Destination</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Direct Handover at New Residence</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Must Self-Collect from Platform Depot</td>
                <td style="padding:14px 18px; color:#f59e0b;">⚠️ Often Terminal-Only Pickup</td>
              </tr>
              <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">IBA Approved Reimbursement Bills</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ 100% Verified IBA Bills & GST Invoices</td>
                <td style="padding:14px 18px; color:#f59e0b;">⚠️ Railway Money Receipt Only</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ No GST or IBA Certification</td>
              </tr>
              <tr style="background:#f8fafc;">
                <td style="padding:14px 18px; font-weight:700; color:#0f223d;">Transit Insurance Assistance</td>
                <td style="padding:14px 18px; color:#16a34a; font-weight:700;">✅ Comprehensive Policy Provided</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ Nominal Fixed Railway Liability</td>
                <td style="padding:14px 18px; color:#dc2626;">❌ No Transit Coverage</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Section 11: Frequently Asked Questions (FAQ) -->
      <section style="margin-bottom:60px;">
        <div style="text-align:center; max-width:850px; margin:0 auto 36px;">
          <span style="background:#fff2eb; color:#ff6a28; padding:5px 14px; border-radius:9999px; font-weight:700; font-size:0.82rem; text-transform:uppercase; display:inline-block; margin-bottom:12px;">
            Frequently Asked Questions
          </span>
          <h2 style="font-size:clamp(1.8rem, 3vw, 2.3rem); font-weight:800; color:#0f223d; margin-bottom:16px;">
            Frequently Asked Questions About Bike Transport in Ranchi
          </h2>
          <p style="font-size:1.02rem; line-height:1.75; color:#475569;">
            Have questions regarding pickup timelines, safety guarantees, paperwork, or costs? Below are detailed answers to the most common queries our vehicle relocation team receives from motorcycle owners in Ranchi:
          </p>
        </div>

        <div style="display:flex; flex-direction:column; gap:18px;">
          
          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              What is the cost of bike transport in Ranchi?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              The cost of bike transport in Ranchi generally starts from ₹2,200 to ₹3,800 for regional relocations under 300 km (such as Ranchi to Bokaro, Jamshedpur, or Dhanbad), ₹3,500 to ₹6,500 for mid-distance interstate corridors (like Ranchi to Kolkata, Patna, or Lucknow), and ₹6,500 to ₹12,000 for long-distance transport to major metropolitan hubs including Bangalore, Mumbai, Pune, Chennai, or Hyderabad. Exact charges vary based on engine cubic capacity (cc), weight, packaging tier, and insurance value.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Can I transport my scooter or scooty with household goods in Ranchi?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Yes! If you are relocating your entire household from Ranchi, our team can securely pack your scooty or motorcycle and transport it inside the same dedicated closed container truck with your home furniture and cartons. We utilize heavy-duty wheel chocks and 4-point industrial ratchet straps to isolate the two-wheeler so it remains completely stationary throughout the journey without touching your furniture.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              How much petrol should be in the fuel tank during bike transport?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              In accordance with central motor vehicle freight standards and fire safety protocols, fuel tanks must be drained prior to loading. We request that you leave less than 0.5 to 1 liter of petrol in the tank—just enough to start the engine and ride to the nearest petrol station upon delivery at your destination address.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              What documents are required for two-wheeler transport from Ranchi?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              To dispatch your bike from Ranchi across state borders, you only need to furnish clear photocopies of four documents: 1) Vehicle Registration Certificate (RC), 2) Valid Two-Wheeler Insurance Policy, 3) Current Pollution Under Control (PUC) Certificate, and 4) Owner's Government-issued Photo Identification (Aadhar Card, PAN Card, or Driving License).
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Is wooden crating necessary for bike shifting?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Our standard 4-layer packaging—incorporating foam edge pads, 100-micron air bubble wrap, double-walled corrugated fiberboard, and waterproof shrink film—provides comprehensive protection for everyday commuter bikes. However, for premium cruisers (Royal Enfield 350/650, Jawa, Harley-Davidson) and sports superbikes (KTM, Yamaha R15, Kawasaki Ninja), custom wooden skeletal crating is strongly recommended to construct a rigid outer shield that prevents any external pressure on delicate fairings.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              How many days does it take to transport a bike from Ranchi to Bangalore or Delhi?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Transit from Ranchi to Delhi NCR typically requires 3 to 5 business days, whereas long-haul routes such as Ranchi to Bangalore, Pune, Mumbai, or Hyderabad take approximately 5 to 7 business days. Express direct routes to Kolkata or Patna take only 24 to 48 hours.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Do you provide doorstep bike pickup across all areas of Ranchi?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Yes, our dedicated logistics crew provides complete doorstep pickup across all residential colonies and industrial zones of Ranchi, including Harmu Housing Colony, Morabadi, Kanke Road, Lalpur, Doranda, Hinoo, Ratu Road, Bariatu, Dhurwa, Tupudana, Namkum, Ashok Nagar, and Booty More.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              What happens if my motorcycle gets scratched or damaged during transit?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Prior to packaging, our technician conducts a joint photographic inspection and documents all pre-existing marks on the signed Vehicle Condition Report. If any new scratch or structural damage occurs during transit under our comprehensive transit insurance policy, our claims assistance desk immediately initiates full surveyor evaluation and speedy settlement processing.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Can I pack my helmet and personal riding gear in the motorcycle storage box?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Yes, riding gear such as your helmet, gloves, and riding jacket can be safely locked inside the motorcycle's top box or side saddlebags. However, please do not pack flammable liquids, puncture repair sprays, cash, jewelry, or delicate electronics inside the vehicle compartments.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Do you provide IBA approved bills for two-wheeler transportation reimbursement?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Absolutely. Shree Ashirwad Packers and Movers furnishes 100% genuine IBA-approved consignment bills, GST tax invoices, money receipts, and vehicle condition sheets. These documents are recognized and honored by all public sector undertakings (SAIL, CCL, CMPDI, MECON), nationalized banks, government departments, and defense units.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              Are electric scooters (Ola, Ather, TVS iQube) transported safely by your team?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              Yes, we maintain specialized procedures for electric two-wheelers. Electric scooters feature complex electronic control units (ECU), digital touchscreens, and heavy lithium-ion batteries. Our technicians ensure the main battery isolator switch is safely disengaged, wrap digital consoles with anti-static foam, and secure the frame without applying excessive pressure to battery enclosures.
            </p>
          </div>

          <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
            <h3 style="font-size:1.18rem; font-weight:700; color:#0f223d; margin-bottom:10px;">
              How can I track my bike while it is on the highway?
            </h3>
            <p style="font-size:0.96rem; line-height:1.7; color:#475569; margin:0;">
              All our long-distance vehicle carriers are outfitted with satellite GPS transponders. You receive regular milestone SMS and WhatsApp alerts indicating departure, intermediate checkpoint crossings, arrival at the destination city terminal, and the scheduled local delivery window. You can also contact your dedicated move coordinator directly at 8409531615.
            </p>
          </div>

        </div>
      </section>

      <!-- Section 12: Google My Business Authentic Reviews & Customer Testimonials -->
      <?php include __DIR__ . '/includes/sections/gmb-reviews.php'; ?>

      <!-- Section 13: Call to Action Banner -->
      <section style="background:linear-gradient(135deg, #0f223d 0%, #1e3a5f 100%); border-radius:16px; padding:50px 30px; text-align:center; color:#ffffff; margin-bottom:40px; box-shadow:0 10px 35px rgba(15,34,61,0.25);">
        <h2 style="font-size:clamp(1.9rem, 3.8vw, 2.5rem); font-weight:800; margin-bottom:16px;">
          Ready to Transport Your Bike from Ranchi Safely?
        </h2>
        <p style="font-size:1.1rem; color:#cbd5e1; max-width:740px; margin:0 auto 30px; line-height:1.7;">
          Book certified bike transport in Ranchi with Shree Ashirwad Packers and Movers today. Get doorstep inspection, 5-layer protective packing, enclosed container transit, and authentic IBA approved documentation.
        </p>
        <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
          <a href="tel:<?php echo SECONDARY_PHONE_RAW; ?>" class="btn-hero-call" style="background:#ff6a28; color:#ffffff; padding:15px 32px; border-radius:8px; font-weight:700; text-decoration:none; font-size:1.05rem; box-shadow:0 4px 15px rgba(255,106,40,0.4);">
            Call Ranchi Office: 8409531615
          </a>
          <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="nofollow noopener noreferrer" class="btn-hero-whatsapp" style="background:#25d366; color:#ffffff; padding:15px 30px; border-radius:8px; font-weight:700; text-decoration:none; font-size:1.05rem; box-shadow:0 4px 15px rgba(37,211,102,0.3);">
            WhatsApp Free Bike Estimate
          </a>
          <a href="<?php echo SITE_BASE_URL; ?>/contact" style="background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.3); color:#ffffff; padding:15px 28px; border-radius:8px; font-weight:600; text-decoration:none; font-size:1.05rem;">
            Online Enquiry &rarr;
          </a>
        </div>
      </section>

      <!-- Section 14: Related Moving & Vehicle Transport Portals in Ranchi -->
      <section style="background:#ffffff; border-radius:12px; border:1px solid #e2e8f0; padding:25px; margin-bottom:40px; box-shadow:0 2px 10px rgba(0,0,0,0.03);">
        <h3 style="font-size:1.15rem; font-weight:700; color:#0f223d; margin-bottom:12px;">Related Vehicle & Shifting Services in Ranchi</h3>
        <div style="display:flex; flex-wrap:wrap; gap:10px; font-size:0.9rem;">
          <a href="<?php echo SITE_BASE_URL; ?>/vehicle-shifting-services-in-ranchi" style="color:#ff6a28; text-decoration:underline; font-weight:700;">Vehicle Shifting Services in Ranchi</a> &bull;
          <a href="<?php echo SITE_BASE_URL; ?>/car-transport-in-ranchi" style="color:#ff6a28; text-decoration:none; font-weight:600;">Car Transport in Ranchi</a> &bull;
          <a href="<?php echo SITE_BASE_URL; ?>/residential-shifting-services-in-ranchi" style="color:#334155; text-decoration:none; font-weight:600;">Residential Shifting Ranchi</a> &bull;
          <a href="<?php echo SITE_BASE_URL; ?>/household-shifting-services-in-ranchi" style="color:#334155; text-decoration:none; font-weight:600;">Household Shifting Ranchi</a> &bull;
          <a href="<?php echo SITE_BASE_URL; ?>/local-shifting-services-in-ranchi" style="color:#334155; text-decoration:none; font-weight:600;">Local Shifting in Ranchi</a>
        </div>
      </section>

    </div>

  </main>

  <!-- Global Footer Navigation -->
  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script src="<?php echo SITE_BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
