"use client";

import React, { useMemo, useState } from "react";
import { Phone, MessageCircle, Calculator, ShieldCheck, Truck } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

const CAR_ROUTE_PRESETS = [
  { label: "Ranchi → Kolkata", km: 410 },
  { label: "Ranchi → Patna", km: 330 },
  { label: "Ranchi → Delhi", km: 1250 },
  { label: "Ranchi → Hyderabad", km: 1250 },
  { label: "Ranchi → Pune", km: 1580 },
  { label: "Ranchi → Bangalore", km: 1750 },
] as const;

function computeCarQuote(
  cType: string,
  carrier: string,
  delivery: string,
  dist: number,
  includeInsurance: boolean
) {
  let baseLoad = 1200;
  let baseFreight = 4800;
  const baseInspect = 500;
  let baseDelivery = 1200;
  let defaultIdv = 700000;

  if (cType === "hatchback") {
    baseLoad = 1000;
    baseFreight = 4200;
    baseDelivery = 1000;
    defaultIdv = 550000;
  } else if (cType === "sedan") {
    baseLoad = 1200;
    baseFreight = 4800;
    baseDelivery = 1200;
    defaultIdv = 850000;
  } else if (cType === "compact_suv") {
    baseLoad = 1400;
    baseFreight = 5400;
    baseDelivery = 1400;
    defaultIdv = 1100000;
  } else if (cType === "full_suv") {
    baseLoad = 1800;
    baseFreight = 6500;
    baseDelivery = 1600;
    defaultIdv = 1800000;
  } else if (cType === "luxury") {
    baseLoad = 2500;
    baseFreight = 8500;
    baseDelivery = 2200;
    defaultIdv = 3500000;
  }

  if (carrier === "enclosed") {
    baseFreight = Math.round(baseFreight * 1.35);
    baseLoad = Math.round(baseLoad * 1.25);
  }

  if (delivery === "t2d") baseDelivery = Math.round(baseDelivery * 0.6);
  else if (delivery === "t2t") baseDelivery = 0;

  if (dist <= 200) baseFreight += dist * 18;
  else if (dist <= 600) baseFreight += Math.round(dist * 14.5);
  else if (dist <= 1400) baseFreight += Math.round(dist * 11.2);
  else baseFreight += Math.round(dist * 9.5);

  const insuranceFee = includeInsurance ? Math.round(defaultIdv * 0.015) : 0;
  const minTotal =
    baseLoad + baseFreight + baseInspect + baseDelivery + insuranceFee;
  const maxTotal = Math.round(minTotal * 1.18);

  return {
    load: baseLoad,
    freight: baseFreight,
    inspect: baseInspect,
    delivery: baseDelivery,
    insuranceFee,
    minTotal,
    maxTotal,
  };
}

