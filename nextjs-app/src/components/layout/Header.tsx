"use client";

import React, { useState } from "react";
import Link from "next/link";
import Image from "next/image";
import { usePathname } from "next/navigation";
import { Phone, Mail, ChevronDown, Menu, X } from "lucide-react";
import { SITE_CONFIG, CORE_SERVICES } from "@/data/site-config";

export function Header() {
  const pathname = usePathname() || "/";
  const [mobileOpen, setMobileOpen] = useState(false);
  const [servicesOpen, setServicesOpen] = useState(false);

  const isServiceActive = CORE_SERVICES.some(
    (s) => pathname === `/${s.slug}`
  );

  return (
    <>
      {/* Top Notification & Contact Bar */}
      <div className="bg-[#09182d] text-slate-200 text-xs sm:text-sm border-b border-white/10">
        <div className="max-w-7xl mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2">
          <div className="flex flex-wrap items-center gap-4">
            <a
              href={`tel:${SITE_CONFIG.phoneRaw}`}
              title={`Call Shree Ashirwad Packers: ${SITE_CONFIG.phoneShort}`}
              className="inline-flex items-center gap-1.5 text-white hover:text-[#ff6a28] font-semibold transition-colors"
            >
              <Phone className="w-3.5 h-3.5 text-[#ff6a28]" />
              <span>Call: {SITE_CONFIG.phoneShort}</span>
            </a>
            <a
              href={`mailto:${SITE_CONFIG.email}`}
              title={`Email Shree Ashirwad Packers at ${SITE_CONFIG.email}`}
              className="hidden sm:inline-flex items-center gap-1.5 text-slate-300 hover:text-white transition-colors"
            >
              <Mail className="w-3.5 h-3.5 text-[#ff6a28]" />
              <span>{SITE_CONFIG.email}</span>
            </a>
          </div>
          <div className="hidden md:flex items-center gap-2">
            <span className="px-2.5 py-0.5 rounded-full bg-white/10 text-amber-300 font-semibold text-xs">
              IBA Approved Bills
            </span>
            <span className="px-2.5 py-0.5 rounded-full bg-white/10 text-emerald-300 font-semibold text-xs">
              ISO 9001:2015 Certified
            </span>
            <span className="px-2.5 py-0.5 rounded-full bg-white/10 text-sky-300 font-semibold text-xs">
              100% GST Compliant
            </span>
          </div>
        </div>
      </div>

      {/* Main Sticky Header */}
      <header className="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 h-16 sm:h-[72px] flex items-center justify-between gap-4">
          {/* Brand Logo */}
          <Link
            href="/"
            title="Packers and Movers in Ranchi - Shree Ashirwad Packers and Movers"
            className="flex items-center gap-2.5 shrink-0"
          >
            <Image
              src="/assets/images/logo.png"
              alt={`${SITE_CONFIG.shortName} Logo`}
              title="Shree Ashirwad Packers and Movers Official Logo"
              width={44}
              height={44}
              priority
              className="rounded-md object-contain"
            />
            <div className="leading-tight">
              <span className="block font-extrabold text-[#0f223d] text-base sm:text-lg tracking-tight">
                {SITE_CONFIG.shortName}
              </span>
              <span className="block text-[11px] font-semibold text-[#ff6a28] uppercase tracking-wider">
                {SITE_CONFIG.tagline}
              </span>
            </div>
          </Link>

          {/* Desktop Navigation */}
          <nav aria-label="Main Navigation" className="hidden lg:flex items-center gap-1">
            <Link
              href="/"
              title="Packers and Movers in Ranchi - Home"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname === "/"
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              Home
            </Link>
            <Link
              href="/about"
              title="About Shree Ashirwad Packers and Movers"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname === "/about"
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              About
            </Link>

            {/* Services Dropdown */}
            <div className="relative group">
              <Link
                href="/residential-shifting"
                title="Relocation and Shifting Services in Ranchi & Jharkhand"
                className={`inline-flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                  isServiceActive
                    ? "text-[#ff6a28] bg-orange-50"
                    : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
                }`}
              >
                <span>Services</span>
                <ChevronDown className="w-4 h-4" />
              </Link>
              <div className="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-64 z-50">
                <ul className="bg-white rounded-xl shadow-xl border border-slate-200 py-2">
                  {CORE_SERVICES.map((svc) => (
                    <li key={svc.slug}>
                      <Link
                        href={`/${svc.slug}`}
                        title={`${svc.name} in Ranchi & Jharkhand - Shree Ashirwad Packers`}
                        className="block px-4 py-2 text-sm font-medium text-slate-700 hover:bg-orange-50 hover:text-[#ff6a28] transition-colors"
                      >
                        {svc.name}
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            </div>

            <Link
              href="/bike-transport-charges-calculator"
              title="Bike, Car & House Shifting Cost Calculators"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname.includes("calculator")
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              Calculators
            </Link>
            <Link
              href="/gallery"
              title="Photo Gallery of Moving Operations"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname === "/gallery"
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              Gallery
            </Link>
            <Link
              href="/contact"
              title="Contact Shree Ashirwad Packers and Movers Ranchi"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname === "/contact"
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              Contact
            </Link>
            <Link
              href="/blog"
              title="Moving Guides & Relocation Tips Blog"
              className={`px-3 py-2 rounded-lg text-sm font-semibold transition-colors ${
                pathname === "/blog"
                  ? "text-[#ff6a28] bg-orange-50"
                  : "text-slate-700 hover:text-[#0f223d] hover:bg-slate-100"
              }`}
            >
              Blog
            </Link>
          </nav>

          {/* Header Phone CTA */}
          <div className="hidden sm:flex items-center gap-2">
            <a
              href={`tel:${SITE_CONFIG.phoneRaw}`}
              title={`Call Shree Ashirwad Packers: ${SITE_CONFIG.phoneShort}`}
              className="inline-flex items-center gap-2 bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold text-sm px-4 py-2.5 rounded-full shadow-md transition-all"
            >
              <Phone className="w-4 h-4" />
              <span>{SITE_CONFIG.phoneShort}</span>
            </a>
          </div>

          {/* Mobile Menu Button */}
          <button
            type="button"
            onClick={() => setMobileOpen(!mobileOpen)}
            aria-label="Toggle navigation menu"
            aria-expanded={mobileOpen}
            className="lg:hidden p-2 rounded-lg text-[#0f223d] hover:bg-slate-100"
          >
            {mobileOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
          </button>
        </div>

        {/* Mobile Drawer */}
        {mobileOpen && (
          <div className="lg:hidden bg-white border-t border-slate-200 px-4 py-4 shadow-lg">
            <ul className="space-y-1">
              <li>
                <Link
                  href="/"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Home
                </Link>
              </li>
              <li>
                <Link
                  href="/about"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  About Us
                </Link>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => setServicesOpen(!servicesOpen)}
                  className="w-full flex items-center justify-between px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  <span>Services (9)</span>
                  <ChevronDown
                    className={`w-4 h-4 transition-transform ${
                      servicesOpen ? "rotate-180" : ""
                    }`}
                  />
                </button>
                {servicesOpen && (
                  <ul className="pl-4 mt-1 space-y-1 border-l-2 border-orange-200 ml-3">
                    {CORE_SERVICES.map((svc) => (
                      <li key={svc.slug}>
                        <Link
                          href={`/${svc.slug}`}
                          onClick={() => setMobileOpen(false)}
                          className="block px-3 py-2 text-sm font-medium text-slate-700 hover:text-[#ff6a28]"
                        >
                          {svc.name}
                        </Link>
                      </li>
                    ))}
                  </ul>
                )}
              </li>
              <li>
                <Link
                  href="/bike-transport-charges-calculator"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Bike Transport Calculator
                </Link>
              </li>
              <li>
                <Link
                  href="/packers-and-movers-cost-calculator"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Moving Cost Calculator
                </Link>
              </li>
              <li>
                <Link
                  href="/gallery"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Gallery
                </Link>
              </li>
              <li>
                <Link
                  href="/contact"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Contact Us
                </Link>
              </li>
              <li>
                <Link
                  href="/blog"
                  onClick={() => setMobileOpen(false)}
                  className="block px-3 py-2.5 rounded-lg font-semibold text-slate-800 hover:bg-slate-100"
                >
                  Blog &amp; Guides
                </Link>
              </li>
            </ul>
          </div>
        )}
      </header>
    </>
  );
}
