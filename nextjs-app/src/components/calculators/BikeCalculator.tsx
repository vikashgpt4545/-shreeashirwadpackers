"use client";

import React, { useState } from "react";
import { Phone, MessageCircle, Calculator } from "lucide-react";
import { SITE_CONFIG } from "@/data/site-config";

export function BikeCalculator() {
  const [vType, setVType] = useState("commuter");
  const [pkg, setPkg] = useState("standard");
  const [pickup, setPickup] = useState("d2d");
  const [dist, setDist] = useState(350);
  const [result, setResult] = useState<{
    pack: number;
    labor: number;
    freight: number;
    delivery: number;
    minTotal: number;
    maxTotal: number;
  } | null>(null);

  function calculate(e: React.FormEvent) {
    e.preventDefault();
    let basePack = 900;
    let baseLabor = 500;
    let baseFreight = 1300;
    let baseDelivery = 500;

    if (vType === "scooter") {
      basePack = 800;
      baseLabor = 400;
      baseFreight = 1100;
      baseDelivery = 400;
    } else if (vType === "commuter") {
      basePack = 900;
      baseLabor = 500;
      baseFreight = 1300;
      baseDelivery = 500;
    } else if (vType === "cruiser") {
      basePack = 1400;
      baseLabor = 600;
      baseFreight = 1800;
      baseDelivery = 600;
    } else if (vType === "superbike") {
      basePack = 2400;
      baseLabor = 800;
      baseFreight = 2600;
      baseDelivery = 800;
    } else if (vType === "ev") {
      basePack = 1200;
      baseLabor = 500;
      baseFreight = 1500;
      baseDelivery = 500;
    }

    if (pkg === "wooden") basePack = Math.round(basePack * 2.2);
    else if (pkg === "economy") basePack = Math.round(basePack * 0.7);

    if (pickup === "h2d") baseDelivery = Math.round(baseDelivery * 0.6);
    else if (pickup === "h2h") baseDelivery = 0;

    if (dist <= 100) baseFreight += dist * 12;
    else if (dist <= 500) baseFreight += Math.round(dist * 8.5);
    else if (dist <= 1200) baseFreight += Math.round(dist * 6.5);
    else baseFreight += Math.round(dist * 5.2);

    const minTotal = basePack + baseLabor + baseFreight + baseDelivery;
    const maxTotal = Math.round(minTotal * 1.2);

    setResult({
      pack: basePack,
      labor: baseLabor,
      freight: baseFreight,
      delivery: baseDelivery,
      minTotal,
      maxTotal,
    });
  }

  const waMessage = result
    ? `https://wa.me/919835565233?text=${encodeURIComponent(
        `Hi Shree Ashirwad Packers, I calculated a bike transport quote (${vType}, ${dist} km, ${pkg} packing): ₹${result.minTotal.toLocaleString("en-IN")} - ₹${result.maxTotal.toLocaleString("en-IN")}. Please share a written quote.`
      )}`
    : SITE_CONFIG.whatsappLink;

  return (
    <div className="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 mb-10">
      <div className="flex items-center justify-center gap-2 mb-6">
        <Calculator className="w-6 h-6 text-[#ff6a28]" />
        <h2 className="text-xl sm:text-2xl font-extrabold text-[#0f223d]">
          Instant Two-Wheeler Rate Calculator
        </h2>
      </div>

      <form onSubmit={calculate} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
          <div>
            <label
              htmlFor="btcVehicleType"
              className="block text-sm font-bold text-slate-700 mb-2"
            >
              Motorcycle / Scooter Category
            </label>
            <select
              id="btcVehicleType"
              value={vType}
              onChange={(e) => setVType(e.target.value)}
              className="w-full px-3.5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-[#ff6a28] outline-none"
            >
              <option value="scooter">
                Scooter / Moped (Activa, Jupiter - Up to 125cc)
              </option>
              <option value="commuter">
                Commuter Bike (Splendor, Shine, Pulsar - 100-160cc)
              </option>
              <option value="cruiser">
                Cruiser / Heavy (Royal Enfield, Jawa - 350-500cc)
              </option>
              <option value="superbike">
                Sports / Superbike (Duke 390, Ninja, BMW - 400cc+)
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
                Premium + Custom Wooden Crate (Superbikes)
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
          <div className="flex items-center justify-between mb-2">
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
            <span>2,500 km (Cross-Country)</span>
          </div>
        </div>

        <div className="text-center">
          <button
            type="submit"
            className="bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold text-base px-10 py-3.5 rounded-full shadow-lg transition-all cursor-pointer"
          >
            Estimate Bike Transport Charges
          </button>
        </div>
      </form>

      {result && (
        <div className="mt-8 rounded-2xl bg-gradient-to-br from-emerald-50 to-sky-50 border-2 border-emerald-300 p-6">
          <div className="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-emerald-200">
            <h3 className="text-lg font-extrabold text-emerald-900">
              Estimated Bike Shipping Charges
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
                Doorstep Handover
              </span>
              <strong className="text-base text-slate-900">
                ₹{result.delivery.toLocaleString("en-IN")}
              </strong>
            </div>
          </div>

          <p className="text-xs text-emerald-800 text-center mb-4">
            *Includes ramp loading, mirror wrapping, wheel clamping, and fuel
            draining assistance. Optional All-Risk Transit Insurance (1.5%–3% of
            IDV) billed as per actuals.
          </p>

          <div className="bg-white/90 rounded-xl p-4 border border-sky-200 mb-5 text-xs sm:text-sm">
            <strong className="text-[#0f223d] block mb-1">
              Road Carrier vs. Indian Railways Bike Parcel ({dist} km):
            </strong>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2 text-slate-700">
              <div>
                <span className="font-bold text-emerald-700">
                  Shree Ashirwad Door-to-Door:
                </span>{" "}
                ₹{result.minTotal.toLocaleString("en-IN")} – ₹
                {result.maxTotal.toLocaleString("en-IN")} (3-layer foam + bubble
                packing, doorstep pickup &amp; GST bill)
              </div>
              <div>
                <span className="font-bold text-slate-800">
                  Indian Railways Parcel (Est.):
                </span>{" "}
                ₹{Math.round(result.minTotal * 0.55).toLocaleString("en-IN")} –
                ₹{Math.round(result.minTotal * 0.72).toLocaleString("en-IN")}{" "}
                (+ ₹800–₹1,200 station packing/agent fees, self-drop &amp;
                self-pickup)
              </div>
            </div>
          </div>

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
      )}
    </div>
  );
}
