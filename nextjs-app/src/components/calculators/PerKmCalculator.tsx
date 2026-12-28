"use client";

import { useState, useMemo } from "react";
import { SITE_CONFIG } from "@/data/site-config";

const TRUCK_FLEET = [
  { id: "ace", label: "Tata Ace / Chota Hathi (7–8 ft — 1 RK / Few Items)", baseLocal: 1800, baseHighway: 3800, perKmLocal: 52, perKmShort: 34, perKmMed: 24, perKmLong: 18, perKmCross: 16, laborBase: 1600 },
  { id: "pickup", label: "Mahindra Bolero Pickup / 14-ft Canter (1–2 BHK)", baseLocal: 2600, baseHighway: 5200, perKmLocal: 68, perKmShort: 40, perKmMed: 29, perKmLong: 22, perKmCross: 19, laborBase: 2600 },
  { id: "canter17", label: "17-ft Enclosed Container (2–3 BHK Standard)", baseLocal: 3800, baseHighway: 7500, perKmLocal: 90, perKmShort: 50, perKmMed: 34, perKmLong: 27, perKmCross: 24, laborBase: 3800 },
  { id: "container19", label: "19-ft Heavy Closed Container (3–4 BHK Large)", baseLocal: 4800, baseHighway: 9800, perKmLocal: 118, perKmShort: 62, perKmMed: 43, perKmLong: 34, perKmCross: 29, laborBase: 5000 },
  { id: "trailer", label: "Heavy Multi-Axle Container / Commercial Cargo", baseLocal: 7500, baseHighway: 15000, perKmLocal: 155, perKmShort: 82, perKmMed: 56, perKmLong: 44, perKmCross: 38, laborBase: 7200 },
];

