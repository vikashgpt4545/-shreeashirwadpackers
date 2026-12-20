import { NextResponse } from "next/server";
import type { NextRequest } from "next/server";

const CANONICAL_HOST = "www.shreeashirwadpackers.com";
const CANONICAL_ORIGIN = `https://${CANONICAL_HOST}`;

export function proxy(request: NextRequest) {
  const host = (request.headers.get("host") || "").toLowerCase();
  const { pathname, search } = request.nextUrl;

  // 1. 301 Permanent Canonical Redirect of Sister Domains to Homepage
  if (
    host.includes("shreeashirwadpackersandmovers.com") ||
    host.includes("shreeashirwadpackers.in")
  ) {
    return NextResponse.redirect(`${CANONICAL_ORIGIN}/`, 301);
  }

  // 2. Production Host Canonicalization: apex -> www
  if (host === "shreeashirwadpackers.com") {
    return NextResponse.redirect(`${CANONICAL_ORIGIN}${pathname}${search}`, 301);
  }

  // 3. Strip legacy .php / .html extensions with 301 (except /api/* and Google verification files)
  if (
    !pathname.startsWith("/api/") &&
    !/^\/google[a-z0-9]+\.html$/i.test(pathname) &&
    /\.(php|html)$/i.test(pathname)
  ) {
    const cleanPath = pathname.replace(/\.(php|html)$/i, "") || "/";
    const target = cleanPath === "/index" ? "/" : cleanPath;
    return NextResponse.redirect(new URL(target, request.url), 301);
  }

  // 4. Wildcard rescue for ratu-ranchi legacy slugs
  if (/^\/packers-and-movers-in-ratu-ranchi/i.test(pathname)) {
    return NextResponse.redirect(
      new URL("/packers-and-movers-in-ratu", request.url),
      301
    );
  }

  // 5. Vizag -> Visakhapatnam canonical 301
  if (pathname.includes("-vizag-")) {
    const target = pathname.replace("-vizag-", "-visakhapatnam-");
    return NextResponse.redirect(new URL(target, request.url), 301);
  }

  return NextResponse.next();
}

export const config = {
  matcher: [
    "/((?!_next/static|_next/image|favicon.ico|images/|assets/|llms.txt|robots.txt|sitemap.xml).*)",
  ],
};
