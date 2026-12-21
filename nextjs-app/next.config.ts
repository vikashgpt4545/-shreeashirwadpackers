import type { NextConfig } from "next";




const nextConfig: NextConfig = {
  // Permanently standardize ALL URLs to NO trailing slash (canonicalizes /residential-shifting/ -> /residential-shifting)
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

  // URL normalization and legacy migrations are resolved together in src/proxy.ts.
  skipTrailingSlashRedirect: true,
};

export default nextConfig;
