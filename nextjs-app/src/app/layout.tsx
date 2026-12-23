import type { Metadata, Viewport } from "next";
import { Outfit } from "next/font/google";
import { GoogleAnalytics } from "@next/third-parties/google";
import Script from "next/script";
import { Header } from "@/components/layout/Header";
import { Footer } from "@/components/layout/Footer";
import { ConversionTracker } from "@/components/seo/ConversionTracker";
import { SITE_CONFIG } from "@/data/site-config";
import "./globals.css";
import "../../public/assets/css/legacy-style.css";

const outfit = Outfit({
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800"],
  display: "swap",
  variable: "--font-outfit",
});

export const viewport: Viewport = {
  width: "device-width",
  initialScale: 1,
  maximumScale: 5,
  themeColor: "#0f223d",
};

export const metadata: Metadata = {
  metadataBase: new URL(SITE_CONFIG.domain),
  title: {
    default: "Packers and Movers in Ranchi | Shree Ashirwad (IBA Approved)",
    template: "%s",
  },
  description:
    "Top packers and movers in Ranchi by Shree Ashirwad. Safe household & vehicle shifting from ₹3,500 with IBA-approved bills & 4.9★ rating. Call 9835565233.",
  keywords:
    "packers and movers in ranchi, Packers and Movers Ranchi, movers and packers ranchi, packers movers ranchi, packers movers in ranchi, best packers and movers in ranchi, top packers and movers in ranchi, movers and packers in ranchi, packers and movers in ranchi jharkhand, ranchi packers and movers contact number, iba approved packers and movers in ranchi, packers and movers charges in ranchi, packers and movers ranchi price list",
  icons: {
    icon: [
      { url: "/favicon.ico" },
      { url: "/assets/images/favicon.png", type: "image/png" },
    ],
    shortcut: "/favicon.ico",
    apple: "/assets/images/favicon.png",
  },
  verification: {
    google: SITE_CONFIG.analytics.gscVerification,
  },
  robots: {
    index: true,
    follow: true,
    googleBot: {
      index: true,
      follow: true,
      "max-image-preview": "large",
      "max-snippet": -1,
      "max-video-preview": -1,
    },
  },
  openGraph: {
    locale: "en_IN",
    type: "website",
    siteName: SITE_CONFIG.businessName,
    images: [
      {
        url: "/images/shree-ashirwad-verified-moving-truck-jharkhand.webp",
        width: 1200,
        height: 630,
        alt: SITE_CONFIG.businessName,
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
  },
  other: {
    "geo.region": "IN-JH",
    "geo.placename": "Ranchi",
    "geo.position": `${SITE_CONFIG.ranchiHQ.lat};${SITE_CONFIG.ranchiHQ.lng}`,
    ICBM: `${SITE_CONFIG.ranchiHQ.lat}, ${SITE_CONFIG.ranchiHQ.lng}`,
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" className={outfit.variable}>
      <body className="font-sans antialiased bg-slate-50 text-slate-900 min-h-screen flex flex-col">
        <Header />
        <div className="flex-1">{children}</div>
        <Footer />
        <ConversionTracker />

        {/* GA4 (G-MH5VFVB7R6) */}
        <GoogleAnalytics gaId={SITE_CONFIG.analytics.ga4Id} />

        {/* Google Ads Conversion Tag (AW-11099301221) */}
        <Script id="google-ads-config" strategy="afterInteractive">
          {`window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('config', '${SITE_CONFIG.analytics.googleAdsId}');`}
        </Script>
      </body>
    </html>
  );
}
