import manifest from "@/data/pages-manifest.json";
import redirects from "@/data/redirects.json";
import gone from "@/data/gone-slugs.json";

const pages = new Set(manifest.map((page) => page.slug));
const removed = new Set(gone);
const moves = redirects as Record<string, string>;

export function resolvePagePath(pathname: string):
  | { kind: "page"; path: string }
  | { kind: "gone" }
  | { kind: "unknown" } {
  let slug = pathname.replace(/^\/+|\/+$/g, "").toLowerCase();
  slug = slug.replace(/^pages\//, "").replace(/\.(php|html)$/, "");
  if (slug === "index") slug = "";
  if (slug.endsWith("/index")) slug = slug.slice(0, -6);
  const seen = new Set<string>();
  if (pages.has(slug)) return { kind: "page", path: `/${slug}` };
  while (Object.prototype.hasOwnProperty.call(moves, slug)) {
    if (seen.has(slug)) return { kind: "unknown" };
    seen.add(slug);
    slug = moves[slug].replace(/^\/+|\/+$/g, "");
  }
  if (slug === "" || pages.has(slug)) return { kind: "page", path: `/${slug}` };
  if (removed.has(slug)) return { kind: "gone" };
  return { kind: "unknown" };
}
