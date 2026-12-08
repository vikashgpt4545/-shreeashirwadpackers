import type { NextConfig } from "next";
import redirectsData from "./src/data/redirects.json";

const redirectMap = redirectsData as Record<string, string>;

const nextConfig: NextConfig = {
  // Permanently standardize ALL URLs to NO trailing slash (auto-301s /residential-shifting/ -> /residential-shifting)
  trailingSlash: false,
  poweredByHeader: false,
  compress: true,

  // Ensure Vercel serverless functions include all JSON page content & data files for dynamic/ISR slugs
  outputFileTracingIncludes: {
    "/[slug]": ["./src/content/pages/**", "./src/data/**"],
  },

  images: {
    formats: ["image/avif", "image/webp"],
    deviceSizes: [640, 750, 828, 1080, 1200, 1920],
  },

  async headers() {
    return [
      {
        source: "/images/:path*",
        headers: [
          {
            key: "Cache-Control",
            value: "public, max-age=31536000, immutable",
          },
        ],
      },
      {
        source: "/assets/:path*",
        headers: [
          {
            key: "Cache-Control",
            value: "public, max-age=31536000, immutable",
          },
        ],
      },
      {
        source: "/(.*)",
        headers: [
          { key: "X-Content-Type-Options", value: "nosniff" },
          { key: "X-Frame-Options", value: "SAMEORIGIN" },
          { key: "X-XSS-Protection", value: "1; mode=block" },
          { key: "Referrer-Policy", value: "strict-origin-when-cross-origin" },
          {
            key: "Strict-Transport-Security",
            value: "max-age=31536000; includeSubDomains; preload",
          },
        ],
      },
    ];
  },

  async redirects() {
    const legacyRedirects = Object.entries(redirectMap).map(
      ([sourceSlug, destination]) => ({
        source: `/${sourceSlug}`,
        destination,
        permanent: true,
      })
    );

    const serviceIndexRedirects = [
      "residential-shifting",
      "business-shifting",
      "vehicle-shifting",
      "packing-and-unpacking",
      "loading-and-unloading-services",
      "warehouse-service",
      "international-service",
      "domestics-service",
      "insurance-service",
    ].map((svc) => ({
      source: `/${svc}/index`,
      destination: `/${svc}`,
      permanent: true,
    }));

    return [
      // Strip /pages/ prefix
      {
        source: "/pages/:slug*",
        destination: "/:slug*",
        permanent: true,
      },
      // Strip legacy index.html / index.php
      {
        source: "/index.html",
        destination: "/",
        permanent: true,
      },
      {
        source: "/index.php",
        destination: "/",
        permanent: true,
      },
      // Legacy /service/index -> /service
      ...serviceIndexRedirects,
      // All 133 legacy backlink, consolidation & Surya-slug 301 redirects
      ...legacyRedirects,
    ];
  },
};

export default nextConfig;
