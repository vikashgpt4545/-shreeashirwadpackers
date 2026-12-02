import fs from "node:fs";
import path from "node:path";
import manifestData from "@/data/pages-manifest.json";

export interface PageManifestItem {
  slug: string;
  category: string;
  indexable: boolean;
  title: string;
}

export interface ExtractedPage {
  slug: string;
  category: string;
  indexable: boolean;
  title: string;
  description: string;
  keywords?: string;
  h1: string;
  ogImage: string;
  faqs: { q: string; a: string }[];
  styles: string;
  bodyHtml: string;
}

const PAGES_DIR = path.join(process.cwd(), "src", "content", "pages");

export const PAGE_MANIFEST: PageManifestItem[] =
  manifestData as PageManifestItem[];

const MANIFEST_SET = new Set(PAGE_MANIFEST.map((p) => p.slug));

export function hasPage(slug: string): boolean {
  return MANIFEST_SET.has(slug);
}

export function getPageBySlug(slug: string): ExtractedPage | null {
  if (!slug || slug.includes("..") || slug.includes("/") || slug.includes("\\")) {
    return null;
  }
  const filePath = path.join(PAGES_DIR, `${slug}.json`);
  if (!fs.existsSync(filePath)) {
    return null;
  }
  const raw = fs.readFileSync(filePath, "utf-8");
  return JSON.parse(raw) as ExtractedPage;
}

export function getIndexableManifest(): PageManifestItem[] {
  return PAGE_MANIFEST.filter((p) => p.indexable);
}

/**
 * Top priority slugs pre-rendered statically at build time (SSG);
 * remaining long-tail pages render cleanly on-demand with ISR caching.
 */
export function getPriorityStaticSlugs(): string[] {
  return PAGE_MANIFEST.filter(
    (p) =>
      p.indexable &&
      (p.category === "service" ||
        p.category === "core" ||
        p.category === "guide" ||
        p.category === "specialty" ||
        p.slug === "packers-and-movers-in-bokaro" ||
        p.slug === "packers-and-movers-in-dhanbad" ||
        p.slug === "packers-and-movers-in-jamshedpur" ||
        p.slug === "packers-and-movers-in-hazaribagh" ||
        p.slug === "packers-and-movers-in-deoghar" ||
        p.slug === "packers-and-movers-in-giridih" ||
        p.slug === "packers-and-movers-in-ramgarh" ||
        p.slug === "packers-and-movers-in-dumka" ||
        p.slug === "packers-and-movers-in-chaibasa" ||
        p.slug === "packers-and-movers-in-daltonganj" ||
        p.slug === "hazaribagh-to-kolkata-packers-and-movers")
  ).map((p) => p.slug);
}
