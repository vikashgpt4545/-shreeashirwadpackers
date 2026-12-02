"use client";

import React, { useState } from "react";
import { ArrowRight, ShieldCheck, Clock } from "lucide-react";

export function QuoteForm() {
  const [submitting, setSubmitting] = useState(false);
  const [status, setStatus] = useState<{
    type: "idle" | "success" | "error";
    message: string;
  }>({ type: "idle", message: "" });

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const form = e.currentTarget;
    const formData = new FormData(form);
    const phone = String(formData.get("phone") || "").replace(/\D/g, "");

    if (phone.length < 10) {
      setStatus({
        type: "error",
        message: "Please enter a valid 10-digit mobile number.",
      });
      return;
    }

    setSubmitting(true);
    setStatus({ type: "idle", message: "" });

    try {
      const res = await fetch("/api/leads", {
        method: "POST",
        body: formData,
      });
      const data = await res.json();
      if (data?.success) {
        setStatus({ type: "success", message: data.message });
        form.reset();
        if (typeof window !== "undefined" && "gtag" in window) {
          const w = window as unknown as {
            gtag?: (...args: unknown[]) => void;
          };
          w.gtag?.("event", "generate_lead", {
            event_category: "quote_form",
            event_label: String(formData.get("service_type") || "Shifting"),
          });
        }
      } else {
        setStatus({
          type: "error",
          message:
            data?.message ||
            "Unable to submit request. Please call +91 9835565233.",
        });
      }
    } catch {
      setStatus({
        type: "error",
        message:
          "Network issue. For instant booking, please call +91 9835565233.",
      });
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-6 sm:p-7 text-slate-900">
      <div className="mb-5">
        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#ea580c] text-xs font-bold mb-2">
          <span className="w-2 h-2 rounded-full bg-[#ff6a28] animate-pulse" />
          <span>Instant Free Estimate</span>
        </div>
        <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
          Get a Free Moving Quote
        </h2>
        <p className="text-xs sm:text-sm text-slate-500 mt-0.5">
          Transparent pricing in 60 seconds &bull; Zero obligation
        </p>
      </div>

      {status.type !== "idle" && (
        <div
          role="alert"
          className={`mb-4 p-3 rounded-lg text-sm font-semibold ${
            status.type === "success"
              ? "bg-emerald-50 text-emerald-800 border border-emerald-200"
              : "bg-red-50 text-red-700 border border-red-200"
          }`}
        >
          {status.message}
        </div>
      )}

      <form onSubmit={handleSubmit} className="space-y-3.5">
        <input
          type="text"
          name="website_url_hp"
          tabIndex={-1}
          autoComplete="off"
          aria-hidden="true"
          className="hidden"
        />

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label
              htmlFor="leadName"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Full Name *
            </label>
            <input
              id="leadName"
              name="name"
              type="text"
              required
              autoComplete="name"
              placeholder="Your Name"
              className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            />
          </div>
          <div>
            <label
              htmlFor="leadPhone"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Phone Number *
            </label>
            <input
              id="leadPhone"
              name="phone"
              type="tel"
              required
              maxLength={10}
              pattern="[0-9]{10}"
              autoComplete="tel"
              placeholder="10-digit mobile"
              className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label
              htmlFor="leadFrom"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Moving From *
            </label>
            <input
              id="leadFrom"
              name="moving_from"
              type="text"
              required
              placeholder="Pickup City / Area"
              className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            />
          </div>
          <div>
            <label
              htmlFor="leadTo"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Moving To *
            </label>
            <input
              id="leadTo"
              name="moving_to"
              type="text"
              required
              placeholder="Drop Destination"
              className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label
              htmlFor="leadService"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Service Type
            </label>
            <select
              id="leadService"
              name="service_type"
              className="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            >
              <option value="Residential Shifting">Household Shifting</option>
              <option value="Business Shifting">Office Shifting</option>
              <option value="Vehicle Shifting">Car &amp; Bike Transport</option>
              <option value="Packing and Unpacking">Packing &amp; Unpacking</option>
              <option value="Warehouse Service">Warehouse &amp; Storage</option>
              <option value="Domestic Shifting">Domestic Intercity</option>
            </select>
          </div>
          <div>
            <label
              htmlFor="leadMessage"
              className="block text-xs font-bold text-slate-700 mb-1"
            >
              Shifting Details
            </label>
            <input
              id="leadMessage"
              name="message"
              type="text"
              placeholder="e.g. 1BHK, 2BHK, Bike"
              className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:border-[#ff6a28] focus:ring-2 focus:ring-orange-100 outline-none"
            />
          </div>
        </div>

        <button
          type="submit"
          disabled={submitting}
          className="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] disabled:opacity-60 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg transition-all cursor-pointer"
        >
          <span>{submitting ? "Sending Enquiry..." : "Calculate Moving Cost"}</span>
          <ArrowRight className="w-4 h-4" />
        </button>

        <div className="flex items-center justify-center gap-4 pt-1 text-[11px] font-semibold text-slate-500">
          <span className="inline-flex items-center gap-1">
            <ShieldCheck className="w-3.5 h-3.5 text-emerald-600" />
            100% Privacy Protected
          </span>
          <span className="inline-flex items-center gap-1">
            <Clock className="w-3.5 h-3.5 text-[#ff6a28]" />
            Callback in 15 Mins
          </span>
        </div>
      </form>
    </div>
  );
}
