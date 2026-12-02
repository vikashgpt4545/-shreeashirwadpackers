import React from "react";
import Link from "next/link";
import { Phone, MessageCircle, Home } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

export default function NotFound() {
  return (
    <main className="py-20 px-4 bg-slate-50 flex items-center justify-center min-h-[55vh]">
      <div className="max-w-xl w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-8 sm:p-10 text-center">
        <div className="text-5xl font-extrabold text-[#ff6a28] mb-2">404</div>
        <h1 className="text-2xl sm:text-3xl font-extrabold text-[#0f223d] mb-3">
          Page Not Found
        </h1>
        <p className="text-slate-600 text-sm sm:text-base mb-8 leading-relaxed">
          The relocation page you requested may have moved. Explore our Ranchi
          &amp; Jharkhand shifting services or call us directly for an instant
          quote.
        </p>
        <div className="flex flex-wrap items-center justify-center gap-3">
          <Link
            href="/"
            className="inline-flex items-center gap-2 bg-[#0f223d] text-white font-bold px-5 py-3 rounded-xl text-sm hover:bg-[#1a365d]"
          >
            <Home className="w-4 h-4" />
            <span>Back to Home</span>
          </Link>
          <a
            href={`tel:${SITE_CONFIG.phoneRaw}`}
            className="inline-flex items-center gap-2 bg-[#ff6a28] text-white font-bold px-5 py-3 rounded-xl text-sm hover:bg-[#ea580c]"
          >
            <Phone className="w-4 h-4" />
            <span>Call {SITE_CONFIG.phoneShort}</span>
          </a>
          <a
            href={SITE_CONFIG.whatsappLink}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 bg-[#16a34a] text-white font-bold px-5 py-3 rounded-xl text-sm hover:bg-[#15803d]"
          >
            <MessageCircle className="w-4 h-4" />
            <span>WhatsApp Quote</span>
          </a>
        </div>
      </div>
    </main>
  );
}
