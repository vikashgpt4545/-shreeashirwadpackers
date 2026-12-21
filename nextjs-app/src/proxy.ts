import { NextResponse } from "next/server";
import type { NextRequest } from "next/server";
import { resolvePagePath } from "@/lib/url-policy";

const CANONICAL_HOST = "www.shreeashirwadpackers.com";
const ALIASES = new Set([
  "shreeashirwadpackers.com", "shreeashirwadpackersandmovers.com",
  "www.shreeashirwadpackersandmovers.com", "shreeashirwadpackers.in",
  "www.shreeashirwadpackers.in",
]);

export function proxy(request: NextRequest) {
  const url = new URL(request.url);
  const host = url.hostname.toLowerCase();
  if (!["GET", "HEAD"].includes(request.method)) return NextResponse.next();
  const result = resolvePagePath(url.pathname);
  if (result.kind === "gone") {
    return new NextResponse(request.method === "HEAD" ? null : "This page is no longer available.", {
      status: 410,
      headers: { "Content-Type": "text/plain; charset=utf-8", "Cache-Control": "public, max-age=3600" },
    });
  }
  const nextPath = result.kind === "page" ? result.path : url.pathname;
  const canonicalHostNeeded = ALIASES.has(host);
  const httpsNeeded = host === CANONICAL_HOST && url.protocol !== "https:";
  if (nextPath !== url.pathname || canonicalHostNeeded || httpsNeeded) {
    url.pathname = nextPath;
    if (canonicalHostNeeded || httpsNeeded) {
      url.hostname = CANONICAL_HOST; url.protocol = "https:"; url.port = "";
    }
    return NextResponse.redirect(url, 308);
  }
  return NextResponse.next();
}

export const config = {
  matcher: ["/((?!api/|_next/static|_next/image|favicon.ico|images/|assets/).*)"],
};
