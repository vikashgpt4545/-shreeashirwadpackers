import React from "react";
import type { Metadata } from "next";
import { notFound } from "next/navigation";
import {
  getPageBySlug,
  getPriorityStaticSlugs,
} from "@/lib/content-loader";
import { SITE_CONFIG } from "@/data/site-config";
import { buildPageGraph } from "@/lib/schema";
import { JsonLd } from "@/components/seo/JsonLd";
import { DistrictCluster } from "@/components/layout/DistrictCluster";
import { BikeCalculator } from "@/components/calculators/BikeCalculator";
import { MovingCostCalculator } from "@/components/calculators/MovingCostCalculator";
import { CarCalculator } from "@/components/calculators/CarCalculator";
import { PerKmCalculator } from "@/components/calculators/PerKmCalculator";

// Hybrid SSG + ISR: pre-render top priority pages at build, cache long-tail pages on-demand for 24h
export const dynamicParams = true;
export const revalidate = 86400;

export async function generateStaticParams() {
  return getPriorityStaticSlugs().map((slug) => ({ slug }));
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ slug: string }>;
}): Promise<Metadata> {
  const { slug } = await params;
  const page = getPageBySlug(slug);
  if (!page) {
    return {
      title: "Page Not Found | Shree Ashirwad Packers",
      robots: { index: false, follow: true },
    };
  }

  const canonicalUrl = `${SITE_CONFIG.domain}/${page.slug}`;

  return {
    title: page.title,
    description: page.description,
    ...(page.keywords ? { keywords: page.keywords } : {}),
    alternates: {
      canonical: canonicalUrl,
      languages: {
        "en-IN": canonicalUrl,
        "x-default": canonicalUrl,
      },
    },
    robots: page.indexable
      ? {
          index: true,
          follow: true,
          googleBot: {
            index: true,
            follow: true,
            "max-image-preview": "large",
            "max-snippet": -1,
            "max-video-preview": -1,
          },
        }
      : {
          index: false,
          follow: true,
        },
    openGraph: {
      title: page.title,
      description: page.description,
      url: canonicalUrl,
      type: "website",
      images: [
        {
          url: page.ogImage || "/images/shree-ashirwad-verified-moving-truck-jharkhand.webp",
          width: 1200,
          height: 630,
          alt: page.h1 || page.title,
        },
      ],
    },
    twitter: {
      card: "summary_large_image",
      title: page.title,
      description: page.description,
      images: [
        page.ogImage || "/images/shree-ashirwad-verified-moving-truck-jharkhand.webp",
      ],
    },
  };
}

export default async function DynamicSlugPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const page = getPageBySlug(slug);

  if (!page) {
    notFound();
  }

  const canonicalUrl = `${SITE_CONFIG.domain}/${page.slug}`;
  const isBikeCalc = slug === "bike-transport-charges-calculator";
  const isMovingCalc = slug === "packers-and-movers-cost-calculator";
  const isCarCalc = slug === "car-transportation-cost-calculator";
  const isPerKmCalc = slug === "packers-and-movers-charges-per-km";
  const isCalculator = isBikeCalc || isMovingCalc || isCarCalc;
  const hasCalcWidget = isCalculator || isPerKmCalc;

  const isBokaroBranch = slug === "packers-and-movers-in-bokaro";
  const cleanAreaServed = isBokaroBranch
    ? "Bokaro Steel City, Chas, Phusro, Bermo & Jharkhand"
    : page.category === "location"
    ? page.slug
        .replace(/^packers-and-movers-in-/, "")
        .replace(/-/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase()) + ", Jharkhand"
    : page.category === "route"
    ? page.slug
        .replace(/-packers-and-movers$/, "")
        .replace(/-to-/g, " to ")
        .replace(/-/g, " ")
        .replace(/\b\w/g, (c) => c.toUpperCase())
    : "Ranchi, Bokaro, Jharkhand & India";

  const schemaGraph = buildPageGraph({
    url: canonicalUrl,
    title: page.title,
    description: page.description,
    breadcrumbs: [
      { name: "Home", url: `${SITE_CONFIG.domain}/` },
      ...(page.parent ? [{ name: page.parent.name, url: `${SITE_CONFIG.domain}${page.parent.url}` }] : []),
      { name: page.h1 || page.title, url: canonicalUrl },
    ],
    areaServed: cleanAreaServed,
    isBokaroBranch,
    isCalculator,
    calculatorName: isCalculator ? page.h1 || page.title : undefined,
    isService: ["service", "specialty", "location", "route"].includes(page.category),
    pageType: ["guide", "route_guide"].includes(page.category) ? "Article" : "WebPage",
    faqs: page.faqs,
    lastModified: page.lastModified,
  });

  // Strip legacy static HTML calculator cards cleanly up to the first content section
  let renderedHtml = page.bodyHtml;
  if (hasCalcWidget) {
    renderedHtml = renderedHtml.replace(
      /<div class="(?:btc|pmc|ctc|pkm)-calc-card">[\s\S]*?(?=\s*<!--\s*Section|\s*<section\b)/i,
      ""
    );
  }

  // Mount React calculator directly after the hero <h1> section so H1 renders first
  let heroPrefixHtml = "";
  let bodyRestHtml = renderedHtml;
  if (hasCalcWidget) {
    const heroEndIdx = renderedHtml.indexOf("</section>");
    if (heroEndIdx !== -1) {
      const splitPoint = heroEndIdx + "</section>".length;
      heroPrefixHtml = renderedHtml.slice(0, splitPoint);
      bodyRestHtml = renderedHtml.slice(splitPoint);
    }
  }

  return (
    <>
      <JsonLd data={schemaGraph} />
      {page.styles && (
        <style dangerouslySetInnerHTML={{ __html: page.styles }} />
      )}

      {hasCalcWidget ? (
        <>
          {heroPrefixHtml && (
            <div
              className="legacy-content"
              dangerouslySetInnerHTML={{ __html: heroPrefixHtml }}
            />
          )}
          <section className="max-w-5xl mx-auto px-4 pt-6">
            {isBikeCalc && <BikeCalculator />}
            {isMovingCalc && <MovingCostCalculator />}
            {isCarCalc && <CarCalculator />}
            {isPerKmCalc && <PerKmCalculator />}
          </section>
          <div
            className="legacy-content"
            dangerouslySetInnerHTML={{ __html: bodyRestHtml }}
          />
        </>
      ) : (
        <div
          className="legacy-content"
          dangerouslySetInnerHTML={{ __html: renderedHtml }}
        />
      )}

      {/* Contextual Jharkhand District Hub-and-Spoke Interlinking */}
      <DistrictCluster currentSlug={page.slug} />
      {page.related && page.related.length > 0 && (
        <nav aria-label="Related moving information" className="mx-auto max-w-6xl px-4 py-8">
          <h2 className="mb-3 text-xl font-bold">Related moving information</h2>
          <ul className="flex flex-wrap gap-3">
            {page.related.map((item) => (
              <li key={item.url}><a className="text-blue-700 underline" href={item.url}>{item.name}</a></li>
            ))}
          </ul>
        </nav>
      )}
    </>
  );
}
