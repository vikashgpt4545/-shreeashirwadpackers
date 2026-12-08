"use client";

import { useEffect } from "react";

export function ConversionTracker() {
  useEffect(() => {
    function onDocClick(e: MouseEvent) {
      const target = e.target as HTMLElement | null;
      const anchor = target?.closest("a[href]") as HTMLAnchorElement | null;
      if (!anchor) return;

      const href = anchor.getAttribute("href") || "";
      const w = window as unknown as {
        gtag?: (...args: unknown[]) => void;
      };
      if (typeof w.gtag !== "function") return;

      if (href.startsWith("tel:")) {
        w.gtag("event", "call_click", {
          event_category: "cta",
          event_label: window.location.pathname,
          value: 1,
        });
      } else if (href.includes("wa.me") || href.includes("whatsapp.com")) {
        w.gtag("event", "whatsapp_click", {
          event_category: "cta",
          event_label: window.location.pathname,
          value: 1,
        });
      }
    }

    document.addEventListener("click", onDocClick);
    return () => document.removeEventListener("click", onDocClick);
  }, []);

  return null;
}
