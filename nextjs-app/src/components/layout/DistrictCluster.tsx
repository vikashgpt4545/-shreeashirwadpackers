import React from "react";
import Link from "next/link";
import clustersData from "@/data/jharkhand-clusters.json";

interface ClusterChild {
  slug: string;
  name: string;
  url: string;
}

interface DistrictClusterItem {
  name: string;
  url: string;
  children: ClusterChild[];
}

const CLUSTERS = clustersData as Record<string, DistrictClusterItem>;

export function DistrictCluster({ currentSlug }: { currentSlug?: string }) {
  if (!currentSlug) return null;

  // Match if currentSlug is a district or one of its children
  let matchedDistrict: DistrictClusterItem | null = null;
  for (const [key, dist] of Object.entries(CLUSTERS)) {
    if (
      currentSlug === `packers-and-movers-in-${key}` ||
      dist.children.some((c) => currentSlug === `packers-and-movers-in-${c.slug}`)
    ) {
      matchedDistrict = dist;
      break;
    }
  }

  if (!matchedDistrict || matchedDistrict.children.length === 0) return null;

  return (
    <section className="bg-slate-100 border-t border-slate-200 py-10">
      <div className="max-w-7xl mx-auto px-4">
        <div className="flex flex-wrap items-center justify-between gap-2 mb-4">
          <h2 className="text-lg sm:text-xl font-bold text-[#0f223d]">
            Nearby Areas Served in {matchedDistrict.name} District
          </h2>
          <Link
            href={matchedDistrict.url}
            title={`Packers and Movers in ${matchedDistrict.name} Hub`}
            className="text-sm font-semibold text-[#ff6a28] hover:underline"
          >
            {matchedDistrict.name} Hub &rarr;
          </Link>
        </div>
        <div className="flex flex-wrap gap-2">
          {matchedDistrict.children.map((child) => (
            <Link
              key={child.slug}
              href={child.url}
              title={`Packers and Movers in ${child.name}, ${matchedDistrict.name}`}
              className="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#0f223d] hover:border-[#ff6a28] hover:text-[#ff6a28] transition-colors"
            >
              Packers and Movers in {child.name}
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
