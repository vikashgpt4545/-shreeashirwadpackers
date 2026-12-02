"use client";

import React, { useState } from "react";
import { Phone, MessageCircle, Calculator } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

export function MovingCostCalculator() {
  const [homeSize, setHomeSize] = useState("2bhk");
  const [packingType, setPackingType] = useState("standard");
  const [floor, setFloor] = useState("lift");
  const [dist, setDist] = useState(25);
  const [result, setResult] = useState<{
    pack: number;
    labor: number;
    freight: number;
    unload: number;
    minTotal: number;
    maxTotal: number;
  } | null>(null);

  function calculate(e: React.FormEvent) {
    e.preventDefault();
    let basePack = 2400;
    let baseLabor = 2400;
    let baseFreight = 2200;
    let baseUnload = 1800;

    if (homeSize === "1rk") {
      basePack = 1000;
      baseLabor = 1200;
      baseFreight = 1200;
      baseUnload = 900;
    } else if (homeSize === "1bhk") {
      basePack = 1400;
      baseLabor = 1600;
      baseFreight = 1600;
      baseUnload = 1200;
    } else if (homeSize === "2bhk") {
      basePack = 2400;
      baseLabor = 2400;
      baseFreight = 2200;
      baseUnload = 1800;
    } else if (homeSize === "3bhk") {
      basePack = 3800;
      baseLabor = 3600;
      baseFreight = 3200;
      baseUnload = 2800;
    } else if (homeSize === "4bhk") {
      basePack = 5500;
      baseLabor = 5200;
      baseFreight = 4800;
      baseUnload = 4200;
    } else if (homeSize === "bike") {
      basePack = 1200;
      baseLabor = 600;
      baseFreight = 1800;
      baseUnload = 500;
    } else if (homeSize === "car") {
      basePack = 800;
      baseLabor = 600;
      baseFreight = 5000;
      baseUnload = 600;
    }

    if (packingType === "premium") basePack = Math.round(basePack * 1.4);
    else if (packingType === "economy") basePack = Math.round(basePack * 0.7);

    if (floor === "stair13") {
      baseLabor = Math.round(baseLabor * 1.25);
      baseUnload = Math.round(baseUnload * 1.2);
    } else if (floor === "stair4plus") {
      baseLabor = Math.round(baseLabor * 1.5);
      baseUnload = Math.round(baseUnload * 1.4);
    }

    if (dist <= 30) baseFreight += dist * 25;
    else if (dist <= 300) baseFreight += Math.round(dist * 28);
    else if (dist <= 800) baseFreight += Math.round(dist * 24);
    else baseFreight += Math.round(dist * 20);

    const minTotal = basePack + baseLabor + baseFreight + baseUnload;
    const maxTotal = Math.round(minTotal * 1.22);

    setResult({
      pack: basePack,
      labor: baseLabor,
      freight: baseFreight,
      unload: baseUnload,
      minTotal,
      maxTotal,
    });
  }

  return (
    <div className="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 mb-10">
      <div className="flex items-center justify-center gap-2 mb-6">
        <Calculator className="w-6 h-6 text-[#ff6a28]" />
        <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
          Instant House Shifting Cost Calculator
        </h2>
      </div>

      <form onSubmit={calculate} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
          <div>
            <label
              htmlFor="pmcHomeSize"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Property / Load Size
            </label>
            <select
              id="pmcHomeSize"
              value={homeSize}
              onChange={(e) => setHomeSize(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="1rk">1 RK / Studio / Few Items</option>
              <option value="1bhk">1 BHK Apartment</option>
              <option value="2bhk">2 BHK Standard Family Home</option>
              <option value="3bhk">3 BHK Large Home / Flat</option>
              <option value="4bhk">4 BHK / Duplex Villa</option>
              <option value="bike">Two-Wheeler / Bike Only</option>
              <option value="car">Car Transport Only</option>
            </select>
          </div>
          <div>
            <label
              htmlFor="pmcPackingType"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Packing Tier
            </label>
            <select
              id="pmcPackingType"
              value={packingType}
              onChange={(e) => setPackingType(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="standard">Standard 3-Layer Packing</option>
              <option value="premium">
                Premium 5-Layer + Wooden Crating
              </option>
              <option value="economy">Economy Cartons &amp; Wrap</option>
            </select>
          </div>
          <div>
            <label
              htmlFor="pmcFloor"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Floor &amp; Lift Access
            </label>
            <select
              id="pmcFloor"
              value={floor}
              onChange={(e) => setFloor(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium"
            >
              <option value="lift">Ground Floor / Service Lift Available</option>
              <option value="stair13">Stairs Only (1st – 3rd Floor)</option>
              <option value="stair4plus">Stairs Only (4th Floor+)</option>
            </select>
          </div>
        </div>

        <div className="bg-slate-50 border border-slate-200 rounded-xl p-5">
          <div className="flex items-center justify-between mb-2">
            <label
              htmlFor="pmcDistance"
              className="font-bold text-[#0f223d] text-sm sm:text-base"
            >
              Moving Distance (Kilometers)
            </label>
            <span className="text-xl font-extrabold text-[#ff6a28]">
              {dist} km
            </span>
          </div>
          <input
            id="pmcDistance"
            type="range"
            min={5}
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
            Calculate Shifting Charges
          </button>
        </div>
      </form>

      {result && (
        <div className="mt-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 border-2 border-emerald-300 p-6">
          <div className="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-emerald-200">
            <h3 className="text-lg font-extrabold text-emerald-900">
              Estimated Shifting Charges
            </h3>
            <div className="text-2xl sm:text-3xl font-extrabold text-emerald-700">
              ₹{result.minTotal.toLocaleString("en-IN")} &ndash; ₹
              {result.maxTotal.toLocaleString("en-IN")}
            </div>
          </div>
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5 text-center">
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">Packing</span>
              <strong>₹{result.pack.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">Loading</span>
              <strong>₹{result.labor.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">Transport</span>
              <strong>₹{result.freight.toLocaleString("en-IN")}</strong>
            </div>
            <div className="bg-white rounded-xl p-3 border border-emerald-100">
              <span className="block text-xs text-slate-500">Unloading</span>
              <strong>₹{result.unload.toLocaleString("en-IN")}</strong>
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
              <span>Get Binding WhatsApp Quote</span>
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
