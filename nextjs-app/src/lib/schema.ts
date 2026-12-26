import { SITE_CONFIG } from "@/data/site-config";

export interface FaqItem { q: string; a: string }
export interface BreadcrumbItem { name: string; url: string }

export function buildMovingCompanyNode() {
  return {
    "@type": "MovingCompany", "@id": `${SITE_CONFIG.domain}/#movingcompany`,
    name: SITE_CONFIG.businessName, url: `${SITE_CONFIG.domain}/`,
    logo: `${SITE_CONFIG.domain}/assets/images/logo.png`,
    telephone: SITE_CONFIG.phoneRaw, email: SITE_CONFIG.email,
    address: {
      "@type": "PostalAddress", streetAddress: SITE_CONFIG.ranchiHQ.street,
      addressLocality: "Ranchi", addressRegion: "Jharkhand",
      postalCode: SITE_CONFIG.ranchiHQ.pincode, addressCountry: "IN",
    },
    geo: { "@type": "GeoCoordinates", latitude: SITE_CONFIG.ranchiHQ.lat, longitude: SITE_CONFIG.ranchiHQ.lng },
    hasMap: SITE_CONFIG.ranchiHQ.gbpUrl,
    sameAs: Object.values(SITE_CONFIG.social),
  };
}

export function buildBokaroBranchNode() {
  return {
    "@type": "MovingCompany", "@id": `${SITE_CONFIG.domain}/#bokaro-branch`,
    name: SITE_CONFIG.bokaroBranch.name,
    url: `${SITE_CONFIG.domain}/packers-and-movers-in-bokaro`,
    telephone: SITE_CONFIG.phoneRaw,
    parentOrganization: { "@id": `${SITE_CONFIG.domain}/#movingcompany` },
    address: {
      "@type": "PostalAddress", streetAddress: SITE_CONFIG.bokaroBranch.street,
      addressLocality: "Bokaro", addressRegion: "Jharkhand",
      postalCode: SITE_CONFIG.bokaroBranch.pincode, addressCountry: "IN",
    },
  };
}

export function buildPageGraph(opts: {
  url: string; title: string; description: string; breadcrumbs: BreadcrumbItem[];
  faqs?: FaqItem[]; areaServed?: string; isHome?: boolean; isBokaroBranch?: boolean;
  isCalculator?: boolean; calculatorName?: string; isService?: boolean;
  pageType?: string; lastModified?: string;
}) {
  const businessId = `${SITE_CONFIG.domain}/#movingcompany`;
  const entityId = opts.isBokaroBranch ? `${SITE_CONFIG.domain}/#bokaro-branch` : businessId;
  const graph: Record<string, unknown>[] = [
    buildMovingCompanyNode(),
    ...(opts.isBokaroBranch ? [buildBokaroBranchNode()] : []),
    { "@type": "WebSite", "@id": `${SITE_CONFIG.domain}/#website`, url: `${SITE_CONFIG.domain}/`,
      name: SITE_CONFIG.businessName, publisher: { "@id": businessId } },
    { "@type": opts.pageType || "WebPage", "@id": `${opts.url}#webpage`, url: opts.url,
      name: opts.title, description: opts.description, inLanguage: "en-IN",
      isPartOf: { "@id": `${SITE_CONFIG.domain}/#website` },
      ...(opts.lastModified ? { dateModified: opts.lastModified } : {}),
    },
    { "@type": "BreadcrumbList", "@id": `${opts.url}#breadcrumb`,
      itemListElement: opts.breadcrumbs.map((b, idx) => ({
        "@type": "ListItem", position: idx + 1, name: b.name, item: b.url,
      })),
    },
  ];
  if (opts.isService) graph.push({
    "@type": "Service", "@id": `${opts.url}#service`, name: opts.title,
    provider: { "@id": entityId }, url: opts.url,
    ...(opts.areaServed ? { areaServed: { "@type": "Place", name: opts.areaServed } } : {}),
    description: opts.description,
  });
  if (opts.isCalculator) graph.push({
    "@type": "WebApplication", name: opts.calculatorName || opts.title, url: opts.url,
    applicationCategory: "UtilityApplication", operatingSystem: "Any",
    offers: { "@type": "Offer", price: "0", priceCurrency: "INR" },
  });
  if (opts.faqs && opts.faqs.length > 0) graph.push({
    "@type": "FAQPage", "@id": `${opts.url}#faq`,
    mainEntity: opts.faqs.map((f) => ({
      "@type": "Question",
      name: f.q,
      acceptedAnswer: { "@type": "Answer", text: f.a },
    })),
  });
  return { "@context": "https://schema.org", "@graph": graph };
}