export function CarCalculator() {
  const [cType, setCType] = useState("sedan");
  const [carrier, setCarrier] = useState("enclosed");
  const [delivery, setDelivery] = useState("d2d");
  const [dist, setDist] = useState(1250);
  const [includeInsurance, setIncludeInsurance] = useState(false);

  const result = useMemo(
    () => computeCarQuote(cType, carrier, delivery, dist, includeInsurance),
    [cType, carrier, delivery, dist, includeInsurance]
  );

  const openAlt = useMemo(
    () => computeCarQuote(cType, "open", delivery, dist, includeInsurance),
    [cType, delivery, dist, includeInsurance]
  );
  const enclosedAlt = useMemo(
    () => computeCarQuote(cType, "enclosed", delivery, dist, includeInsurance),
    [cType, delivery, dist, includeInsurance]
  );

  const waMessage = `https://wa.me/919835565233?text=${encodeURIComponent(
    `Hi Shree Ashirwad Packers, I calculated a car transport quote (${cType}, ${carrier} carrier, ${dist} km${
      includeInsurance ? ", with transit insurance" : ""
    }): ₹${result.minTotal.toLocaleString("en-IN")} - ₹${result.maxTotal.toLocaleString(
      "en-IN"
    )}. Please share an official written quote.`
  )}`;

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    const el = document.getElementById("ctcEstimateBox");
    if (el) el.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }

  return (
    <div className="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 mb-10">
      <div className="flex flex-col sm:flex-row items-center justify-between gap-3 mb-6">
        <div className="flex items-center gap-2">
          <Calculator className="w-6 h-6 text-[#ff6a28]" />
          <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
            Instant Car Transport Cost Calculator
          </h2>
        </div>
        <span className="text-xs font-bold px-3 py-1 rounded-full bg-orange-50 text-[#ea580c] border border-orange-200">
          Open Trailer vs Enclosed Carrier
        </span>
      </div>

      {/* Popular Route Presets */}
      <div className="mb-5">
        <span className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
          Popular Car Carrier Routes:
        </span>
        <div className="flex flex-wrap gap-2">
          {CAR_ROUTE_PRESETS.map((r) => (
            <button
              key={r.label}
              type="button"
              onClick={() => setDist(r.km)}
              className={`px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer ${
                dist === r.km
                  ? "bg-[#0f223d] text-white border-[#0f223d]"
                  : "bg-slate-50 text-slate-700 border-slate-200 hover:border-[#ff6a28]"
              }`}
            >
              {r.label} ({r.km} km)
            </button>
          ))}
        </div>
      </div>

      <form onSubmit={handleSubmit} className="space-y-6">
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
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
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
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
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
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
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
          <div className="flex justify-between text-xs text-slate-500 mt-1">
            <span>100 km</span>
            <span>600 km</span>
            <span>1,400 km</span>
            <span>2,500 km</span>
          </div>
          <label className="mt-4 inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 cursor-pointer">
            <input
              type="checkbox"
              checked={includeInsurance}
              onChange={(e) => setIncludeInsurance(e.target.checked)}
              className="w-4 h-4 accent-[#ff6a28]"
            />
            <span>
              Include Optional All-Risk Transit Insurance (~1.5% of car IDV)
            </span>
          </label>
        </div>

        <div className="text-center">
          <button
            type="submit"
            className="bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold text-base px-10 py-3.5 rounded-full shadow-lg cursor-pointer"
          >
            Calculate Car Carrier Cost
          </button>
        </div>
      </form>

      <div
        id="ctcEstimateBox"
        className="mt-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 border-2 border-emerald-300 p-6"
      >
        <div className="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-emerald-200">
          <h3 className="text-lg font-extrabold text-emerald-900">
            Estimated Car Transport Charges ({dist} km)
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
              {includeInsurance ? "Delivery + Insurance" : "Doorstep Delivery"}
            </span>
            <strong>
              ₹{(result.delivery + result.insuranceFee).toLocaleString("en-IN")}
            </strong>
          </div>
        </div>

        {/* Side-by-side Open vs Enclosed Comparison */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
          <div
            className={`bg-white rounded-xl p-4 border ${
              carrier === "open"
                ? "border-2 border-emerald-400"
                : "border-slate-200"
            }`}
          >
            <div className="flex items-center gap-2 font-extrabold text-[#0f223d] text-sm mb-1">
              <Truck className="w-4 h-4 text-[#ff6a28]" />
              <span>Open Multi-Car Trailer (Economy)</span>
            </div>
            <div className="text-lg font-extrabold text-emerald-700">
              ₹{openAlt.minTotal.toLocaleString("en-IN")} &ndash; ₹
              {openAlt.maxTotal.toLocaleString("en-IN")}
            </div>
            <p className="text-xs text-slate-600 mt-1">
              Best value (~₹8–₹15/km long-haul) with wheel-chock locks &amp;
              25-point inspection report.
            </p>
          </div>
          <div
            className={`bg-white rounded-xl p-4 border ${
              carrier === "enclosed"
                ? "border-2 border-emerald-400"
                : "border-slate-200"
            }`}
          >
            <div className="flex items-center gap-2 font-extrabold text-[#0f223d] text-sm mb-1">
              <ShieldCheck className="w-4 h-4 text-emerald-600" />
              <span>Enclosed Hydraulic Container</span>
            </div>
            <div className="text-lg font-extrabold text-emerald-700">
              ₹{enclosedAlt.minTotal.toLocaleString("en-IN")} &ndash; ₹
              {enclosedAlt.maxTotal.toLocaleString("en-IN")}
            </div>
            <p className="text-xs text-slate-600 mt-1">
              100% weather, rain &amp; dust protected container; recommended for
              new sedans, SUVs &amp; luxury cars.
            </p>
          </div>
        </div>

        <p className="text-xs text-emerald-800 text-center mb-4">
          *Optional comprehensive transit insurance (1.5%–3% of IDV) and 18%
          GST billed transparently as per actuals. Includes odometer &amp; scratch
          condition sheet.
        </p>

        <div className="flex flex-wrap items-center justify-center gap-3">
          <a
            href={waMessage}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-2 bg-[#16a34a] hover:bg-[#15803d] text-white font-bold px-6 py-3 rounded-full text-sm transition-colors"
          >
            <MessageCircle className="w-4 h-4" />
            <span>Lock Quote on WhatsApp</span>
          </a>
          <a
            href={`tel:${SITE_CONFIG.phoneRaw}`}
            className="inline-flex items-center gap-2 bg-white border-2 border-[#ea580c] text-[#ea580c] hover:bg-orange-50 font-bold px-6 py-3 rounded-full text-sm transition-colors"
          >
            <Phone className="w-4 h-4" />
            <span>Call: {SITE_CONFIG.phone}</span>
          </a>
        </div>
      </div>
    </div>
  );
}
