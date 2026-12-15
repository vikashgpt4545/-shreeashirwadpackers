"use client";

import React, { useMemo, useState } from "react";
import { Phone, MessageCircle, Calculator, Train, Truck } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

const ROUTE_PRESETS = [
  { label: "Ranchi → Kolkata", km: 410 },
  { label: "Ranchi → Patna", km: 330 },
  { label: "Ranchi → Delhi", km: 1250 },
  { label: "Ranchi → Hyderabad", km: 1250 },
  { label: "Ranchi → Pune", km: 1580 },
  { label: "Ranchi → Bangalore", km: 1750 },
] as const;

export function BikeCalculator() {
  const [vType, setVType] = useState("commuter");
  const [pkg, setPkg] = useState("standard");
  const [pickup, setPickup] = useState("d2d");
  const [dist, setDist] = useState(410);
  const [includeInsurance, setIncludeInsurance] = useState(false);

  const result = useMemo(() => {
    let basePack = 900;
    let baseLabor = 500;
    let baseFreight = 1300;
    let baseDelivery = 500;
    let railwayWeightKg = 200;
    let defaultIdv = 85000;

    if (vType === "moped") {
      basePack = 750;
      baseLabor = 400;
      baseFreight = 1000;
      baseDelivery = 400;
      railwayWeightKg = 100;
      defaultIdv = 45000;
    } else if (vType === "scooter") {
      basePack = 800;
      baseLabor = 400;
      baseFreight = 1100;
      baseDelivery = 400;
      railwayWeightKg = 200;
      defaultIdv = 75000;
    } else if (vType === "commuter") {
      basePack = 900;
      baseLabor = 500;
      baseFreight = 1300;
      baseDelivery = 500;
      railwayWeightKg = 200;
      defaultIdv = 95000;
    } else if (vType === "cruiser") {
      basePack = 1400;
      baseLabor = 600;
      baseFreight = 1800;
      baseDelivery = 600;
      railwayWeightKg = 250;
      defaultIdv = 210000;
    } else if (vType === "superbike") {
      basePack = 2400;
      baseLabor = 800;
      baseFreight = 2600;
      baseDelivery = 800;
      railwayWeightKg = 250;
      defaultIdv = 380000;
    } else if (vType === "ev") {
      basePack = 1200;
      baseLabor = 500;
      baseFreight = 1500;
      baseDelivery = 500;
      railwayWeightKg = 200;
      defaultIdv = 120000;
    }

    if (pkg === "wooden") basePack = Math.round(basePack * 2.2);
    else if (pkg === "economy") basePack = Math.round(basePack * 0.7);

    if (pickup === "h2d") baseDelivery = Math.round(baseDelivery * 0.6);
    else if (pickup === "h2h") baseDelivery = 0;

    if (dist <= 100) baseFreight += dist * 12;
    else if (dist <= 500) baseFreight += Math.round(dist * 8.5);
    else if (dist <= 1200) baseFreight += Math.round(dist * 6.5);
    else baseFreight += Math.round(dist * 5.2);

    const insuranceFee = includeInsurance ? Math.round(defaultIdv * 0.015) : 0;
    const minTotal =
      basePack + baseLabor + baseFreight + baseDelivery + insuranceFee;
    const maxTotal = Math.round(minTotal * 1.18);

    // Indian Railways Parcel Calculation: Base Railway Freight (~₹0.85–₹1.20/100kg-km tier + 2% surcharge) + Station Packing/Porter (~₹900–₹1,400)
    const slabFactor = railwayWeightKg / 100;
    const railTicketFreight = Math.max(
      650,
      Math.round((420 + dist * 1.35) * slabFactor)
    );
    const railStationExtras = 950;
    const railMin = railTicketFreight + railStationExtras;
    const railMax = Math.round(railTicketFreight * 1.25 + 1450);

    return {
      pack: basePack,
      labor: baseLabor,
      freight: baseFreight,
      delivery: baseDelivery,
      insuranceFee,
      minTotal,
      maxTotal,
      railwayWeightKg,
      railTicketFreight,
      railMin,
      railMax,
    };
  }, [vType, pkg, pickup, dist, includeInsurance]);

  const waMessage = `https://wa.me/919835565233?text=${encodeURIComponent(
    `Hi Shree Ashirwad Packers, I calculated a bike transport quote (${vType}, ${dist} km, ${pkg} packing${
      includeInsurance ? ", with transit insurance" : ""
    }): ₹${result.minTotal.toLocaleString("en-IN")} - ₹${result.maxTotal.toLocaleString(
      "en-IN"
    )}. Please share a written quote.`
  )}`;

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    const el = document.getElementById("btcEstimateBox");
    if (el) el.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }

  return (
    <div className="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 mb-10">
      <div className="flex flex-col sm:flex-row items-center justify-between gap-3 mb-6">
        <div className="flex items-center gap-2">
          <Calculator className="w-6 h-6 text-[#ff6a28]" />
          <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
            Bike Transport &amp; Railway Parcel Charges Calculator
          </h2>
        </div>
        <span className="text-xs font-bold px-3 py-1 rounded-full bg-orange-50 text-[#ea580c] border border-orange-200">
          Live Road + Indian Railways Comparison
        </span>
      </div>

      {/* Popular Route Quick Presets */}
      <div className="mb-5">
        <span className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
          Popular Corridors (Click to Apply Distance):
        </span>
        <div className="flex flex-wrap gap-2">
          {ROUTE_PRESETS.map((r) => (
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
              htmlFor="btcVehicleType"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Motorcycle / Scooter Engine CC
            </label>
            <select
              id="btcVehicleType"
              value={vType}
              onChange={(e) => setVType(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
            >
              <option value="moped">
                Moped / Luna (Up to 60cc — Railway 100kg slab)
              </option>
              <option value="scooter">
                Scooter (Activa, Jupiter 110–125cc — Railway 200kg slab)
              </option>
              <option value="commuter">
                Commuter Bike (Splendor, Pulsar 100–250cc — 200kg slab)
              </option>
              <option value="cruiser">
                Cruiser / Bullet (Royal Enfield 350–500cc — 250kg slab)
              </option>
              <option value="superbike">
                Sports / Superbike (Duke 390, Ninja 400cc+ — 250kg slab)
              </option>
              <option value="ev">
                Electric Scooter (Ola S1, Ather, Chetak EV)
              </option>
            </select>
          </div>

          <div>
            <label
              htmlFor="btcPackaging"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Packaging Standard
            </label>
            <select
              id="btcPackaging"
              value={pkg}
              onChange={(e) => setPkg(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
            >
              <option value="standard">
                Standard (Foam + Bubble + Corrugated 3-Layer)
              </option>
              <option value="wooden">
                Premium + Custom Wooden Crate (Recommended 350cc+)
              </option>
              <option value="economy">
                Economy (Corrugated Sheet &amp; Stretch Wrap)
              </option>
            </select>
          </div>

          <div>
            <label
              htmlFor="btcPickup"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Pickup &amp; Delivery Mode
            </label>
            <select
              id="btcPickup"
              value={pickup}
              onChange={(e) => setPickup(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
            >
              <option value="d2d">Doorstep Pickup &amp; Doorstep Delivery</option>
              <option value="h2d">Drop at Hub &rarr; Doorstep Delivery</option>
              <option value="h2h">Hub to Hub Only (Self Pickup)</option>
            </select>
          </div>
        </div>

        <div className="bg-slate-50 border border-slate-200 rounded-xl p-5">
          <div className="flex flex-wrap items-center justify-between gap-2 mb-2">
            <label
              htmlFor="btcDistance"
              className="font-bold text-[#0f223d] text-sm sm:text-base"
            >
              Transit Distance (Kilometers)
            </label>
            <span className="text-xl font-extrabold text-[#ff6a28]">
              {dist} km
            </span>
          </div>
          <input
            id="btcDistance"
            type="range"
            min={20}
            max={2500}
            value={dist}
            onChange={(e) => setDist(Number(e.target.value))}
            className="w-full accent-[#ff6a28] cursor-pointer"
          />
          <div className="flex justify-between text-xs text-slate-500 mt-1">
            <span>20 km (Local)</span>
            <span>500 km</span>
            <span>1,200 km</span>
            <span>2,500 km (Pan-India)</span>
          </div>
          <label className="mt-4 inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 cursor-pointer">
            <input
              type="checkbox"
              checked={includeInsurance}
              onChange={(e) => setIncludeInsurance(e.target.checked)}
              className="w-4 h-4 accent-[#ff6a28]"
            />
            <span>
              Include Optional All-Risk Transit Insurance (~1.5% of declared
              bike value)
            </span>
          </label>
        </div>

        <div className="text-center">
          <button
            type="submit"
            className="bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold text-base px-10 py-3.5 rounded-full shadow-lg transition-all cursor-pointer"
          >
            Calculate Exact Bike Transport Charges
          </button>
        </div>
      </form>

      {/* Live Dual Comparison Output */}
      <div
        id="btcEstimateBox"
        className="mt-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 border-2 border-emerald-300 p-6"
      >
        <div className="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-emerald-200">
          <h3 className="text-lg font-extrabold text-emerald-900">
            Door-to-Door Bike Carrier Estimate ({dist} km)
          </h3>
          <div className="text-2xl sm:text-3xl font-extrabold text-emerald-700">
            ₹{result.minTotal.toLocaleString("en-IN")} &ndash; ₹
            {result.maxTotal.toLocaleString("en-IN")}
          </div>
        </div>

        <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5 text-center">
          <div className="bg-white rounded-xl p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">
              Multilayer Packing
            </span>
            <strong className="text-base text-slate-900">
              ₹{result.pack.toLocaleString("en-IN")}
            </strong>
          </div>
          <div className="bg-white rounded-xl p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">
              Loading &amp; Fastening
            </span>
            <strong className="text-base text-slate-900">
              ₹{result.labor.toLocaleString("en-IN")}
            </strong>
          </div>
          <div className="bg-white rounded-xl p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">
              Carrier Freight
            </span>
            <strong className="text-base text-slate-900">
              ₹{result.freight.toLocaleString("en-IN")}
            </strong>
          </div>
          <div className="bg-white rounded-xl p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">
              {includeInsurance ? "Delivery + Insurance" : "Doorstep Handover"}
            </span>
            <strong className="text-base text-slate-900">
              ₹{(result.delivery + result.insuranceFee).toLocaleString("en-IN")}
            </strong>
          </div>
        </div>

        {/* Road Carrier vs Indian Railways Slab Breakdown */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
          <div className="bg-white rounded-xl p-4 border-2 border-emerald-400">
            <div className="flex items-center gap-2 font-extrabold text-emerald-800 text-sm mb-1.5">
              <Truck className="w-4 h-4" />
              <span>Shree Ashirwad Door-to-Door Carrier</span>
            </div>
            <div className="text-xl font-extrabold text-[#0f223d] mb-1">
              ₹{result.minTotal.toLocaleString("en-IN")} &ndash; ₹
              {result.maxTotal.toLocaleString("en-IN")}
            </div>
            <p className="text-xs text-slate-600 leading-relaxed">
              Includes home pickup, 3-layer foam + corrugated packing, hydraulic
              ramp loading, wheel lock straps, IBA/GST invoice &amp; doorstep
              delivery.
            </p>
          </div>

          <div className="bg-white rounded-xl p-4 border border-sky-200">
            <div className="flex items-center gap-2 font-extrabold text-[#0f223d] text-sm mb-1.5">
              <Train className="w-4 h-4 text-sky-600" />
              <span>
                Indian Railways Parcel ({result.railwayWeightKg}kg CC Slab)
              </span>
            </div>
            <div className="text-xl font-extrabold text-sky-800 mb-1">
              ₹{result.railMin.toLocaleString("en-IN")} &ndash; ₹
              {result.railMax.toLocaleString("en-IN")}
            </div>
            <p className="text-xs text-slate-600 leading-relaxed">
              Ticket freight ~₹{result.railTicketFreight.toLocaleString("en-IN")}{" "}
              (calculated at fixed {result.railwayWeightKg} kg railway slab) +
              ₹950–₹1,450 station packing &amp; porter handling. Fuel tank must
              be 100% empty; self-drop &amp; self-pickup at station required.
            </p>
          </div>
        </div>

        <p className="text-xs text-emerald-800 text-center mb-4">
          *GST (18% if billed) and transit insurance billed transparently as per
          actuals. Zero hidden unloading charges.
        </p>

        <div className="flex flex-wrap items-center justify-center gap-3">
          <a
            href={waMessage}
            target="_blank"
            rel="noopener noreferrer"
            title="Lock Bike Transport Quote on WhatsApp"
            className="inline-flex items-center gap-2 bg-[#16a34a] hover:bg-[#15803d] text-white font-bold px-6 py-3 rounded-full text-sm transition-colors"
          >
            <MessageCircle className="w-4 h-4" />
            <span>Lock This Quote on WhatsApp</span>
          </a>
          <a
            href={`tel:${SITE_CONFIG.phoneRaw}`}
            title={`Call Shree Ashirwad Packers: ${SITE_CONFIG.phone}`}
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
