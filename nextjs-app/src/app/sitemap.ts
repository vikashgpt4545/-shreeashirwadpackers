import type { MetadataRoute } from "next";
import { SITE_CONFIG } from "@/data/site-config";
import { getIndexableManifest } from "@/lib/content-loader";

export default function sitemap(): MetadataRoute.Sitemap {
  return [
    { url: `${SITE_CONFIG.domain}/`, lastModified: "2026-12-28" },
    ...getIndexableManifest().map((page) => ({
      url: `${SITE_CONFIG.domain}/${page.slug}`,
      ...(page.lastModified ? { lastModified: page.lastModified } : {}),
    })),
  ];
}
