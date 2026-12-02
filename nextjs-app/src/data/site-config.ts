export const SITE_CONFIG = {
  domain: "https://www.shreeashirwadpackers.com",
  businessName: "Shree Ashirwad Packers and Movers",
  shortName: "Shree Ashirwad Packers",
  tagline: "Packers & Movers Jharkhand",
  phone: "+91 9835565233",
  phoneRaw: "+919835565233",
  phoneShort: "9835565233",
  whatsappLink:
    "https://wa.me/919835565233?text=Hello%20Shree%20Ashirwad%20Packers,%20I%20would%20like%20to%20get%20a%20free%20moving%20quote.",
  email: "enquiry@shreeashirwadpackers.com",
  rating: {
    score: "4.9",
    count: "703",
    display: "4.9/5 (703+ Reviews)",
  },
  experience: "15+ Years",
  relocationsCompleted: "25,000+",
  foundedYear: "2009",

  ranchiHQ: {
    name: "Shree Ashirwad Packers and Movers — Ranchi HQ",
    street: "Anandpuri Chowk, Vidyanagar Road, Harmu",
    city: "Ranchi",
    state: "Jharkhand",
    pincode: "834002",
    fullAddress:
      "Anandpuri Chowk, Vidyanagar Road, Harmu, Ranchi, Jharkhand - 834002",
    lat: 23.3639813,
    lng: 85.3090259,
    gbpUrl: "https://www.google.com/maps?cid=17894179374492933119",
    directionsUrl:
      "https://www.google.com/maps/dir/?api=1&destination=Shree+Ashirwad+Packers+and+Movers,+Anandpuri+Chowk,+Vidyanagar+Road,+Harmu,+Ranchi,+Jharkhand+834002",
  },

  bokaroBranch: {
    name: "Shree Ashirwad Packers and Movers — Bokaro Branch",
    street: "Plot no - 54/c, Post office sector - 12/A",
    city: "Bokaro",
    state: "Jharkhand",
    pincode: "827012",
    fullAddress:
      "Plot no - 54/c, Post office sector - 12/A, Bokaro, Jharkhand - 827012",
    lat: 23.6693,
    lng: 86.1511,
    directionsUrl:
      "https://www.google.com/maps/dir/?api=1&destination=Plot+no+-+54/c,+Post+office+sector+-+12/A,+Bokaro,+Jharkhand+827012",
  },

  social: {
    facebook: "https://www.facebook.com/profile.php?id=100087587272831",
    twitter: "https://twitter.com/ashirwad_packer",
    instagram: "https://www.instagram.com/shree_ashirwad_packersmovers/",
    youtube: "https://www.youtube.com/@shreeashirwadpackers",
    pinterest: "https://in.pinterest.com/ashirwadpackersandmovers/",
  },

  bank: {
    bankName: "Axis Bank, Upper Bazaar, Ranchi",
    accountHolder: "Shree Ashirwad Packers & Movers",
    accountNumber: "921020039005609",
    ifsc: "UTIB0004102",
    accountType: "Current Account",
    branch: "Upper Bazaar, Ranchi, Jharkhand",
  },

  analytics: {
    gscVerification: "4bS_SrvZhqlH-eGeSRLjjQWU_pRDn4MxrlNKiYnh2Go",
    ga4Id: "G-MH5VFVB7R6",
    googleAdsId: "AW-11099301221",
  },
} as const;