export function PerKmCalculator() {
  const [fleetId, setFleetId] = useState("pickup");
  const [moveType, setMoveType] = useState<"local" | "interstate">("interstate");
  const [distance, setDistance] = useState(350);

  const fleet = TRUCK_FLEET.find((f) => f.id === fleetId) || TRUCK_FLEET[1];

  const calc = useMemo(() => {
    const effectiveDist = moveType === "local" ? Math.min(distance, 50) : Math.max(distance, 50);
    let slabRate = fleet.perKmMed;
    if (effectiveDist <= 30) slabRate = fleet.perKmLocal;
    else if (effectiveDist <= 250) slabRate = fleet.perKmShort;
    else if (effectiveDist <= 750) slabRate = fleet.perKmMed;
    else if (effectiveDist <= 1500) slabRate = fleet.perKmLong;
    else slabRate = fleet.perKmCross;

    const freight = Math.round(effectiveDist * slabRate);
    const labor = fleet.laborBase;
    const toll = effectiveDist > 40 ? Math.round(effectiveDist * 1.8) : 0;
    const totalMid = (effectiveDist <= 30 ? fleet.baseLocal : fleet.baseHighway) + freight + toll;
    const minTotal = Math.round((totalMid * 0.9) / 100) * 100;
    const maxTotal = Math.round((totalMid * 1.15) / 100) * 100;

    return {
      effectiveDist,
      slabRate,
      freight,
      labor,
      toll,
      minTotal,
      maxTotal,
    };
  }, [fleet, moveType, distance]);

  const handleModeChange = (val: "local" | "interstate") => {
    setMoveType(val);
    if (val === "local" && distance > 50) setDistance(20);
    if (val === "interstate" && distance < 60) setDistance(350);
  };

  const waUrl = `https://wa.me/91${SITE_CONFIG.phoneShort}?text=${encodeURIComponent(
    `Hello Shree Ashirwad Packers, I checked your Per-KM Calculator (${fleet.label}, ~${calc.effectiveDist} km, est. ₹${calc.minTotal.toLocaleString("en-IN")}-₹${calc.maxTotal.toLocaleString("en-IN")}). Please share an exact written quote.`
  )}`;

  return (
    <div className="bg-white rounded-2xl border border-slate-200 shadow-lg p-6 md:p-8 my-6">
      <div className="text-center mb-6">
        <span className="inline-block px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-xs font-bold uppercase tracking-wider mb-2">
          Live Per-KM Freight Estimator
        </span>
        <h2 className="text-2xl font-extrabold text-[#0f223d]">
          Per-Kilometer Truck &amp; Shifting Rate Calculator
        </h2>
      </div>

      <div className="grid md:grid-cols-2 gap-5 mb-6">
        <div>
          <label htmlFor="pkm-fleet" className="block text-sm font-semibold text-slate-700 mb-1.5">
            Select Transport Vehicle Size
          </label>
          <select
            id="pkm-fleet"
            value={fleetId}
            onChange={(e) => setFleetId(e.target.value)}
            className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-slate-50 text-slate-900 text-sm focus:border-orange-500 focus:outline-none"
          >
            {TRUCK_FLEET.map((item) => (
              <option key={item.id} value={item.id}>
                {item.label}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label htmlFor="pkm-type" className="block text-sm font-semibold text-slate-700 mb-1.5">
            Route Classification
          </label>
          <select
            id="pkm-type"
            value={moveType}
            onChange={(e) => handleModeChange(e.target.value as "local" | "interstate")}
            className="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-slate-50 text-slate-900 text-sm focus:border-orange-500 focus:outline-none"
          >
            <option value="local">Local Intra-City Move (5 – 50 km)</option>
            <option value="interstate">Intercity / Interstate Highway (50 – 2,200 km)</option>
          </select>
        </div>

        <div className="md:col-span-2 bg-slate-50 rounded-xl p-4 border border-slate-200">
          <div className="flex justify-between items-center mb-2">
            <label htmlFor="pkm-distance" className="font-bold text-sm text-[#0f223d]">
              Moving Distance (km)
            </label>
            <span className="text-lg font-extrabold text-[#ff6a28]">{calc.effectiveDist} km</span>
          </div>
          <input
            id="pkm-distance"
            type="range"
            min={moveType === "local" ? 5 : 50}
            max={moveType === "local" ? 50 : 2200}
            value={calc.effectiveDist}
            onChange={(e) => setDistance(Number(e.target.value))}
            className="w-full accent-[#ff6a28] cursor-pointer"
          />
          <div className="flex justify-between text-xs text-slate-500 mt-1">
            <span>{moveType === "local" ? "5 km" : "50 km"}</span>
            <span>{moveType === "local" ? "50 km" : "2,200 km"}</span>
          </div>
        </div>
      </div>

      <div className="rounded-xl bg-gradient-to-br from-emerald-50 to-sky-50 border border-emerald-200 p-5">
        <div className="flex flex-wrap justify-between items-center gap-3 pb-4 mb-4 border-b border-emerald-200/70">
          <div>
            <p className="text-xs font-semibold uppercase tracking-wide text-emerald-800">
              Indicative Estimate ({calc.effectiveDist} km)
            </p>
            <p className="text-2xl md:text-3xl font-extrabold text-emerald-700">
              ₹{calc.minTotal.toLocaleString("en-IN")} – ₹{calc.maxTotal.toLocaleString("en-IN")}
            </p>
          </div>
          <div className="flex flex-wrap gap-2.5">
            <a
              href={waUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="px-4 py-2.5 rounded-full bg-[#25d366] text-white font-bold text-sm hover:bg-[#1eb956] transition"
            >
              Get Binding WhatsApp Quote
            </a>
            <a
              href={`tel:${SITE_CONFIG.phoneRaw}`}
              className="px-4 py-2.5 rounded-full bg-[#0f223d] text-white font-bold text-sm hover:bg-[#1b3860] transition"
            >
              Call {SITE_CONFIG.phone}
            </a>
          </div>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
          <div className="bg-white rounded-lg p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">Highway Rate Slab</span>
            <strong className="text-sm font-extrabold text-slate-900">₹{calc.slabRate} / km</strong>
          </div>
          <div className="bg-white rounded-lg p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">Distance Freight</span>
            <strong className="text-sm font-extrabold text-slate-900">₹{calc.freight.toLocaleString("en-IN")}</strong>
          </div>
          <div className="bg-white rounded-lg p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">Packing &amp; Crew</span>
            <strong className="text-sm font-extrabold text-slate-900">₹{calc.labor.toLocaleString("en-IN")}</strong>
          </div>
          <div className="bg-white rounded-lg p-3 border border-emerald-100">
            <span className="block text-xs text-slate-500">Tolls Estimate</span>
            <strong className="text-sm font-extrabold text-slate-900">
              {calc.toll > 0 ? `₹${calc.toll.toLocaleString("en-IN")}` : "Local"}
            </strong>
          </div>
        </div>
        <p className="text-xs text-slate-600 mt-3 text-center">
          *Indicative estimate before floor carry charges, optional transit insurance (1.5%–3% of IDV), and GST (5% GTA or 18% composite). Final price confirmed after survey.
        </p>
      </div>
    </div>
  );
}
