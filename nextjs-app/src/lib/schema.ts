import { SITE_CONFIG, CORE_SERVICES, JHARKHAND_CITIES } from "@/data/site-config";

export interface FaqItem {
  q: string;
  a: string;
}

export interface BreadcrumbItem {
  name: string;
  url: string;
}

export function buildMovingCompanyNode() {
  return {
    "@type": "MovingCompany",
    "@id": `${SITE_CONFIG.domain}/#movingcompany`,
    name: SITE_CONFIG.businessName,
    alternateName: SITE_CONFIG.shortName,
    url: SITE_CONFIG.domain,
    logo: `${SITE_CONFIG.domain}/assets/images/logo.png`,
    image: `${SITE_CONFIG.domain}/images/shree-ashirwad-verified-moving-truck-jharkhand.webp`,
    telephone: SITE_CONFIG.phoneRaw,
    email: SITE_CONFIG.email,
    priceRange: "₹₹",
    foundingDate: SITE_CONFIG.foundedYear,
    address: {
      "@type": "PostalAddress",
      streetAddress: SITE_CONFIG.ranchiHQ.street,
      addressLocality: SITE_CONFIG.ranchiHQ.city,
      addressRegion: SITE_CONFIG.ranchiHQ.state,
      postalCode: SITE_CONFIG.ranchiHQ.pincode,
      addressCountry: "IN",
    },
    geo: {
      "@type": "GeoCoordinates",
      latitude: SITE_CONFIG.ranchiHQ.lat,
      longitude: SITE_CONFIG.ranchiHQ.lng,
    },
    hasMap: SITE_CONFIG.ranchiHQ.gbpUrl,
    openingHoursSpecification: [
      {
        "@type": "OpeningHoursSpecification",
        dayOfWeek: [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday",
        ],
        opens: "00:00",
        closes: "23:59",
      },
    ],
    sameAs: [
      SITE_CONFIG.social.facebook,
      SITE_CONFIG.social.twitter,
      SITE_CONFIG.social.instagram,
      SITE_CONFIG.social.youtube,
      SITE_CONFIG.social.pinterest,
      SITE_CONFIG.ranchiHQ.gbpUrl,
    ],
    hasOfferCatalog: {
      "@type": "OfferCatalog",
      name: "Packers and Movers Services & Rate Card in Ranchi, Jharkhand",
      itemListElement: [
        {
          "@type": "Offer",
          itemOffered: { "@type": "Service", name: "1 BHK Household Shifting in Ranchi" },
          priceSpecification: {
            "@type": "PriceSpecification",
            minPrice: 3500,
            maxPrice: 6500,
            priceCurrency: "INR",
          },
        },
        {
          "@type": "Offer",
          itemOffered: { "@type": "Service", name: "2 BHK Household Shifting in Ranchi" },
          priceSpecification: {
            "@type": "PriceSpecification",
            minPrice: 5500,
            maxPrice: 10500,
            priceCurrency: "INR",
          },
        },
        {
          "@type": "Offer",
          itemOffered: { "@type": "Service", name: "3 BHK Household Shifting in Ranchi" },
          priceSpecification: {
            "@type": "PriceSpecification",
            minPrice: 9000,
            maxPrice: 16000,
            priceCurrency: "INR",
          },
        },
        {
          "@type": "Offer",
          itemOffered: { "@type": "Service", name: "Two-Wheeler / Bike Transport from Ranchi" },
          priceSpecification: {
            "@type": "PriceSpecification",
            minPrice: 1500,
            maxPrice: 6500,
            priceCurrency: "INR",
          },
        },
        {
          "@type": "Offer",
          itemOffered: { "@type": "Service", name: "Car Carrier Transport from Ranchi" },
          priceSpecification: {
            "@type": "PriceSpecification",
            minPrice: 2500,
            maxPrice: 18000,
            priceCurrency: "INR",
          },
        },
      ],
    },
    department: [
      {
        "@type": "MovingCompany",
        "@id": `${SITE_CONFIG.domain}/#bokaro-branch`,
        name: SITE_CONFIG.bokaroBranch.name,
        url: `${SITE_CONFIG.domain}/packers-and-movers-in-bokaro`,
        telephone: SITE_CONFIG.phoneRaw,
        address: {
          "@type": "PostalAddress",
          streetAddress: SITE_CONFIG.bokaroBranch.street,
          addressLocality: SITE_CONFIG.bokaroBranch.city,
          addressRegion: SITE_CONFIG.bokaroBranch.state,
          postalCode: SITE_CONFIG.bokaroBranch.pincode,
          addressCountry: "IN",
        },
        geo: {
          "@type": "GeoCoordinates",
          latitude: SITE_CONFIG.bokaroBranch.lat,
          longitude: SITE_CONFIG.bokaroBranch.lng,
        },
      },
    ],
  };
}

export function buildBokaroBranchNode() {
  return {
    "@type": "MovingCompany",
    "@id": `${SITE_CONFIG.domain}/#bokaro-branch`,
    name: SITE_CONFIG.bokaroBranch.name,
    url: `${SITE_CONFIG.domain}/packers-and-movers-in-bokaro`,
    image: `${SITE_CONFIG.domain}/images/wooden-furniture-wrapping-bokaro.webp`,
    telephone: SITE_CONFIG.phoneRaw,
    email: SITE_CONFIG.email,
    priceRange: "₹₹",
    parentOrganization: { "@id": `${SITE_CONFIG.domain}/#movingcompany` },
    address: {
      "@type": "PostalAddress",
      streetAddress: SITE_CONFIG.bokaroBranch.street,
      addressLocality: SITE_CONFIG.bokaroBranch.city,
      addressRegion: SITE_CONFIG.bokaroBranch.state,
      postalCode: SITE_CONFIG.bokaroBranch.pincode,
      addressCountry: "IN",
    },
    geo: {
      "@type": "GeoCoordinates",
      latitude: SITE_CONFIG.bokaroBranch.lat,
      longitude: SITE_CONFIG.bokaroBranch.lng,
    },
    hasMap: SITE_CONFIG.bokaroBranch.directionsUrl,
    areaServed: [
      { "@type": "City", name: "Bokaro Steel City" },
      { "@type": "Place", name: "Chas" },
      { "@type": "Place", name: "Sector 4, Bokaro" },
      { "@type": "Place", name: "Sector 12/A, Bokaro" },
      { "@type": "Place", name: "Phusro" },
      { "@type": "Place", name: "Bermo" },
    ],
  };
}

