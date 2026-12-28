import React from "react";
import type { Metadata } from "next";
import Link from "next/link";
import Image from "next/image";
import {
  Phone,
  MessageCircle,
  CheckCircle2,
  Shield,
  FileCheck2,
  Truck,
  Star,
  MapPin,
  Calculator,
  ClipboardCheck,
  Package,
  Navigation,
  Home,
} from "lucide-react";
import {
  SITE_CONFIG,
  CORE_SERVICES,
  JHARKHAND_CITIES,
} from "@/data/site-config";
import { QuoteForm } from "@/components/forms/QuoteForm";
import { JsonLd } from "@/components/seo/JsonLd";
import { buildPageGraph } from "@/lib/schema";

export const metadata: Metadata = {
  title: "Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)",
  description:
    "Top packers and movers in Ranchi by Shree Ashirwad. Safe household & vehicle shifting from ₹3,500 with IBA-approved bills & 4.9★ rating. Call 9835565233.",
  keywords:
    "packers and movers in ranchi, Packers and Movers Ranchi, movers and packers ranchi, packers movers ranchi, packers movers in ranchi, packers movers near me, movers and packers near me, best packers and movers in ranchi, top packers and movers in ranchi, movers and packers in ranchi, packers and movers in ranchi jharkhand, ranchi packers and movers contact number, iba approved packers and movers in ranchi, packers and movers charges in ranchi, packers and movers ranchi price list, how to book packers and movers ranchi, storage solutions ranchi, cardboard sheets ranchi",
  alternates: {
    canonical: SITE_CONFIG.domain,
    languages: {
      "en-IN": SITE_CONFIG.domain,
      "x-default": SITE_CONFIG.domain,
    },
  },
  openGraph: {
    title: "Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)",
    description:
      "Trusted IBA-approved & ISO 9001:2015 certified packers and movers in Ranchi & Jharkhand. 25,000+ safe relocations. Call 9835565233.",
    url: SITE_CONFIG.domain,
    images: [
      {
        url: "/images/shree-ashirwad-verified-moving-truck-jharkhand.webp",
        width: 1200,
        height: 630,
        alt: "Shree Ashirwad Packers and Movers Verified Moving Truck in Ranchi",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)",
    description:
      "Top packers and movers in Ranchi by Shree Ashirwad. Safe household & vehicle shifting from ₹3,500 with IBA-approved bills & 4.9★ rating. Call 9835565233.",
    images: ["/images/shree-ashirwad-verified-moving-truck-jharkhand.webp"],
  },
};

const SERVICE_DETAILS: Record<
  string,
  { badge: string; bullets: string[] }
> = {
  "residential-shifting": {
    badge: "Most Popular",
    bullets: [
      "1 BHK, 2 BHK, 3 BHK & duplex villa shifting",
      "Furniture dismantling & room-by-room reassembly",
      "Dedicated move supervisor & labeled cartons",
    ],
  },
  "business-shifting": {
    badge: "Corporate",
    bullets: [
      "Weekend & overnight zero-downtime office moves",
      "Anti-static IT server, desktop & archive packing",
      "Modular workstation dismantling & setup",
    ],
  },
  "vehicle-shifting": {
    badge: "Car & Bike",
    bullets: [
      "Enclosed hydraulic car carriers with wheel locks",
      "3-to-5 layer foam & bubble bike packing + crating",
      "Pre-dispatch condition report & GPS tracking",
    ],
  },
  "packing-and-unpacking": {
    badge: "4-Layer Safety",
    bullets: [
      "100 GSM virgin air bubble wrap & EPE foam guards",
      "Heavy 5-ply & 7-ply crush-resistant cartons",
      "Complete unpacking & packing-debris removal",
    ],
  },
  "loading-and-unloading-services": {
    badge: "Heavy Lifting",
    bullets: [
      "In-house trained & background-verified crew",
      "Hydraulic ramps, trolleys & cargo ratchet straps",
      "Safe multi-story & narrow-staircase handling",
    ],
  },
  "warehouse-service": {
    badge: "24/7 CCTV",
    bullets: [
      "Short-term & long-term storage in Ranchi & Bokaro",
      "Pest-controlled, elevated moisture-free pallets",
      "24/7 security guards & flexible billing",
    ],
  },
  "domestics-service": {
    badge: "Pan-India",
    bullets: [
      "Daily routes to Delhi, Kolkata, Patna, Bengaluru & Mumbai",
      "Dedicated closed containers & part-load options",
      "Door-to-door delivery with live milestone updates",
    ],
  },
  "international-service": {
    badge: "Air & Sea",
    bullets: [
      "ISPM-15 export-grade wooden crating",
      "Customs clearance & port documentation support",
      "Global door-to-port & door-to-door logistics",
    ],
  },
  "insurance-service": {
    badge: "All-Risk Cover",
    bullets: [
      "Full-value transit protection against highway risks",
      "Nationalized insurer policy certificate issued",
      "Fast 7-day dedicated claim documentation support",
    ],
  },
};

const PACKING_LAYERS = [
  {
    num: "01",
    title: "Layer 1: Shock-Absorbent Air Bubble Wrap",
    image: "/images/kitchen-crockery-bubble-packing-ranchi.webp",
    alt: "High Density Air Bubble Wrapping - Shree Ashirwad Packers Ranchi",
    desc: "The first defensive barrier directly surrounding your goods. We use virgin-grade 100 GSM air bubble wrap and thermocol cushioning sheets for kitchen glassware, bone china, LED screens, and fragile decor to neutralize road vibration.",
    benefit: "Isolates delicate surfaces from highway vibration",
  },
  {
    num: "02",
    title: "Layer 2: Heavy-Duty 5-Ply & 7-Ply Cartons",
    image: "/images/packing-materials-corrugated-sheets-ranchi.webp",
    alt: "Corrugated Sheets and Heavy Cartons - Shree Ashirwad Packers Jharkhand",
    desc: "Goods are systematically organized into crush-resistant corrugated cartons. We use 5-ply boxes for kitchenware, books, and garments, and reinforced 7-ply industrial cartons for heavy appliances and electronics.",
    benefit: "High compression strength prevents box crushing",
  },
  {
    num: "03",
    title: "Layer 3: Foam Edge Guards & Corner Caps",
    image: "/images/sofa-furniture-protective-packing-ranchi.webp",
    alt: "Furniture Foam Edge Protectors - Shree Ashirwad Packers Ranchi",
    desc: "Polished wooden furniture corners and glass tops are prone to chipping during staircase movement. We install high-density EPE foam edge protectors on double beds, dining tables, wardrobes, and leather sofas.",
    benefit: "Protects polished woodwork and sharp corners",
  },
  {
    num: "04",
    title: "Layer 4: Waterproof Stretch Film & Strapping",
    image: "/images/electronics-led-tv-crating-jharkhand.webp",
    alt: "Waterproof Stretch Film and Custom Crating - Shree Ashirwad Packers",
    desc: "Every packed bundle is vacuum-wrapped in industrial LLDPE stretch film and secured with polypropylene strapping bands—creating a dust-proof, monsoon-proof, tamper-evident seal for long-distance highway transit.",
    benefit: "100% dust-proof, moisture-proof & tamper-evident",
  },
];

const IBA_DOCS = [
  {
    num: "01",
    title: "Official Consignment Note (Lorry Receipt / Bilty)",
    desc: "Registered consignment note displaying our IBA code, vehicle registration number, driver details, origin, and destination.",
  },
  {
    num: "02",
    title: "GST Tax Invoice with SAC Code (996511 / 996791)",
    desc: "Legally compliant tax invoice detailing CGST, SGST, or IGST with official GSTIN and company PAN for effortless audit clearance.",
  },
  {
    num: "03",
    title: "Itemized Moving Inventory Packing List",
    desc: "Item-by-item breakdown listing carton numbers, article descriptions, and declared values signed by our move supervisor.",
  },
  {
    num: "04",
    title: "Official Money Receipt with Revenue Stamp",
    desc: "Formal payment receipt carrying authorized company seal, signature, and revenue stamp confirming full settlement.",
  },
  {
    num: "05",
    title: "Transit Insurance Certificate & Policy Copy",
    desc: "Original transit insurance certificate issued through nationalized insurers for transparent all-risk coverage.",
  },
];

const PROCESS_STEPS = [
  {
    step: "1",
    icon: ClipboardCheck,
    title: "Free Survey & Fixed Quote",
    desc: "Book a free on-site physical survey or WhatsApp video inspection. We evaluate inventory volume, floor levels, and access roads to give an all-inclusive binding written quote.",
  },
  {
    step: "2",
    icon: Package,
    title: "Expert 4-Layer Packing",
    desc: "On moving day, our uniformed in-house crew arrives with bubble wrap, 5-ply cartons, EPE foam guards, and waterproof stretch film to pack and label every room methodically.",
  },
  {
    step: "3",
    icon: Truck,
    title: "Secure Container Loading",
    desc: "Heavy furniture and appliances are loaded into our weatherproof closed steel containers using hydraulic ramps, dollies, safety belts, and weight-balanced stacking.",
  },
  {
    step: "4",
    icon: Navigation,
    title: "GPS-Tracked Transit",
    desc: "Your consignment travels safely in a sealed container with real-time GPS tracking and proactive milestone updates from our dedicated moving manager.",
  },
  {
    step: "5",
    icon: Home,
    title: "Unloading & Room Setup",
    desc: "At destination, our team unloads, unpacks, reassembles beds and wardrobes in your chosen rooms, and clears away empty packing cartons so you settle in comfortably.",
  },
];

const HOME_FAQS = [
  {
    q: "How much do packers and movers in Ranchi charge for local household shifting?",
    a: "Local shifting charges in Ranchi generally start from ₹3,500 to ₹6,500 for a standard 1 BHK apartment, ₹5,500 to ₹10,500 for a 2 BHK home, and ₹9,000 to ₹16,000 for a 3 BHK family residence. Exact pricing depends on inventory volume, floor levels, service elevator availability, and specialized crating needs. We provide free physical surveys across Ranchi for an exact binding quote with zero hidden fees.",
  },
  {
    q: "Are your moving bills and GST invoices officially IBA approved for Bank and Central Govt employee claims?",
    a: "Yes, 100%. Shree Ashirwad Packers and Movers provides IBA-compliant relocation bills and GST tax invoices (SAC 996511 / 996791) accepted by all public sector banks (SBI, PNB, BOB, Canara Bank), Central and State Government departments, Defence units, and PSUs including Coal India, SAIL Bokaro, MECON, CMPDI, and Indian Railways. You receive the complete 5-document claim kit: original Bilty, GST invoice, itemized packing list, revenue-stamped money receipt, and transit insurance certificate.",
  },
  {
    q: "What is the official Ranchi packers and movers contact number to book a move?",
    a: "Our official 24/7 helpline and WhatsApp number is +91 9835565233. For local shifting within Ranchi, booking 24 to 48 hours in advance is ideal. For intercity domestic relocations or month-end peak dates, booking 3 to 5 days ahead guarantees your preferred container truck. Same-day express shifting is also available subject to vehicle availability.",
  },
  {
    q: "What items are covered under all-risk transit insurance?",
    a: "Our all-risk transit insurance covers loss or accidental physical damage to household goods caused by highway accidents, collision, overturning, fire, explosion, or natural calamities during transit. We offer Full Value Protection based on declared replacement value, with dedicated claim documentation support.",
  },
  {
    q: "What packing materials do you use for delicate glassware, electronics, and LED TVs?",
    a: "We use an engineered 4-layer packing process: virgin 100 GSM air bubble wrap, thermocol and EPE foam cushioning, heavy corrugated sheets, and custom wooden crates for large LED TVs and fragile electronics. Kitchen glassware and chinaware are individually wrapped and packed inside partitioned dish-pack cartons.",
  },
  {
    q: "Do you offer car transport and bike transport from Ranchi to other states?",
    a: "Yes. We provide door-to-door car transport and bike transport connecting Ranchi and Bokaro to all Indian states. Four-wheelers travel in enclosed hydraulic car carriers with wheel stoppers and safety belts, while motorcycles and scooters are wrapped in high-density foam, bubble wrap, corrugated sheets, and optional wooden crates after safe fuel drainage.",
  },
  {
    q: "How long does intercity moving take from Ranchi to metro cities like Delhi, Bangalore, or Kolkata?",
    a: "Deliveries from Ranchi to Kolkata or Patna typically take 24 to 48 hours. Moves to Delhi NCR, Lucknow, or Varanasi take 3 to 5 days. Long-distance corridors to Bengaluru, Hyderabad, Mumbai, Pune, or Chennai generally take 5 to 7 days via dedicated GPS-tracked closed container trucks.",
  },
  {
    q: "Do you provide warehousing and temporary storage services in Ranchi?",
    a: "Yes, we operate clean, elevated short-term and long-term storage warehouses in Ranchi and Bokaro equipped with 24/7 CCTV surveillance, fire-safety systems, periodic pest control, moisture-proof pallet stacking, and round-the-clock security guards.",
  },
  {
    q: "Why choose Shree Ashirwad Packers and Movers over unverified local brokers?",
    a: "Unlike commission brokers who outsource your goods to random transporters, Shree Ashirwad Packers owns and operates its own GPS-enabled closed container fleet with permanent background-verified staff, verified offices in Ranchi (Harmu) and Bokaro (Sector 12/A), transparent written quotes, and 100% IBA-compliant billing.",
  },
  {
    q: "Which Ranchi localities do you cover for free doorstep moving surveys?",
    a: "Our mobile survey and packing crews cover every Ranchi sector with zero visit fees, including Harmu Housing Colony, Morabadi, Bariatu, Kanke Road, Lalpur, Doranda, Ashok Nagar, Argora, Hinoo, Dhurwa, Namkum, Hatia, Booty More, Kokar, Chutia, and Tupudana.",
  },
];

const RANCHI_LOCALITIES: ReadonlyArray<{ name: string; href?: string }> = [
  { name: "Harmu Housing Colony" },
  { name: "Morabadi" },
  { name: "Bariatu" },
  { name: "Kanke Road" },
  { name: "Lalpur" },
  { name: "Doranda" },
  { name: "Hatia" },
  { name: "Ashok Nagar" },
  { name: "Ratu Road" },
  { name: "Booty More" },
  { name: "Kokar" },
  { name: "Namkum" },
];

const REVIEWS = [
  {
    initials: "AV",
    name: "Amit Verma",
    route: "Harmu, Ranchi to Sector 4, Bokaro Steel City",
    date: "Verified Google Review",
    text: "I shifted my 2 BHK household items and Honda Activa from Harmu to Bokaro. The supervisor arrived exactly on time with a 4-man crew. The bubble wrap and corrugated sheets used for my glass dining table and LED TV were exceptional. Delivered the next morning with zero scratches.",
  },
  {
    initials: "SS",
    name: "Sunita Sharma",
    route: "Kanke Road, Ranchi to Whitefield, Bangalore",
    date: "Verified Google Review",
    text: "As a Central Government officer transferring to Bangalore, getting proper IBA approved bills was critical. Shree Ashirwad Packers provided the complete 5-document reimbursement kit with GST tax invoice, Bilty, and transit insurance. My department cleared the claim within 4 days.",
  },
  {
    initials: "RS",
    name: "Rajeshwar Prasad Singh",
    route: "Local Shifting: Morabadi to Ashok Nagar, Ranchi",
    date: "Verified Google Review",
    text: "We are senior citizens and were very anxious about moving our 3 BHK duplex after 20 years. The crew was extremely polite, patient, and careful—dismantled our heavy teakwood double beds, packed each part in foam, and reassembled everything at Ashok Nagar before evening.",
  },
  {
    initials: "PK",
    name: "Dr. Priyadarshi Kumar",
    route: "Bariatu, Ranchi to AIIMS, Patna",
    date: "Verified Google Review",
    text: "Booked Shree Ashirwad for medical equipment, valuable books, and complete home shifting from Bariatu to Patna. They custom-crated delicate electronic monitors and delivered via dedicated truck within 24 hours with transparent billing and zero hidden extras.",
  },
  {
    initials: "VT",
    name: "Vikas Tiwari",
    route: "Bike Shifting: Lalpur, Ranchi to Adityapur, Jamshedpur",
    date: "Verified Google Review",
    text: "Sent my Royal Enfield Classic 350 through their bike parcel service. They drained the fuel safely and wrapped the engine, silencer, and mirrors with heavy thermocol and corrugated sheets. Delivered at Adityapur within 2 days in showroom condition.",
  },
  {
    initials: "MA",
    name: "Manoj Agarwal",
    route: "Office Relocation: Doranda to Circular Road, Ranchi",
    date: "Verified Google Review",
    text: "Relocated our accounting consultancy firm over the weekend. They tagged 25 computer systems, confidential client file cabinets, and executive desks. Completed between Saturday afternoon and Sunday night so our staff resumed Monday morning with zero downtime.",
  },
];

export default function HomePage() {
  const schemaGraph = buildPageGraph({
    url: SITE_CONFIG.domain,
    title: "Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)",
    description:
      "Top packers and movers in Ranchi by Shree Ashirwad. Safe household & vehicle shifting from ₹3,500 with IBA-approved bills & 4.9★ rating. Call 9835565233.",
    breadcrumbs: [{ name: "Home", url: SITE_CONFIG.domain }],
    faqs: HOME_FAQS,
    areaServed: "Ranchi, Bokaro, Dhanbad, Jamshedpur, Jharkhand & India",
    isHome: true,
  });

  return (
    <main id="mainContent">
      <JsonLd data={schemaGraph} />

      {/* 1. HERO SECTION */}
      <section className="relative bg-gradient-to-br from-[#09182d] via-[#0f223d] to-[#1a365d] text-white py-12 lg:py-16 overflow-hidden">
        <div className="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-7 space-y-6">
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-amber-300 text-xs sm:text-sm font-bold">
              <Star className="w-4 h-4 fill-amber-400 text-amber-400" />
              <span>
                4.9/5 Google Rating (703+ Reviews) &bull; 15+ Years Trust
              </span>
            </div>

            <h1 className="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
              Top-Rated IBA Approved{" "}
              <span className="text-transparent bg-clip-text bg-gradient-to-r from-[#ff8c53] to-[#ff6a28]">
                Packers and Movers in Ranchi
              </span>
            </h1>

            <p className="text-slate-200 text-base sm:text-lg leading-relaxed max-w-2xl">
              Trusted <strong>packers and movers in Ranchi</strong> (
              <strong>packers movers near me</strong>) since 2009. From our
              Harmu HQ and Bokaro Sector 12/A branch, Shree Ashirwad delivers
              damage-free{" "}
              <Link
                href="/residential-shifting"
                className="underline decoration-orange-400/70 hover:text-white"
              >
                household shifting
              </Link>
              ,{" "}
              <Link
                href="/business-shifting"
                className="underline decoration-orange-400/70 hover:text-white"
              >
                corporate office relocation
              </Link>
              , and enclosed car &amp; bike transport across{" "}
              <Link
                href="/jharkhand-service-areas"
                className="underline decoration-orange-400/70 hover:text-white"
              >
                all 24 districts of Jharkhand
              </Link>{" "}
              and pan-India with 100% IBA-approved GST billing.
            </p>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-semibold">
              {[
                "Careful 4-Layer Packing",
                "IBA-Approved Bank & PSU Claim Bills",
                "Zero Hidden Shifting Charges",
                "Own Closed Container Fleet (24 Districts)",
              ].map((item) => (
                <div
                  key={item}
                  className="flex items-center gap-2 bg-white/5 border border-white/10 rounded-xl px-3.5 py-2.5"
                >
                  <CheckCircle2 className="w-4 h-4 text-[#ff6a28] shrink-0" />
                  <span>{item}</span>
                </div>
              ))}
            </div>

            <div className="flex flex-wrap gap-3 pt-2">
              <a
                href={`tel:${SITE_CONFIG.phoneRaw}`}
                title={`Call Shree Ashirwad Packers Ranchi: ${SITE_CONFIG.phoneShort}`}
                className="inline-flex items-center gap-2.5 bg-gradient-to-r from-[#ff6a28] to-[#ea580c] hover:from-[#ea580c] hover:to-[#c2410c] text-white font-bold px-6 py-3.5 rounded-xl shadow-lg transition-all"
              >
                <Phone className="w-5 h-5" />
                <span>Call: {SITE_CONFIG.phoneShort}</span>
              </a>
              <a
                href={SITE_CONFIG.whatsappLink}
                target="_blank"
                rel="noopener noreferrer"
                title="Get Free Moving Estimate on WhatsApp"
                className="inline-flex items-center gap-2.5 bg-[#16a34a] hover:bg-[#15803d] text-white font-bold px-6 py-3.5 rounded-xl shadow-lg transition-all"
              >
                <MessageCircle className="w-5 h-5" />
                <span>WhatsApp Estimate</span>
              </a>
              <Link
                href="/bike-transport-charges-calculator"
                title="Calculate Bike, Car & House Shifting Cost Online"
                className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-5 py-3.5 rounded-xl transition-all text-sm"
              >
                <Calculator className="w-4 h-4 text-amber-300" />
                <span>Cost Calculators</span>
              </Link>
            </div>
          </div>

          <div className="lg:col-span-5">
            <QuoteForm />
          </div>
        </div>
      </section>

      {/* 2. CREDENTIALS BAR */}
      <section className="bg-white border-b border-slate-200 py-8">
        <div className="max-w-7xl mx-auto px-4 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
          <div>
            <div className="text-2xl sm:text-3xl font-extrabold text-[#0f223d]">
              15+ Years
            </div>
            <div className="text-xs sm:text-sm font-semibold text-slate-500">
              Established Since 2009
            </div>
          </div>
          <div>
            <div className="text-2xl sm:text-3xl font-extrabold text-[#ff6a28]">
              25,000+
            </div>
            <div className="text-xs sm:text-sm font-semibold text-slate-500">
              Successful Relocations
            </div>
          </div>
          <div>
            <div className="text-2xl sm:text-3xl font-extrabold text-[#0f223d]">
              4.9 ★
            </div>
            <div className="text-xs sm:text-sm font-semibold text-slate-500">
              703+ Verified Google Reviews
            </div>
          </div>
          <div>
            <div className="text-2xl sm:text-3xl font-extrabold text-emerald-700">
              24 Districts
            </div>
            <div className="text-xs sm:text-sm font-semibold text-slate-500">
              Complete Jharkhand Network
            </div>
          </div>
        </div>
      </section>

      {/* 2B. AI-SEO QUICK ANSWER & TOP JHARKHAND HUBS */}
      <section
        id="quick-answer"
        aria-label="Quick Answer"
        className="bg-orange-50/70 border-b border-orange-100 py-7"
      >
        <div className="max-w-7xl mx-auto px-4">
          <div className="bg-white rounded-2xl border border-orange-200/80 p-5 sm:p-6 shadow-sm">
            <p className="text-sm sm:text-base text-slate-700 leading-relaxed">
              <strong className="text-[#0f223d]">
                Quick Summary — Packers and Movers in Ranchi &amp; Jharkhand:
              </strong>{" "}
              Shree Ashirwad Packers and Movers (Harmu HQ, Ranchi &amp; Sector
              12/A Branch, Bokaro) offers transparent{" "}
              <Link
                href="/packers-and-movers-charges-in-ranchi"
                className="text-[#ea580c] underline font-semibold"
              >
                packers and movers in Ranchi price list
              </Link>{" "}
              packages starting at <strong>₹3,500 (1 BHK)</strong>, enclosed car
              carriers from <strong>₹2,500</strong>, and two-wheeler bike
              transport from <strong>₹1,500</strong> with 4-to-5 layer packing,{" "}
              <Link
                href="/warehouse-service"
                className="text-[#ea580c] underline font-semibold"
              >
                CCTV storage warehouses
              </Link>
              ,{" "}
              <Link
                href="/domestics-service"
                className="text-[#ea580c] underline font-semibold"
              >
                domestic intercity moves
              </Link>
              ,{" "}
              <Link
                href="/international-service"
                className="text-[#ea580c] underline font-semibold"
              >
                international freight
              </Link>
              , and{" "}
              <Link
                href="/insurance-service"
                className="text-[#ea580c] underline font-semibold"
              >
                transit insurance
              </Link>
              . Wondering{" "}
              <Link
                href="/#how-it-works"
                className="text-[#ea580c] underline font-semibold"
              >
                how to book packers and movers
              </Link>{" "}
              or where to buy{" "}
              <Link
                href="/packing-material-box-cost-guide"
                className="text-[#ea580c] underline font-semibold"
              >
                cardboard sheets &amp; 5-ply moving boxes
              </Link>
              ? Call <strong>9835565233</strong> 24/7.
            </p>
            <p className="mt-2 text-xs text-slate-500">
              Official Notice: Shree Ashirwad Packers and Movers provides licensed household, office, vehicle relocation, and warehouse storage services only — we do not offer part-time or work-from-home packaging jobs.
            </p>
            <div className="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs font-bold">
              <span className="text-slate-500 uppercase tracking-wider mr-1">
                Top Jharkhand Hubs &amp; Services:
              </span>
              {[
                { label: "All 24 Districts", href: "/jharkhand-service-areas" },
                { label: "Residential Shifting", href: "/residential-shifting" },
                { label: "Office Relocation", href: "/business-shifting" },
                { label: "Packing & Unpacking", href: "/packing-and-unpacking" },
                { label: "Domestic Intercity", href: "/domestics-service" },
                { label: "Warehouse Storage", href: "/warehouse-service" },
                { label: "Bokaro Branch", href: "/packers-and-movers-in-bokaro" },
                { label: "Dhanbad Movers", href: "/packers-and-movers-in-dhanbad" },
                { label: "Jamshedpur Movers", href: "/packers-and-movers-in-jamshedpur" },
                { label: "Deoghar Movers", href: "/packers-and-movers-in-deoghar" },
                { label: "Hazaribagh Movers", href: "/packers-and-movers-in-hazaribagh" },
                { label: "Car Transport Calculator", href: "/car-transportation-cost-calculator" },
                { label: "Charges Per KM", href: "/packers-and-movers-charges-per-km" },
                { label: "Packing Box Guide", href: "/packing-material-box-cost-guide" },
                { label: "How to Choose Movers", href: "/how-to-choose-packers-and-movers" },
              ].map((hub) => (
                <Link
                  key={hub.href}
                  href={hub.href}
                  title={`${hub.label} - Shree Ashirwad Packers and Movers`}
                  className="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-[#ff6a28] text-[#0f223d] hover:text-white transition-colors"
                >
                  {hub.label}
                </Link>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 3. ABOUT SHREE ASHIRWAD PACKERS (Restored Rich E-E-A-T Section) */}
      <section id="about" className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div className="lg:col-span-5 relative">
            <div className="relative rounded-2xl overflow-hidden shadow-2xl border border-slate-200 aspect-[4/3]">
              <Image
                src="/images/professional-loading-crew-ranchi.webp"
                alt="Professional Loading Crew - Shree Ashirwad Packers and Movers Ranchi"
                title="Professional Packers and Movers in Ranchi Loading Household Goods"
                fill
                sizes="(max-width: 1024px) 100vw, 42vw"
                className="object-cover"
              />
              <div className="absolute bottom-4 left-4 bg-[#09182d]/95 text-white px-4 py-3 rounded-xl border-l-4 border-[#ff6a28] shadow-lg">
                <span className="block text-2xl font-extrabold text-[#ff6a28] leading-none">
                  15+
                </span>
                <span className="text-xs font-semibold text-slate-200">
                  Years of Shifting Excellence
                </span>
              </div>
            </div>
            <div className="hidden sm:block relative -mt-12 ml-auto mr-4 w-56 aspect-[16/10] rounded-xl overflow-hidden border-4 border-white shadow-xl">
              <Image
                src="/images/shree-ashirwad-verified-moving-truck-jharkhand.webp"
                alt="Verified Company Owned Container Trucks - Shree Ashirwad Packers Jharkhand"
                title="Company Owned Container Moving Trucks - Shree Ashirwad Packers"
                fill
                sizes="224px"
                className="object-cover"
              />
            </div>
          </div>

          <div className="lg:col-span-7 space-y-4">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              About Shree Ashirwad Packers
            </span>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-[#0f223d] leading-tight">
              Trusted Relocation Specialists in Ranchi &amp; Jharkhand Since 2009
            </h2>
            <p className="text-slate-700 font-medium leading-relaxed">
              Headquartered in <strong>Harmu, Ranchi</strong> with a dedicated
              regional branch in <strong>Sector 12/A, Bokaro Steel City</strong>
              , Shree Ashirwad Packers and Movers delivers licensed household
              shifting, corporate office relocation, and enclosed vehicle
              transport across all 24 districts of Jharkhand and pan-India.
            </p>
            <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
              With over 15 years of operational expertise, we treat every home
              or office move as a carefully engineered transition of your
              cherished belongings and business assets. Unlike commission-based
              brokers, we own and operate our GPS-tracked, all-weather closed
              container fleet with permanently employed, background-verified
              packing crews—ensuring 100% accountability from free pre-move
              survey to doorstep reassembly.
            </p>

            <div className="space-y-3 pt-2">
              {[
                {
                  title: "IBA-Approved Reimbursement Documentation",
                  desc: "Compliant Bilty, itemized packing list, GST invoice, and money receipt accepted by Banks, PSUs, Defence & Government departments.",
                },
                {
                  title: "Fixed Written Quotation Policy",
                  desc: "Clear written quotation upfront covering packing materials, trained labor, loading, highway transit, and doorstep placement.",
                },
                {
                  title: "All-Weather Closed Steel Containers",
                  desc: "Waterproof, tamper-proof dedicated container trucks protecting goods from monsoon rain, dust, and transit vibration.",
                },
              ].map((b) => (
                <div
                  key={b.title}
                  className="flex items-start gap-3 bg-slate-50 border-l-4 border-[#ff6a28] rounded-r-xl p-3.5"
                >
                  <CheckCircle2 className="w-5 h-5 text-[#ff6a28] shrink-0 mt-0.5" />
                  <div className="text-sm text-slate-700">
                    <strong className="text-[#0f223d]">{b.title}:</strong>{" "}
                    {b.desc}
                  </div>
                </div>
              ))}
            </div>

            <div className="flex flex-wrap gap-3 pt-3">
              <a
                href={`tel:${SITE_CONFIG.phoneRaw}`}
                title="Call Shree Ashirwad Packers Moving Manager at 9835565233"
                className="inline-flex items-center gap-2 bg-[#ff6a28] hover:bg-[#ea580c] text-white font-bold px-6 py-3 rounded-full text-sm shadow-md transition-colors"
              >
                <Phone className="w-4 h-4" />
                <span>Call Moving Manager: {SITE_CONFIG.phoneShort}</span>
              </a>
              <Link
                href="/about"
                title="Learn More About Shree Ashirwad Packers and Movers"
                className="inline-flex items-center gap-1.5 border border-slate-300 hover:border-[#ff6a28] text-[#0f223d] hover:text-[#ff6a28] font-bold px-6 py-3 rounded-full text-sm transition-colors"
              >
                <span>Learn More About Us &rarr;</span>
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* 4. 9 CORE RELOCATION SERVICES (With Badges & Bullet Points) */}
      <section id="services" className="py-16 bg-slate-50 border-y border-slate-200">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              End-to-End Shifting Solutions
            </span>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-[#0f223d] mt-1">
              Our 9 Core Relocation Services in Ranchi &amp; Jharkhand
            </h2>
            <p className="text-slate-600 mt-2 text-sm sm:text-base">
              In-house background-verified packing crews, own GPS-tracked closed
              container trucks, and all-risk transit protection.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {CORE_SERVICES.map((svc) => {
              const extra = SERVICE_DETAILS[svc.slug];
              return (
                <Link
                  key={svc.slug}
                  href={`/${svc.slug}`}
                  title={`${svc.name} Services in Ranchi & Jharkhand - Shree Ashirwad Packers`}
                  className="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-orange-300 transition-all flex flex-col"
                >
                  <div className="relative h-48 w-full overflow-hidden bg-slate-100">
                    <Image
                      src={svc.image}
                      alt={`${svc.name} by Shree Ashirwad Packers Ranchi`}
                      title={`${svc.name} Services by Shree Ashirwad Packers and Movers`}
                      fill
                      sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
                      className="object-cover group-hover:scale-105 transition-transform duration-300"
                    />
                    {extra && (
                      <span className="absolute top-3 left-3 bg-[#0f223d]/90 text-amber-300 text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                        {extra.badge}
                      </span>
                    )}
                  </div>
                  <div className="p-5 flex-1 flex flex-col">
                    <h3 className="text-lg font-extrabold text-[#0f223d] group-hover:text-[#ff6a28] transition-colors">
                      {svc.name}
                    </h3>
                    <p className="text-sm text-slate-600 mt-2 leading-relaxed">
                      {svc.shortDesc}
                    </p>
                    {extra && (
                      <ul className="mt-3 space-y-1.5 text-xs text-slate-700 font-medium flex-1">
                        {extra.bullets.map((b) => (
                          <li key={b} className="flex items-start gap-1.5">
                            <span className="text-[#ff6a28] font-bold">✓</span>
                            <span>{b}</span>
                          </li>
                        ))}
                      </ul>
                    )}
                    <span className="mt-4 inline-flex items-center text-sm font-bold text-[#ff6a28]">
                      Explore {svc.name} &rarr;
                    </span>
                  </div>
                </Link>
              );
            })}
          </div>
        </div>
      </section>

      {/* 5. SCIENTIFIC 4-LAYER PROTECTIVE PACKING PROCESS (Restored) */}
      <section id="packing-process" className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Damage-Free Protective Handling
            </span>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-[#0f223d] mt-1">
              Our Scientific 4-Layer Protective Packaging System
            </h2>
            <p className="text-slate-600 mt-2 text-sm sm:text-base">
              Most transit damage happens due to substandard cartons and poor
              cushioning. We enforce an engineered 4-tier packing standard built
              for Indian highways and monsoon weather.
            </p>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {PACKING_LAYERS.map((layer) => (
              <div
                key={layer.num}
                className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col"
              >
                <div className="relative h-44 w-full bg-slate-100">
                  <Image
                    src={layer.image}
                    alt={layer.alt}
                    title={layer.title}
                    fill
                    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
                    className="object-cover"
                  />
                  <span className="absolute top-3 left-3 w-8 h-8 rounded-full bg-[#ff6a28] text-white text-xs font-extrabold flex items-center justify-center shadow">
                    {layer.num}
                  </span>
                </div>
                <div className="p-5 flex-1 flex flex-col">
                  <h3 className="text-base font-extrabold text-[#0f223d] mb-2">
                    {layer.title}
                  </h3>
                  <p className="text-xs sm:text-sm text-slate-600 leading-relaxed flex-1">
                    {layer.desc}
                  </p>
                  <div className="mt-4 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-1.5">
                    ✓ {layer.benefit}
                  </div>
                </div>
              </div>
            ))}
          </div>

          <div className="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-wrap items-center gap-3">
            <strong className="text-sm text-[#0f223d] mr-2">
              Premium Materials Exclusively Used:
            </strong>
            {[
              "100 GSM Air Bubble Rolls",
              "Virgin Corrugated Sheets",
              "EPE Foam Edge Guards",
              "Waterproof Stretch Wraps",
              "Wooden Crates for LED TVs",
              "Mattress Protective Covers",
              "Reinforced Adhesive Tapes",
              "Silica Gel Moisture Absorbers",
            ].map((mat) => (
              <span
                key={mat}
                className="px-3 py-1 rounded-full bg-white border border-slate-300 text-xs font-semibold text-slate-700"
              >
                {mat}
              </span>
            ))}
          </div>
        </div>
      </section>

      {/* 6. IBA BILLING & 5-DOCUMENT CLAIM KIT (Restored Full Checklist) */}
      <section id="iba-approved-bills" className="py-16 bg-[#0f223d] text-white">
        <div className="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-7">
            <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-500/20 text-amber-300 text-xs font-bold mb-3">
              <FileCheck2 className="w-4 h-4" />
              <span>IBA &amp; PSU Claim Compliance</span>
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold mb-3">
              IBA-Approved Bills &amp; GST Invoices for Bank, PSU &amp; Govt
              Relocations
            </h2>
            <p className="text-slate-300 leading-relaxed mb-6 text-sm sm:text-base">
              Transferring from SBI, PNB, BOB, Canara Bank, Central/State
              Government, Defence (Dipatoli/Namkum Army Cantt), SAIL Bokaro,
              Coal India (CCL/BCCL), MECON, CMPDI, or Indian Railways? Unregistered
              handwritten receipts get rejected by audit departments. Every move
              with Shree Ashirwad Packers includes the complete 5-document claim
              kit:
            </p>

            <div className="space-y-3 mb-6">
              {IBA_DOCS.map((doc) => (
                <div
                  key={doc.num}
                  className="flex items-start gap-3 bg-white/5 border border-white/10 rounded-xl p-3.5"
                >
                  <span className="w-7 h-7 rounded-full bg-[#ff6a28] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">
                    {doc.num}
                  </span>
                  <div className="text-xs sm:text-sm">
                    <strong className="text-white block">{doc.title}</strong>
                    <span className="text-slate-300">{doc.desc}</span>
                  </div>
                </div>
              ))}
            </div>

            <div className="flex flex-wrap gap-3">
              <Link
                href="/iba-approved-packers-and-movers-in-ranchi"
                title="IBA Approved Packers and Movers in Ranchi"
                className="bg-[#ff6a28] hover:bg-[#ea580c] text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors"
              >
                IBA Approved Movers Guide &rarr;
              </Link>
              <Link
                href="/iba-approved-packers-and-movers-bill-format"
                title="IBA Approved Packers and Movers Bill Format for Bank Claims"
                className="bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors"
              >
                View IBA Bill Format
              </Link>
            </div>
          </div>

          <div className="lg:col-span-5 space-y-5">
            <div className="rounded-2xl overflow-hidden border border-white/15 shadow-2xl bg-[#09182d]">
              <div className="relative h-60 w-full">
                <Image
                  src="/images/door-to-door-delivery-truck-jharkhand.webp"
                  alt="IBA Approved Moving Truck Delivery - Shree Ashirwad Packers Jharkhand"
                  title="IBA Approved Moving Truck Delivery in Jharkhand"
                  fill
                  sizes="(max-width: 1024px) 100vw, 40vw"
                  className="object-cover"
                />
              </div>
              <div className="p-4 flex items-center gap-3">
                <Shield className="w-7 h-7 text-emerald-400 shrink-0" />
                <div>
                  <strong className="block text-sm text-white">
                    Audit-Ready Claim Documentation
                  </strong>
                  <span className="text-xs text-slate-300">
                    Accepted by SBI, PNB, BOB, Canara, Railways, SAIL &amp; Coal
                    India
                  </span>
                </div>
              </div>
            </div>

            <div className="relative h-48 w-full rounded-2xl overflow-hidden border border-white/15 shadow-xl">
              <Image
                src="/images/safe-transit-container-truck-ranchi.webp"
                alt="Safe Transit Closed Container Truck Ranchi - Shree Ashirwad Packers"
                title="Safe Transit Closed Container Truck in Ranchi"
                fill
                sizes="(max-width: 1024px) 100vw, 40vw"
                className="object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      {/* 7. TRANSPARENT PRICING MATRIX + FACTORS */}
      <section id="pricing" className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Transparent Shifting Charges
            </span>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-[#0f223d] mt-1">
              Packers and Movers Charges &amp; Rate Card in Ranchi
            </h2>
            <p className="text-slate-600 mt-2 text-sm sm:text-base">
              Upfront, binding written quotations with zero hidden fees on
              moving day.
            </p>
          </div>

          <div className="overflow-x-auto rounded-2xl border border-slate-200 shadow-sm mb-6">
            <table className="w-full text-left border-collapse min-w-[760px]">
              <thead>
                <tr className="bg-[#0f223d] text-white text-sm">
                  <th className="p-4 font-bold">Shifting Type &amp; Volume</th>
                  <th className="p-4 font-bold">Local (Within Ranchi)</th>
                  <th className="p-4 font-bold">Domestic Intercity</th>
                  <th className="p-4 font-bold">Materials &amp; Labor</th>
                  <th className="p-4 font-bold">Included Services</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-200 text-sm">
                {[
                  [
                    "1 BHK Household Shifting",
                    "₹3,500 – ₹6,500",
                    "₹8,000 – ₹18,000",
                    "Included",
                    "Doorstep pickup, 5-ply cartons, loading, transit & unloading",
                  ],
                  [
                    "2 BHK Household Shifting",
                    "₹5,500 – ₹10,500",
                    "₹14,000 – ₹26,000",
                    "Included",
                    "Full 4-layer bubble packing, furniture dismantling & reassembly",
                  ],
                  [
                    "3 BHK Family Home Shifting",
                    "₹9,000 – ₹16,000",
                    "₹20,000 – ₹38,000",
                    "Included",
                    "Dedicated supervisor, appliance wraps & priority container",
                  ],
                  [
                    "4 BHK / Duplex Villa",
                    "₹14,000 – ₹24,000",
                    "₹28,000 – ₹55,000",
                    "Included",
                    "Custom wooden crating, heavy almirah & multi-crew team",
                  ],
                  [
                    "Two-Wheeler / Bike Transport",
                    "₹1,500 – ₹2,500",
                    "₹3,500 – ₹6,500",
                    "Included",
                    "Foam & bubble wrap, fuel drainage & hydraulic ramp loading",
                  ],
                  [
                    "Car / Four-Wheeler Transport",
                    "₹2,500 – ₹4,000",
                    "₹8,500 – ₹18,000",
                    "Included",
                    "Closed car carrier, wheel locks & transit insurance support",
                  ],
                ].map(([type, local, inter, mat, inc]) => (
                  <tr key={type} className="hover:bg-slate-50">
                    <td className="p-4 font-bold text-[#0f223d]">{type}</td>
                    <td className="p-4 font-extrabold text-emerald-700">
                      {local}
                    </td>
                    <td className="p-4 font-extrabold text-[#ea580c]">
                      {inter}
                    </td>
                    <td className="p-4">
                      <span className="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                        {mat}
                      </span>
                    </td>
                    <td className="p-4 text-slate-600">{inc}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-3 bg-slate-50 border border-slate-200 rounded-xl p-5 mb-7 text-xs sm:text-sm text-slate-700">
            <div>
              <strong className="text-[#0f223d]">• Distance &amp; Route:</strong>{" "}
              Intercity freight depends on highway kilometers, toll plazas, and
              dedicated vs. shared container selection.
            </div>
            <div>
              <strong className="text-[#0f223d]">• Floor &amp; Elevator:</strong>{" "}
              Ground floor or service lift access keeps labor cost minimal;
              high-floor staircase carries require extra crew.
            </div>
            <div>
              <strong className="text-[#0f223d]">• Packing Grade:</strong>{" "}
              Standard 3-layer bubble/corrugated vs. 5-layer waterproof + custom
              wooden crating for LED TVs and glass tops.
            </div>
            <div>
              <strong className="text-[#0f223d]">• Transit Insurance:</strong>{" "}
              Optional all-risk coverage at 1.5%–3% of declared goods value with
              official insurer policy certificate.
            </div>
          </div>

          <div className="flex flex-wrap justify-center gap-3">
            <Link
              href="/packers-and-movers-cost-calculator"
              title="House Shifting Cost Calculator - Shree Ashirwad Packers"
              className="px-5 py-2.5 rounded-full bg-[#0f223d] text-white font-bold text-sm hover:bg-[#1a365d]"
            >
              House Shifting Cost Calculator &rarr;
            </Link>
            <Link
              href="/bike-transport-charges-calculator"
              title="Bike Transport Charges Calculator India"
              className="px-5 py-2.5 rounded-full bg-[#ff6a28] text-white font-bold text-sm hover:bg-[#ea580c]"
            >
              Bike Transport Charges Calculator &rarr;
            </Link>
            <Link
              href="/car-transportation-cost-calculator"
              title="Car Transportation Cost Calculator India"
              className="px-5 py-2.5 rounded-full bg-slate-100 text-[#0f223d] border border-slate-300 font-bold text-sm hover:bg-slate-200"
            >
              Car Transport Cost Calculator &rarr;
            </Link>
          </div>
        </div>
      </section>

      {/* 8. HYPER-LOCAL RANCHI & 24 JHARKHAND DISTRICTS */}
      <section id="service-areas" className="py-16 bg-slate-50 border-y border-slate-200">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Local Ranchi &amp; State-Wide Coverage
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0f223d] mt-1">
              Serving Every Ranchi Locality &amp; All 24 Districts of Jharkhand
            </h2>
          </div>

          {/* 3 Visual Industrial & Regional Hub Cards */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            {[
              {
                title: "Bokaro Steel City Branch",
                sub: "Sector 12/A Branch • SAIL / BSL Transfers",
                href: "/packers-and-movers-in-bokaro",
                img: "/images/wooden-furniture-wrapping-bokaro.webp",
                alt: "Packers and Movers in Bokaro Steel City - Shree Ashirwad Packers",
              },
              {
                title: "Dhanbad Coal Belt Hub",
                sub: "Hirapur, Saraidhela, Jharia • BCCL / IIT-ISM",
                href: "/packers-and-movers-in-dhanbad",
                img: "/images/complete-household-packing-dhanbad.webp",
                alt: "Packers and Movers in Dhanbad - Shree Ashirwad Packers",
              },
              {
                title: "Jamshedpur Industrial Hub",
                sub: "Bistupur, Sakchi, Adityapur • Tata Steel Corridor",
                href: "/packers-and-movers-in-jamshedpur",
                img: "/images/office-equipment-secure-packing-jamshedpur.webp",
                alt: "Packers and Movers in Jamshedpur - Shree Ashirwad Packers",
              },
            ].map((hub) => (
              <Link
                key={hub.href}
                href={hub.href}
                title={`${hub.title} - Shree Ashirwad Packers and Movers`}
                className="group relative h-52 rounded-2xl overflow-hidden shadow-md block"
              >
                <Image
                  src={hub.img}
                  alt={hub.alt}
                  title={hub.title}
                  fill
                  sizes="(max-width: 768px) 100vw, 33vw"
                  className="object-cover group-hover:scale-105 transition-transform duration-300"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-[#09182d]/95 via-[#09182d]/40 to-transparent flex flex-col justify-end p-5 text-white">
                  <h3 className="text-lg font-extrabold">{hub.title}</h3>
                  <p className="text-xs text-amber-300 font-semibold">
                    {hub.sub}
                  </p>
                </div>
              </Link>
            ))}
          </div>

          <div className="mb-8">
            <h3 className="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-1.5">
              <MapPin className="w-4 h-4 text-[#ff6a28]" />
              Major Ranchi Localities
            </h3>
            <div className="flex flex-wrap gap-2.5">
              {RANCHI_LOCALITIES.map((loc) =>
                loc.href ? (
                  <Link
                    key={loc.name}
                    href={loc.href}
                    title={`Packers and Movers in ${loc.name}, Ranchi`}
                    className="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-[#0f223d] hover:border-[#ff6a28] hover:text-[#ff6a28] transition-colors"
                  >
                    {loc.name}
                  </Link>
                ) : (
                  <span
                    key={loc.name}
                    className="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-[#0f223d]"
                  >
                    {loc.name}
                  </span>
                )
              )}
              <Link
                href="/tempo-service-in-ranchi"
                title="Tempo & Chota Hathi Service in Ranchi"
                className="px-4 py-2 rounded-xl bg-orange-50 border border-orange-200 text-sm font-bold text-[#ea580c] hover:bg-orange-100"
              >
                Tempo / Chota Hathi Service Ranchi
              </Link>
              <Link
                href="/ranchi-neighbourhoods-guide"
                title="Complete Ranchi Neighbourhoods & Relocation Access Guide"
                className="px-4 py-2 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#0f223d] hover:border-[#ff6a28] hover:text-[#ff6a28] transition-colors"
              >
                Ranchi Neighbourhoods Guide &rarr;
              </Link>
            </div>
          </div>

          <div>
            <h3 className="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-1.5">
              <MapPin className="w-4 h-4 text-[#ff6a28]" />
              24 Jharkhand District Hubs (Including Bokaro Branch)
            </h3>
            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5">
              {JHARKHAND_CITIES.map((city) => (
                <Link
                  key={city.href}
                  href={city.href}
                  title={`Packers and Movers in ${city.name}, Jharkhand`}
                  className="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:border-[#ff6a28] hover:text-[#ff6a28] text-center transition-colors"
                >
                  {city.name}
                </Link>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 9. ALL 6 VERIFIED GOOGLE REVIEWS */}
      <section className="py-16 bg-[#0b1528] text-white">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Authentic Customer Feedback
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-white mt-1">
              4.9★ Rated on Google My Business (703+ Reviews)
            </h2>
            <p className="text-slate-300 mt-2 text-sm sm:text-base">
              Real shifting experiences shared by families, bank officers,
              doctors, corporate executives, and defense personnel across
              Jharkhand.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {REVIEWS.map((r) => (
              <div
                key={r.name}
                className="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col"
              >
                <div className="flex items-center gap-3 mb-4">
                  <div className="w-11 h-11 rounded-full bg-[#ff6a28] text-white font-bold flex items-center justify-center shrink-0">
                    {r.initials}
                  </div>
                  <div>
                    <div className="font-bold text-white text-sm">{r.name}</div>
                    <div className="text-xs text-slate-400">{r.route}</div>
                  </div>
                </div>
                <div className="text-amber-400 text-sm mb-2">★★★★★</div>
                <p className="text-sm text-slate-200 leading-relaxed flex-1 italic">
                  &ldquo;{r.text}&rdquo;
                </p>
                <div className="mt-4 pt-3 border-t border-white/10 text-xs font-bold text-emerald-400">
                  ✓ {r.date}
                </div>
              </div>
            ))}
          </div>

          <div className="text-center mt-8">
            <a
              href={SITE_CONFIG.ranchiHQ.gbpUrl}
              target="_blank"
              rel="noopener noreferrer"
              title="Read All 703+ Verified Google Reviews for Shree Ashirwad Packers"
              className="inline-flex items-center gap-2 bg-white text-[#0f223d] hover:bg-slate-100 font-extrabold px-6 py-3 rounded-full text-sm shadow-lg transition-colors"
            >
              <span>Read All 703+ Google Reviews on Google Maps &rarr;</span>
            </a>
          </div>
        </div>
      </section>

      {/* 10. 5-STEP MOVING PROCESS (HOW IT WORKS — Restored) */}
      <section id="how-it-works" className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center max-w-3xl mx-auto mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Step-by-Step Moving Experience
            </span>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-[#0f223d] mt-1">
              How Our 5-Step Relocation Process Works
            </h2>
            <p className="text-slate-600 mt-2 text-sm sm:text-base">
              A disciplined 5-phase methodology refined over 15+ years to ensure
              punctual pickup, zero damage, and smooth room setup.
            </p>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-10">
            {PROCESS_STEPS.map((s) => (
              <div
                key={s.step}
                className="relative bg-slate-50 border border-slate-200 rounded-2xl p-5 text-center flex flex-col items-center"
              >
                <span className="w-8 h-8 rounded-full bg-[#ff6a28] text-white font-extrabold text-sm flex items-center justify-center mb-3 shadow">
                  {s.step}
                </span>
                <s.icon className="w-7 h-7 text-[#0f223d] mb-2" />
                <h3 className="text-sm font-extrabold text-[#0f223d] mb-2">
                  {s.title}
                </h3>
                <p className="text-xs text-slate-600 leading-relaxed">
                  {s.desc}
                </p>
              </div>
            ))}
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="relative h-64 rounded-2xl overflow-hidden shadow-md">
              <Image
                src="/images/household-goods-truck-loading-ranchi.webp"
                alt="Systematic Container Loading - Shree Ashirwad Packers Ranchi"
                title="Systematic Household Goods Container Loading in Ranchi"
                fill
                sizes="(max-width: 768px) 100vw, 50vw"
                className="object-cover"
              />
              <div className="absolute bottom-0 inset-x-0 bg-[#09182d]/85 text-white text-xs font-semibold text-center py-2.5 px-4">
                Trained Loading Crew Stacking Household Goods Securely
              </div>
            </div>
            <div className="relative h-64 rounded-2xl overflow-hidden shadow-md">
              <Image
                src="/images/unpacking-and-setup-service-ranchi.webp"
                alt="Unpacking and Room Setup Service - Shree Ashirwad Packers"
                title="Doorstep Unpacking and Room Setup Service in Ranchi"
                fill
                sizes="(max-width: 768px) 100vw, 50vw"
                className="object-cover"
              />
              <div className="absolute bottom-0 inset-x-0 bg-[#09182d]/85 text-white text-xs font-semibold text-center py-2.5 px-4">
                Room-by-Room Unpacking and Furniture Reassembly
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 11. ALL 10 DETAILED FAQS (Zero-JS Native Accessible Accordion) */}
      <section id="faq" className="py-16 bg-slate-50 border-t border-slate-200">
        <div className="max-w-4xl mx-auto px-4">
          <div className="text-center mb-10">
            <span className="text-xs font-bold uppercase tracking-wider text-[#ff6a28]">
              Got Questions? We Have Answers
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0f223d] mt-1">
              Frequently Asked Questions About Shifting in Ranchi &amp;
              Jharkhand
            </h2>
          </div>

          <div className="space-y-3">
            {HOME_FAQS.map((faq) => (
              <details
                key={faq.q}
                className="group bg-white rounded-2xl border border-slate-200 p-5 open:border-orange-300 open:shadow-md transition-all"
              >
                <summary className="font-bold text-[#0f223d] text-base cursor-pointer list-none flex items-center justify-between gap-4">
                  <span>{faq.q}</span>
                  <span className="text-[#ff6a28] font-extrabold text-xl group-open:rotate-45 transition-transform">
                    +
                  </span>
                </summary>
                <p className="mt-3 text-sm text-slate-600 leading-relaxed">
                  {faq.a}
                </p>
              </details>
            ))}
          </div>
        </div>
      </section>

      {/* 12. FINAL CTA BANNER */}
      <section className="py-12 bg-gradient-to-r from-[#ff6a28] to-[#ea580c] text-white">
        <div className="max-w-5xl mx-auto px-4 text-center">
          <h2 className="text-2xl sm:text-3xl font-extrabold mb-2">
            Planning a Move in Ranchi or Anywhere in Jharkhand?
          </h2>
          <p className="text-orange-100 mb-6 text-sm sm:text-base">
            Get a free on-site or video survey and a binding IBA-approved
            written quotation today.
          </p>
          <div className="flex flex-wrap justify-center gap-4">
            <a
              href={`tel:${SITE_CONFIG.phoneRaw}`}
              title={`Call Shree Ashirwad Packers: ${SITE_CONFIG.phone}`}
              className="inline-flex items-center gap-2 bg-white text-[#ea580c] font-extrabold px-7 py-3.5 rounded-full shadow-lg hover:bg-slate-100 transition-colors"
            >
              <Phone className="w-5 h-5" />
              <span>Call {SITE_CONFIG.phone}</span>
            </a>
            <a
              href={SITE_CONFIG.whatsappLink}
              target="_blank"
              rel="noopener noreferrer"
              title="Get Free Moving Quote on WhatsApp"
              className="inline-flex items-center gap-2 bg-[#0f223d] text-white font-extrabold px-7 py-3.5 rounded-full shadow-lg hover:bg-[#1a365d] transition-colors"
            >
              <MessageCircle className="w-5 h-5 text-emerald-400" />
              <span>WhatsApp Free Quote</span>
            </a>
          </div>
        </div>
      </section>
    </main>
  );
}
