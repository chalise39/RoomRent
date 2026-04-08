import { useState } from "react";
import { useNavigate } from "react-router";
import { Search, SlidersHorizontal, MapPin, Eye, Coins, Star, Grid3X3, List, ChevronDown, X } from "lucide-react";
import { PROPERTIES } from "../../data/mockData";

const propertyTypes = ["All", "Apartment", "House", "Villa", "Land", "Commercial"];
const locations = ["All Locations", "Kathmandu", "Lalitpur", "Bhaktapur", "Pokhara", "Biratnagar"];
const priceRanges = ["Any Price", "Under 50L", "50L - 1Cr", "1Cr - 2Cr", "Above 2Cr"];
const sortOptions = ["Newest First", "Price: Low to High", "Price: High to Low", "Most Viewed"];

export function WebBrowse() {
  const navigate = useNavigate();
  const [selectedType, setSelectedType] = useState("All");
  const [selectedLocation, setSelectedLocation] = useState("All Locations");
  const [viewMode, setViewMode] = useState<"grid" | "list">("grid");
  const [showFilters, setShowFilters] = useState(false);
  const [searchQuery, setSearchQuery] = useState("");

  const filtered = PROPERTIES.filter((p) => {
    const matchType = selectedType === "All" || p.type === selectedType;
    const matchSearch = !searchQuery || p.title.toLowerCase().includes(searchQuery.toLowerCase()) || p.location.toLowerCase().includes(searchQuery.toLowerCase());
    return matchType && matchSearch;
  });

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      {/* Page header */}
      <div className="mb-6">
        <h1 className="text-slate-900" style={{ fontSize: "24px", fontWeight: 700 }}>Browse Properties</h1>
        <p className="text-slate-500" style={{ fontSize: "14px" }}>Showing {filtered.length} properties across Nepal</p>
      </div>

      {/* Search + Filter bar */}
      <div className="bg-white border border-slate-200 rounded-xl p-3 mb-5 flex flex-col sm:flex-row gap-3">
        <div className="flex-1 flex items-center gap-2 bg-slate-50 rounded-lg px-3 py-2">
          <Search size={15} className="text-slate-400" />
          <input
            type="text"
            placeholder="Search location, property..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="flex-1 bg-transparent outline-none text-slate-700 placeholder:text-slate-400"
            style={{ fontSize: "14px" }}
          />
          {searchQuery && (
            <button onClick={() => setSearchQuery("")}><X size={14} className="text-slate-400" /></button>
          )}
        </div>
        <select
          value={selectedLocation}
          onChange={(e) => setSelectedLocation(e.target.value)}
          className="bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border-0"
          style={{ fontSize: "14px" }}
        >
          {locations.map((l) => <option key={l}>{l}</option>)}
        </select>
        <select className="bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border-0" style={{ fontSize: "14px" }}>
          {priceRanges.map((p) => <option key={p}>{p}</option>)}
        </select>
        <button
          onClick={() => setShowFilters(!showFilters)}
          className="flex items-center gap-2 bg-slate-900 text-white rounded-lg px-4 py-2 hover:bg-slate-800 transition-colors"
          style={{ fontSize: "13px", fontWeight: 600 }}
        >
          <SlidersHorizontal size={14} />
          Filters
        </button>
      </div>

      {/* Advanced filters */}
      {showFilters && (
        <div className="bg-white border border-slate-200 rounded-xl p-4 mb-5">
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
              <label className="text-slate-600 mb-1 block" style={{ fontSize: "12px", fontWeight: 600 }}>Min Bedrooms</label>
              <select className="w-full bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border border-slate-200" style={{ fontSize: "13px" }}>
                <option>Any</option>
                <option>1+</option>
                <option>2+</option>
                <option>3+</option>
                <option>4+</option>
              </select>
            </div>
            <div>
              <label className="text-slate-600 mb-1 block" style={{ fontSize: "12px", fontWeight: 600 }}>Min Area (sqft)</label>
              <select className="w-full bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border border-slate-200" style={{ fontSize: "13px" }}>
                <option>Any</option>
                <option>500+</option>
                <option>1000+</option>
                <option>2000+</option>
              </select>
            </div>
            <div>
              <label className="text-slate-600 mb-1 block" style={{ fontSize: "12px", fontWeight: 600 }}>Purpose</label>
              <select className="w-full bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border border-slate-200" style={{ fontSize: "13px" }}>
                <option>Sale & Rent</option>
                <option>For Sale</option>
                <option>For Rent</option>
              </select>
            </div>
            <div>
              <label className="text-slate-600 mb-1 block" style={{ fontSize: "12px", fontWeight: 600 }}>Sort By</label>
              <select className="w-full bg-slate-50 rounded-lg px-3 py-2 text-slate-700 outline-none border border-slate-200" style={{ fontSize: "13px" }}>
                {sortOptions.map((s) => <option key={s}>{s}</option>)}
              </select>
            </div>
          </div>
        </div>
      )}

      <div className="flex flex-col lg:flex-row gap-5">
        {/* Sidebar filters */}
        <div className="hidden lg:block w-60 shrink-0">
          <div className="bg-white border border-slate-200 rounded-xl p-4 sticky top-24">
            <h3 className="text-slate-900 mb-3" style={{ fontSize: "14px", fontWeight: 600 }}>Property Type</h3>
            <div className="space-y-1">
              {propertyTypes.map((type) => (
                <button
                  key={type}
                  onClick={() => setSelectedType(type)}
                  className={`w-full text-left px-3 py-2 rounded-lg transition-colors ${
                    selectedType === type
                      ? "bg-red-50 text-red-600"
                      : "text-slate-600 hover:bg-slate-50"
                  }`}
                  style={{ fontSize: "13px", fontWeight: selectedType === type ? 600 : 400 }}
                >
                  {type}
                  <span className="float-right text-slate-400" style={{ fontSize: "11px" }}>
                    {type === "All" ? PROPERTIES.length : PROPERTIES.filter(p => p.type === type).length}
                  </span>
                </button>
              ))}
            </div>

            <div className="border-t border-slate-100 mt-4 pt-4">
              <h3 className="text-slate-900 mb-3" style={{ fontSize: "14px", fontWeight: 600 }}>Price Range</h3>
              <div className="space-y-2">
                <input type="range" className="w-full accent-red-600" min={0} max={100} defaultValue={80} />
                <div className="flex justify-between text-slate-500" style={{ fontSize: "11px" }}>
                  <span>NPR 0</span>
                  <span>NPR 5Cr</span>
                </div>
              </div>
            </div>

            <div className="border-t border-slate-100 mt-4 pt-4">
              <h3 className="text-slate-900 mb-3" style={{ fontSize: "14px", fontWeight: 600 }}>Features</h3>
              <div className="space-y-2">
                {["Parking", "Lift", "24/7 Water", "Garden", "Security"].map((f) => (
                  <label key={f} className="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" className="accent-red-600 rounded" />
                    <span className="text-slate-600" style={{ fontSize: "13px" }}>{f}</span>
                  </label>
                ))}
              </div>
            </div>
          </div>
        </div>

        {/* Main content */}
        <div className="flex-1">
          {/* Type pills (mobile) */}
          <div className="flex gap-2 overflow-x-auto pb-2 mb-4 lg:hidden">
            {propertyTypes.map((type) => (
              <button
                key={type}
                onClick={() => setSelectedType(type)}
                className={`shrink-0 px-3 py-1.5 rounded-full border transition-colors ${
                  selectedType === type
                    ? "bg-red-600 text-white border-red-600"
                    : "bg-white text-slate-600 border-slate-200"
                }`}
                style={{ fontSize: "12px", fontWeight: 500 }}
              >
                {type}
              </button>
            ))}
          </div>

          {/* Toolbar */}
          <div className="flex items-center justify-between mb-4">
            <span className="text-slate-600" style={{ fontSize: "13px" }}>
              <strong>{filtered.length}</strong> properties found
            </span>
            <div className="flex items-center gap-2">
              <button
                onClick={() => setViewMode("grid")}
                className={`p-2 rounded-lg ${viewMode === "grid" ? "bg-red-50 text-red-600" : "text-slate-400 hover:bg-slate-100"}`}
              >
                <Grid3X3 size={16} />
              </button>
              <button
                onClick={() => setViewMode("list")}
                className={`p-2 rounded-lg ${viewMode === "list" ? "bg-red-50 text-red-600" : "text-slate-400 hover:bg-slate-100"}`}
              >
                <List size={16} />
              </button>
            </div>
          </div>

          {/* Property grid/list */}
          {viewMode === "grid" ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
              {filtered.map((p) => (
                <div
                  key={p.id}
                  onClick={() => navigate(`/web/property/${p.id}`)}
                  className="bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer group"
                >
                  <div className="relative h-44 overflow-hidden">
                    <img src={p.image} alt={p.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                    {p.featured && (
                      <div className="absolute top-2 left-2 bg-amber-400 text-white px-2 py-0.5 rounded-md flex items-center gap-1" style={{ fontSize: "11px", fontWeight: 600 }}>
                        <Star size={10} fill="white" /> Featured
                      </div>
                    )}
                    <div className="absolute top-2 right-2 bg-white/90 text-slate-700 px-2 py-0.5 rounded-md" style={{ fontSize: "11px", fontWeight: 600 }}>{p.type}</div>
                  </div>
                  <div className="p-3">
                    <h3 className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{p.title}</h3>
                    <div className="flex items-center gap-1 text-slate-500 mt-1" style={{ fontSize: "12px" }}><MapPin size={11} />{p.location}</div>
                    <div className="flex items-center justify-between mt-2">
                      <span className="text-red-600" style={{ fontSize: "15px", fontWeight: 700 }}>{p.priceLabel}</span>
                    </div>
                    <div className="flex items-center justify-between mt-2 pt-2 border-t border-slate-100">
                      <span className="text-slate-400 flex items-center gap-1" style={{ fontSize: "11px" }}><Eye size={11} />{p.views} views</span>
                      <div className="bg-amber-50 border border-amber-200 rounded-md px-2 py-0.5 flex items-center gap-1" style={{ fontSize: "11px", fontWeight: 600, color: "#b45309" }}>
                        <Coins size={10} /> 2 coins
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <div className="space-y-3">
              {filtered.map((p) => (
                <div
                  key={p.id}
                  onClick={() => navigate(`/web/property/${p.id}`)}
                  className="bg-white rounded-xl border border-slate-200 hover:shadow-md transition-all cursor-pointer flex overflow-hidden"
                >
                  <div className="w-40 sm:w-56 shrink-0 overflow-hidden">
                    <img src={p.image} alt={p.title} className="w-full h-full object-cover" />
                  </div>
                  <div className="p-4 flex-1">
                    <div className="flex items-start justify-between">
                      <div>
                        <h3 className="text-slate-900" style={{ fontSize: "15px", fontWeight: 600 }}>{p.title}</h3>
                        <div className="flex items-center gap-1 text-slate-500 mt-1" style={{ fontSize: "12px" }}><MapPin size={11} />{p.location}</div>
                      </div>
                      <span className="text-red-600" style={{ fontSize: "17px", fontWeight: 700 }}>{p.priceLabel}</span>
                    </div>
                    {p.bedrooms > 0 && (
                      <div className="flex items-center gap-3 mt-2 text-slate-500" style={{ fontSize: "12px" }}>
                        <span>{p.bedrooms} Bed</span> <span>•</span>
                        <span>{p.bathrooms} Bath</span> <span>•</span>
                        <span>{p.area.toLocaleString()} sqft</span>
                      </div>
                    )}
                    <div className="flex items-center justify-between mt-3">
                      <span className="flex items-center gap-1 text-slate-400" style={{ fontSize: "11px" }}><Eye size={11} />{p.views} views • {p.postedAgo}</span>
                      <div className="bg-amber-50 border border-amber-200 rounded-md px-2 py-0.5 flex items-center gap-1" style={{ fontSize: "11px", fontWeight: 600, color: "#b45309" }}>
                        <Coins size={10} /> 2 coins to view
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}

          {/* Pagination */}
          <div className="flex items-center justify-center gap-2 mt-8">
            <button className="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50" style={{ fontSize: "13px" }}>Prev</button>
            {[1, 2, 3, 4, 5].map((n) => (
              <button
                key={n}
                className={`w-9 h-9 rounded-lg ${n === 1 ? "bg-red-600 text-white" : "bg-white border border-slate-200 text-slate-600 hover:bg-slate-50"}`}
                style={{ fontSize: "13px" }}
              >
                {n}
              </button>
            ))}
            <button className="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50" style={{ fontSize: "13px" }}>Next</button>
          </div>
        </div>
      </div>
    </div>
  );
}
