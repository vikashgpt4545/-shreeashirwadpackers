import React from "react";
import Link from "next/link";
import Image from "next/image";
import { Phone, Mail, MapPin, MessageCircle } from "lucide-react";
import {
  SITE_CONFIG,
  CORE_SERVICES,
  JHARKHAND_CITIES,
} from "@/data/site-config";

export function Footer() {
  return (
    <>
      <footer className="bg-[#0b1b33] text-slate-300 pt-14 pb-24 lg:pb-10 border-t border-white/10">
        <div className="max-w-7xl mx-auto px-4">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
            {/* Col 1: Brand */}
            <div>
              <Link
                href="/"
                title="Packers and Movers in Ranchi - Shree Ashirwad Packers and Movers"
                className="flex items-center gap-3 mb-4"
              >
                <Image
                  src="/assets/images/logo.png"
                  alt={`${SITE_CONFIG.shortName} Logo`}
                  title="Shree Ashirwad Packers and Movers Official Emblem"
                  width={46}
                  height={46}
                  className="rounded-md bg-white p-0.5"
                />
                <div>
                  <span className="block font-extrabold text-white text-lg">
                    {SITE_CONFIG.shortName}
                  </span>
                  <span className="block text-xs text-amber-400 font-semibold">
                    IBA Approved &bull; ISO 9001:2015
                  </span>
                </div>
              </Link>
              <p className="text-sm leading-relaxed text-slate-300 mb-5">
                Leading government-registered packers and movers in Ranchi and
                across all 24 districts of Jharkhand since 2009. Transparent
                household shifting, office relocation, and enclosed car &amp;
                bike transport.
              </p>
              <div className="flex flex-wrap gap-2 mb-4">
                <a
                  href={SITE_CONFIG.ranchiHQ.gbpUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  title="View Shree Ashirwad Packers 4.9 Star Google Business Profile Reviews"
                  className="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-amber-300 text-xs font-bold px-3 py-2 rounded-lg transition-colors"
                >
                  ★ 4.9 Google Rating (703+ Reviews)
                </a>
              </div>
              <div className="flex flex-wrap gap-2 text-xs font-semibold">
                {[
                  { label: "Facebook", href: SITE_CONFIG.social.facebook },
                  { label: "Instagram", href: SITE_CONFIG.social.instagram },
                  { label: "YouTube", href: SITE_CONFIG.social.youtube },
                  { label: "X / Twitter", href: SITE_CONFIG.social.twitter },
                  { label: "Pinterest", href: SITE_CONFIG.social.pinterest },
                ].map((soc) => (
                  <a
                    key={soc.label}
                    href={soc.href}
                    target="_blank"
                    rel="noopener noreferrer"
                    title={`Follow Shree Ashirwad Packers on ${soc.label}`}
                    className="px-2.5 py-1 rounded-md bg-white/5 hover:bg-[#ff6a28] text-slate-300 hover:text-white border border-white/10 transition-colors"
                  >
                    {soc.label}
                  </a>
                ))}
              </div>
            </div>

            {/* Col 2: Verified Physical Offices */}
            <div>
              <h3 className="text-white font-bold text-base mb-4">
                Verified Physical Offices
              </h3>
              <div className="space-y-4 text-sm">
                <div className="flex items-start gap-2.5">
                  <MapPin className="w-4 h-4 text-[#ff6a28] shrink-0 mt-1" />
                  <div>
                    <strong className="text-white block">
                      Ranchi Headquarters:
                    </strong>
                    <span>{SITE_CONFIG.ranchiHQ.fullAddress}</span>
                    <div className="mt-1">
                      <a
                        href={SITE_CONFIG.ranchiHQ.directionsUrl}
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Get Google Maps Directions to Shree Ashirwad Packers Ranchi HQ"
                        className="text-amber-400 text-xs font-semibold hover:underline"
                      >
                        Directions to Ranchi HQ &rarr;
                      </a>
                    </div>
                  </div>
                </div>
                <div className="flex items-start gap-2.5">
                  <MapPin className="w-4 h-4 text-[#ff6a28] shrink-0 mt-1" />
                  <div>
                    <strong className="text-white block">Bokaro Branch:</strong>
                    <span>{SITE_CONFIG.bokaroBranch.fullAddress}</span>
                    <div className="mt-1">
                      <a
                        href={SITE_CONFIG.bokaroBranch.directionsUrl}
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Get Google Maps Directions to Shree Ashirwad Packers Bokaro Branch"
                        className="text-amber-400 text-xs font-semibold hover:underline"
                      >
                        Directions to Bokaro Branch &rarr;
                      </a>
                    </div>
                  </div>
                </div>
                <div className="flex items-center gap-2.5">
                  <Phone className="w-4 h-4 text-[#ff6a28] shrink-0" />
                  <a
                    href={`tel:${SITE_CONFIG.phoneRaw}`}
                    title={`Call Shree Ashirwad Packers Helpline: ${SITE_CONFIG.phone}`}
                    className="text-white font-semibold hover:text-[#ff6a28]"
                  >
                    {SITE_CONFIG.phone}
                  </a>
                </div>
                <div className="flex items-center gap-2.5">
                  <Mail className="w-4 h-4 text-[#ff6a28] shrink-0" />
                  <a
                    href={`mailto:${SITE_CONFIG.email}`}
                    title={`Email Shree Ashirwad Packers at ${SITE_CONFIG.email}`}
                    className="text-slate-200 hover:text-white"
                  >
                    {SITE_CONFIG.email}
                  </a>
                </div>
              </div>
            </div>

            {/* Col 3: Quick Links */}
            <div>
              <h3 className="text-white font-bold text-base mb-4">
                Quick Links
              </h3>
              <ul className="space-y-2 text-sm">
                {[
                  { label: "Home", href: "/" },
                  { label: "About Us", href: "/about" },
                  {
                    label: "Bike Transport Calculator",
                    href: "/bike-transport-charges-calculator",
                  },
                  {
                    label: "Moving Cost Calculator",
                    href: "/packers-and-movers-cost-calculator",
                  },
                  {
                    label: "Car Transport Calculator",
                    href: "/car-transportation-cost-calculator",
                  },
                  {
                    label: "Charges Per KM Rate Card",
                    href: "/packers-and-movers-charges-per-km",
                  },
                  { label: "Track Consignment", href: "/track-consignment" },
                  {
                    label: "IBA Approved Movers Ranchi",
                    href: "/iba-approved-packers-and-movers-in-ranchi",
                  },
                  {
                    label: "Tempo Service in Ranchi",
                    href: "/tempo-service-in-ranchi",
                  },
                  {
                    label: "Defence & Army Relocation",
                    href: "/defence-and-army-cantt-relocation-ranchi",
                  },
                  {
                    label: "How to Calculate Charges",
                    href: "/how-to-calculate-packers-and-movers-charges",
                  },
                  { label: "Gallery", href: "/gallery" },
                  { label: "Pay Online", href: "/pay-online" },
                  { label: "Contact Us", href: "/contact" },
                  {
                    label: "Jharkhand Network",
                    href: "/jharkhand-service-areas",
                  },
                ].map((item) => (
                  <li key={item.href}>
                    <Link
                      href={item.href}
                      title={`${item.label} - Shree Ashirwad Packers and Movers`}
                      className="hover:text-[#ff6a28] transition-colors"
                    >
                      {item.label}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>

            {/* Col 4: 9 Core Services */}
            <div>
              <h3 className="text-white font-bold text-base mb-4">
                Our Services
              </h3>
              <ul className="space-y-2 text-sm">
                {CORE_SERVICES.map((svc) => (
                  <li key={svc.slug}>
                    <Link
                      href={`/${svc.slug}`}
                      title={`${svc.name} Services in Ranchi & Jharkhand`}
                      className="hover:text-[#ff6a28] transition-colors"
                    >
                      {svc.name}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* 24 Jharkhand Cities Grid */}
          <div className="py-8 border-b border-white/10">
            <h4 className="text-white font-bold text-sm uppercase tracking-wider mb-4 text-center">
              Serving All 24 Districts in Jharkhand
            </h4>
            <ul className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 text-xs">
              {JHARKHAND_CITIES.map((city) => (
                <li key={city.href}>
                  <Link
                    href={city.href}
                    title={`Packers and Movers in ${city.name}, Jharkhand`}
                    className="block py-1 text-slate-300 hover:text-amber-400 transition-colors"
                  >
                    Packers in {city.name}
                  </Link>
                </li>
              ))}
            </ul>
            <div className="text-center mt-4">
              <Link
                href="/jharkhand-service-areas"
                title="View All 24 Jharkhand Districts & Service Areas"
                className="text-amber-400 text-xs font-semibold hover:underline"
              >
                View All Jharkhand Service Areas &amp; Localities &rarr;
              </Link>
            </div>
          </div>

          {/* Copyright & Legal */}
          <div className="pt-6 text-center text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>
              &copy; {new Date().getFullYear()}{" "}
              <strong className="text-white">{SITE_CONFIG.businessName}</strong>
              . All Rights Reserved.
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Link
                href="/privacy-policy"
                title="Privacy Policy - Shree Ashirwad Packers"
                className="hover:text-white"
              >
                Privacy Policy
              </Link>
              <Link
                href="/terms-and-conditions"
                title="Terms and Conditions - Shree Ashirwad Packers"
                className="hover:text-white"
              >
                Terms &amp; Conditions
              </Link>
              <Link
                href="/refund-and-cancellation-policy"
                title="Refund and Cancellation Policy - Shree Ashirwad Packers"
                className="hover:text-white"
              >
                Refund Policy
              </Link>
              <Link
                href="/contact"
                title="Contact Shree Ashirwad Packers Ranchi"
                className="hover:text-white"
              >
                Contact Us
              </Link>
            </div>
          </div>
        </div>
      </footer>

      {/* Sticky Mobile Call & WhatsApp Action Bar */}
      <div
        aria-label="Quick Mobile Contacts"
        className="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-slate-200 shadow-2xl px-3 py-2"
      >
        <div className="grid grid-cols-2 gap-2.5">
          <a
            href={`tel:${SITE_CONFIG.phoneRaw}`}
            title={`Call Shree Ashirwad Packers Now: ${SITE_CONFIG.phone}`}
            className="flex items-center justify-center gap-2 bg-[#0f223d] text-white font-bold text-sm py-3 rounded-xl"
          >
            <Phone className="w-4 h-4 text-[#ff6a28]" />
            <span>Call Now</span>
          </a>
          <a
            href={SITE_CONFIG.whatsappLink}
            target="_blank"
            rel="nofollow noopener noreferrer"
            title="Chat on WhatsApp with Shree Ashirwad Packers"
            className="flex items-center justify-center gap-2 bg-[#16a34a] text-white font-bold text-sm py-3 rounded-xl"
          >
            <MessageCircle className="w-4 h-4" />
            <span>WhatsApp</span>
          </a>
        </div>
      </div>
    </>
  );
}