export const CORE_SERVICES = [
  {
    slug: "residential-shifting",
    name: "Residential Shifting",
    shortDesc:
      "Complete 1BHK–4BHK home shifting with 4-layer protective packing, dismantling & room-by-room reassembly.",
    image: "/images/residential-relocation-cartons-ranchi.webp",
  },
  {
    slug: "business-shifting",
    name: "Business Shifting",
    shortDesc:
      "Zero-downtime corporate office relocation, IT server rack moving, and modular workstation handling.",
    image: "/images/heavy-machinery-office-shifting-jharkhand.webp",
  },
  {
    slug: "vehicle-shifting",
    name: "Vehicle Shifting",
    shortDesc:
      "Enclosed hydraulic car carriers and wooden-crated two-wheeler bike transport pan-India.",
    image: "/images/car-transport-carrier-loading-jharkhand.webp",
  },
  {
    slug: "packing-and-unpacking",
    name: "Packing & Unpacking",
    shortDesc:
      "5-layer virgin bubble wrap, corrugated sheets, foam edge guards, and moisture-proof stretch film.",
    image: "/images/bubble-wrap-household-cartons-jharkhand.webp",
  },
  {
    slug: "loading-and-unloading-services",
    name: "Loading & Unloading",
    shortDesc:
      "Trained in-house heavy lifters, hydraulic ramps, moving dollies, and cargo ratchet straps.",
    image: "/images/professional-loading-crew-ranchi.webp",
  },
  {
    slug: "warehouse-service",
    name: "Warehouse Service",
    shortDesc:
      "24/7 CCTV-monitored, pest-controlled, moisture-free household & commercial storage in Ranchi & Bokaro.",
    image: "/images/commercial-goods-storage-warehouse-ranchi.webp",
  },
  {
    slug: "domestics-service",
    name: "Domestic Service",
    shortDesc:
      "Daily GPS-tracked closed container trucks connecting Jharkhand to Delhi, Kolkata, Patna, Bengaluru & Mumbai.",
    image: "/images/intercity-shifting-truck-loading-jharkhand.webp",
  },
  {
    slug: "international-service",
    name: "International Service",
    shortDesc:
      "Worldwide air and sea freight moving with customs documentation and ISPM-15 wooden crating.",
    image: "/images/waterproof-container-loading-jharkhand.webp",
  },
  {
    slug: "insurance-service",
    name: "Insurance Service",
    shortDesc:
      "Comprehensive all-risk transit insurance with transparent documentation and 7-day claim assistance.",
    image: "/images/safe-transit-container-truck-ranchi.webp",
  },
] as const;

export const JHARKHAND_CITIES = [
  { name: "Ranchi", href: "/" },
  { name: "Hazaribagh", href: "/packers-and-movers-in-hazaribagh" },
  { name: "Dhanbad", href: "/packers-and-movers-in-dhanbad" },
  { name: "Jamshedpur", href: "/packers-and-movers-in-jamshedpur" },
  { name: "Deoghar", href: "/packers-and-movers-in-deoghar" },
  { name: "Bokaro", href: "/packers-and-movers-in-bokaro" },
  { name: "Giridih", href: "/packers-and-movers-in-giridih" },
  { name: "Chaibasa", href: "/packers-and-movers-in-chaibasa" },
  { name: "Simdega", href: "/packers-and-movers-in-simdega" },
  { name: "Khunti", href: "/packers-and-movers-in-khunti" },
  { name: "Ramgarh", href: "/packers-and-movers-in-ramgarh" },
  {
    name: "Saraikela-Kharsawan",
    href: "/packers-and-movers-in-saraikela-kharsawan",
  },
  { name: "Pakur", href: "/packers-and-movers-in-pakur" },
  { name: "Koderma", href: "/packers-and-movers-in-koderma" },
  { name: "Chatra", href: "/packers-and-movers-in-chatra" },
  { name: "Godda", href: "/packers-and-movers-in-godda" },
  { name: "Latehar", href: "/packers-and-movers-in-latehar" },
  { name: "Palamu", href: "/packers-and-movers-in-palamu" },
  { name: "Dumka", href: "/packers-and-movers-in-dumka" },
  { name: "Gumla", href: "/packers-and-movers-in-gumla" },
  { name: "Jamtara", href: "/packers-and-movers-in-jamtara" },
  { name: "Gharwha", href: "/packers-and-movers-in-gharwha" },
  { name: "Daltonganj", href: "/packers-and-movers-in-daltonganj" },
  { name: "Lohardaga", href: "/packers-and-movers-in-lohardaga" },
] as const;
