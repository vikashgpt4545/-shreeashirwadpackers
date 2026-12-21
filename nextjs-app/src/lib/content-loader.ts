import fs from "node:fs";
import path from "node:path";
import manifestData from "@/data/pages-manifest.json";

export interface PageManifestItem {
  slug: string;
  category: string;
  indexable: boolean;
  title: string;
  lastModified?: string;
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
  lastModified?: string;
  parent?: { name: string; url: string };
  related?: { name: string; url: string }[];
}

const PAGES_DIR = path.join(process.cwd(), "src", "content", "pages");

export const PAGE_MANIFEST: PageManifestItem[] =
  manifestData as PageManifestItem[];

const MANIFEST_SET = new Set(PAGE_MANIFEST.map((p) => p.slug));

export function hasPage(slug: string): boolean {
  return MANIFEST_SET.has(slug);
}

export function getPageBySlug(slug: string): ExtractedPage | null {
  if (!hasPage(slug) || slug.includes("..") || slug.includes("/") || slug.includes("\\")) {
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
 * Pre-render all indexable pages statically at build time (SSG) for instant CDN edge delivery;
 * non-indexed long-tail pages still resolve cleanly on-demand via ISR.
 */
export function getPriorityStaticSlugs(): string[] {
  return PAGE_MANIFEST.filter((p) => p.indexable).map((p) => p.slug);
}