export function buildPageGraph(opts: {
  url: string;
  title: string;
  description: string;
  breadcrumbs: BreadcrumbItem[];
  faqs?: FaqItem[];
  areaServed?: string;
  isHome?: boolean;
  isBokaroBranch?: boolean;
  isCalculator?: boolean;
  calculatorName?: string;
}) {
  const primaryEntityId = opts.isBokaroBranch
    ? `${SITE_CONFIG.domain}/#bokaro-branch`
    : `${SITE_CONFIG.domain}/#movingcompany`;

  const graph: Record<string, unknown>[] = [
    buildMovingCompanyNode(),
    ...(opts.isBokaroBranch ? [buildBokaroBranchNode()] : []),
    {
      "@type": "WebSite",
      "@id": `${SITE_CONFIG.domain}/#website`,
      url: SITE_CONFIG.domain,
      name: SITE_CONFIG.businessName,
      publisher: { "@id": `${SITE_CONFIG.domain}/#movingcompany` },
    },
    {
      "@type": "WebPage",
      "@id": `${opts.url}#webpage`,
      url: opts.url,
      name: opts.title,
      description: opts.description,
      inLanguage: "en-IN",
      isPartOf: { "@id": `${SITE_CONFIG.domain}/#website` },
      about: { "@id": primaryEntityId },
      speakable: {
        "@type": "SpeakableSpecification",
        cssSelector: ["h1", "#quick-answer", "#faq"],
      },
    },
    {
      "@type": "BreadcrumbList",
      "@id": `${opts.url}#breadcrumb`,
      itemListElement: opts.breadcrumbs.map((b, idx) => ({
        "@type": "ListItem",
        position: idx + 1,
        name: b.name,
        item: b.url,
      })),
    },
  ];

  if (opts.isHome) {
    graph.push(
      {
        "@type": "HowTo",
        name: "How Shree Ashirwad Packers Performs 4-Layer Damage-Free Home Shifting",
        description:
          "Step-by-step 4-layer protective packing and relocation methodology used across Ranchi and Jharkhand.",
        step: [
          {
            "@type": "HowToStep",
            position: 1,
            name: "Pre-Move Survey & Binding Quote",
            text: "Free on-site or video inventory survey with a transparent written quote and zero hidden charges.",
          },
          {
            "@type": "HowToStep",
            position: 2,
            name: "4-Layer Protective Packing",
            text: "Virgin 100 GSM bubble wrap, EPE foam edge guards, heavy corrugated roll sheets, and waterproof stretch film.",
          },
          {
            "@type": "HowToStep",
            position: 3,
            name: "GPS Closed-Container Loading & Transit",
            text: "Hydraulic ramp loading with cargo ratchet straps inside weatherproof closed steel containers.",
          },
          {
            "@type": "HowToStep",
            position: 4,
            name: "Doorstep Unloading, Reassembly & IBA Claim Kit",
            text: "Room-by-room placement, furniture reassembly, and delivery of complete 5-document IBA/GST claim paperwork.",
          },
        ],
      },
      {
        "@type": "ItemList",
        name: "9 Core Relocation Services by Shree Ashirwad Packers and Movers",
        itemListElement: CORE_SERVICES.map((svc, idx) => ({
          "@type": "ListItem",
          position: idx + 1,
          name: svc.name,
          url: `${SITE_CONFIG.domain}/${svc.slug}`,
        })),
      },
      {
        "@type": "ItemList",
        name: "24 Jharkhand Districts Served by Shree Ashirwad Packers and Movers",
        itemListElement: JHARKHAND_CITIES.map((city, idx) => ({
          "@type": "ListItem",
          position: idx + 1,
          name: `Packers and Movers in ${city.name}`,
          url:
            city.href === "/"
              ? SITE_CONFIG.domain
              : `${SITE_CONFIG.domain}${city.href}`,
        })),
      }
    );
  }

  if (opts.areaServed) {
    graph.push({
      "@type": "Service",
      name: opts.title,
      provider: { "@id": primaryEntityId },
      areaServed: {
        "@type": "Place",
        name: opts.areaServed,
      },
      serviceType: "Packers and Movers & Relocation Services",
      description: opts.description,
    });
  }

  if (opts.isCalculator && opts.calculatorName) {
    graph.push({
      "@type": "WebApplication",
      name: opts.calculatorName,
      url: opts.url,
      applicationCategory: "UtilityApplication",
      operatingSystem: "All",
      offers: {
        "@type": "Offer",
        price: "0",
        priceCurrency: "INR",
      },
    });
  }

  if (opts.faqs && opts.faqs.length > 0) {
    graph.push({
      "@type": "FAQPage",
      mainEntity: opts.faqs.map((faq) => ({
        "@type": "Question",
        name: faq.q,
        acceptedAnswer: {
          "@type": "Answer",
          text: faq.a,
        },
      })),
    });
  }

  return {
    "@context": "https://schema.org",
    "@graph": graph,
  };
}
