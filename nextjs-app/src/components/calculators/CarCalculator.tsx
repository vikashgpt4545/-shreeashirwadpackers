"use client";

import React, { useState } from "react";
import { Phone, MessageCircle, Calculator } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

export function CarCalculator() {
  const [cType, setCType] = useState("sedan");
  const [carrier, setCarrier] = useState("enclosed");
  const [delivery, setDelivery] = useState("d2d");
  const [dist, setDist] = useState(500);
  const [result, setResult] = useState<{
    load: number;
    freight: number;
    inspect: number;
    delivery: number;
    minTotal: number;
    maxTotal: number;
  } | null>(null);

  function calculate(e: React.FormEvent) {
    e.preventDefault();
    let baseLoad = 1200;
    let baseFreight = 4800;
    const baseInspect = 500;
    let baseDelivery = 1200;

    if (cType === "hatchback") {
      baseLoad = 1000;
      baseFreight = 4200;
      baseDelivery = 1000;
    } else if (cType === "sedan") {
      baseLoad = 1200;
      baseFreight = 4800;
      baseDelivery = 1200;
    } else if (cType === "compact_suv") {
      baseLoad = 1400;
      baseFreight = 5400;
      baseDelivery = 1400;
    } else if (cType === "full_suv") {
      baseLoad = 1800;
      baseFreight = 6500;
      baseDelivery = 1600;
    } else if (cType === "luxury") {
      baseLoad = 2500;
      baseFreight = 8500;
      baseDelivery = 2200;
    }

    if (carrier === "enclosed") {
      baseFreight = Math.round(baseFreight * 1.45);
      baseLoad = Math.round(baseLoad * 1.3);
    }

    if (delivery === "t2d") baseDelivery = Math.round(baseDelivery * 0.6);
    else if (delivery === "t2t") baseDelivery = 0;

    if (dist <= 200) baseFreight += dist * 18;
    else if (dist <= 600) baseFreight += Math.round(dist * 14.5);
    else if (dist <= 1400) baseFreight += Math.round(dist * 11.2);
    else baseFreight += Math.round(dist * 9.5);

    const minTotal = baseLoad + baseFreight + baseInspect + baseDelivery;
    const maxTotal = Math.round(minTotal * 1.18);

    setResult({
      load: baseLoad,
      freight: baseFreight,
      inspect: baseInspect,
      delivery: baseDelivery,
      minTotal,
      maxTotal,
    });
  }

  return (
    <div className="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 mb-10">
      <div className="flex items-center justify-center gap-2 mb-6">
        <Calculator className="w-6 h-6 text-[#ff6a28]" />
        <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
          Instant Car Transport Cost Calculator
        </h2>
      </div>

      <form onSubmit={calculate} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
          <div>
            <label
              htmlFor="ctcCarType"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Car Segment
            </label>
            <select
              id="ctcCarType"
              value={cType}
              onChange={(e) => setCType(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="hatchback">Hatchback (Swift, i20, Alto)</option>
              <option value="sedan">Sedan (City, Dzire, Verna)</option>
              <option value="compact_suv">
                Compact SUV (Nexon, Creta, Brezza)
              </option>
              <option value="full_suv">
                Full SUV / MUV (Innova, Fortuner, XUV700)
              </option>
              <option value="luxury">Luxury Car (BMW, Mercedes, Audi)</option>
            </select>
          </div>
          <div>
            <label
              htmlFor="ctcCarrierType"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Carrier Type
            </label>
            <select
              id="ctcCarrierType"
              value={carrier}
              onChange={(e) => setCarrier(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="open">Open Multi-Car Trailer (Economy)</option>
              <option value="enclosed">
                Hydraulic Enclosed Container (Weather-Proof)
              </option>
            </select>
          </div>
          <div>
            <label
              htmlFor="ctcDelivery"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Pickup &amp; Delivery Mode
            </label>
            <select
              id="ctcDelivery"
              value={delivery}
              onChange={(e) => setDelivery(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="d2d">Doorstep Pickup &amp; Delivery</option>
              <option value="t2d">Terminal Drop &rarr; Doorstep Delivery</option>
              <option value="t2t">Terminal to Terminal</option>
            </select>
          </div>
        </div>

        <div className="bg-slate-50 border border-slate-200 rounded-xl p-5">
          <div className="flex items-center justify-between mb-2">
            <label
              htmlFor="ctcDistance"
              className="font-bold text-[#0f223d] text-sm sm:text-base"
            >
              Transit Distance (Kilometers)
            </label>
            <span className="text-xl font-extrabold text-[#ff6a28]">
              {dist} km
            </span>
          </div>
          <input
            id="ctcDistance"
            type="range"
            min={100}
            max={2500}
            value={dist}
            onChange={(e) => setDist(Number(e.target.value))}
            className="w-full accent-[#ff6a28] cursor-pointer"
          />
        </div>

        <div className="text-center">
          <button
            type="submit"
            className="bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold text-base px-10 py-3.5 rounded-full shadow-lg cursor-pointer"
          >
            Estimate Car Carrier Cost
          </button>
        </div>
      </form>

      {result && (
        <div className="mt-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 border-2 border-emerald-300 p-6">
          <div className="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-emerald-200">
            <h3 className="text-lg font-extrabold text-emerald-900">
              Estimated Car Transport Charges
            </h3>
            <div className="text-2xl sm:text-3xl font-extrabold text-emerald-700">
              ₹{result.minTotal.toLocaleString("en-IN")} &ndash; ₹
              {result.maxTotal.toLocaleString("en-IN")}
            </div>
          </div>
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5 text-center">
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">
                Hydraulic Loading
              </span>
              <strong>₹{result.load.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">
                Carrier Freight
              </span>
              <strong>₹{result.freight.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">
                Pre-Move Inspection
              </span>
              <strong>₹{result.inspect.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">
                Doorstep Delivery
              </span>
              <strong>₹{result.delivery.toLocaleString("en-IN")}</strong>
            </div>
          </div>
          <div className="flex flex-wrap items-center justify-center gap-3">
            <a
              href={SITE_CONFIG.whatsappLink}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 bg-[#16a34a] text-white font-bold px-6 py-3 rounded-full text-sm"
            >
              <MessageCircle className="w-4 h-4" />
              <span>Lock Quote on WhatsApp</span>
            </a>
            <a
              href={`tel:${SITE_CONFIG.phoneRaw}`}
              className="inline-flex items-center gap-2 bg-white border-2 border-[#ea580c] text-[#ea580c] font-bold px-6 py-3 rounded-full text-sm"
            >
              <Phone className="w-4 h-4" />
              <span>Call: {SITE_CONFIG.phone}</span>
            </a>
          </div>
        </div>
      )}
    </div>
  );
}
