import type { MetadataRoute } from "next";
import { SITE_CONFIG } from "@/data/site-config";
import { getIndexableManifest } from "@/lib/content-loader";

export default function sitemap(): MetadataRoute.Sitemap {
  const lastModified = new Date("2026-12-02T00:00:00+05:30");
  const indexablePages = getIndexableManifest();

  const entries: MetadataRoute.Sitemap = [
    {
      url: SITE_CONFIG.domain,
      lastModified,
      changeFrequency: "weekly",
      priority: 1.0,
    },
  ];

  for (const item of indexablePages) {
    let priority = 0.7;
    let changeFrequency: MetadataRoute.Sitemap[number]["changeFrequency"] =
      "monthly";

    if (item.category === "service" || item.category === "core") {
      priority = 0.9;
      changeFrequency = "weekly";
    } else if (item.category === "specialty" || item.category === "guide") {
      priority = 0.8;
      changeFrequency = "monthly";
    } else if (item.category === "location") {
      priority = 0.8;
      changeFrequency = "monthly";
    }

    entries.push({
      url: `${SITE_CONFIG.domain}/${item.slug}`,
      lastModified,
      changeFrequency,
      priority,
    });
  }

  return entries;
}
