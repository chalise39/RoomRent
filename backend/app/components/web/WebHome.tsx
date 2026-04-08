import { useNavigate } from "react-router";
import { Search, MapPin, Home, Building2, TreePine, Briefcase, Star, Eye, Coins, CheckCircle, ArrowRight, Zap, Phone, Edit } from "lucide-react";
import { PROPERTIES, COIN_PACKAGES, ACTION_COSTS } from "../../data/mockData";

const typeIcons: Record<string, React.ReactNode> = {
  Apartment: <Building2 size={16} />,
  Villa: <Home size={16} />,
  House: <Home size={16} />,
  Land: <TreePine size={16} />,
  Commercial: <Briefcase size={16} />,
};

function PropertyCard({ property, onClick }: { property: (typeof PROPERTIES)[0]; onClick: () => void }) {
  return (
    <div
      onClick={onClick}
      className="bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer group"
    >
      <div className="relative h-44 overflow-hidden">
        <img
          src={property.image}
          alt={property.title}
          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
        />
        {property.featured && (
          <div className="absolute top-2 left-2 bg-amber-400 text-white px-2 py-0.5 rounded-md flex items-center gap-1" style={{ fontSize: "11px", fontWeight: 600 }}>
            <Star size={10} fill="white" />
            Featured
          </div>
        )}
        <div className="absolute top-2 right-2 bg-white/90 backdrop-blur-sm text-slate-700 px-2 py-0.5 rounded-md" style={{ fontSize: "11px", fontWeight: 600 }}>
          {property.type}
        </div>
      </div>
      <div className="p-3">
        <h3 className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600, lineHeight: 1.3 }}>{property.title}</h3>
        <div className="flex items-center gap-1 text-slate-500 mt-1" style={{ fontSize: "12px" }}>
          <MapPin size={11} />
          {property.location}
        </div>
        <div className="flex items-center justify-between mt-2">
          <span className="text-red-600" style={{ fontSize: "15px", fontWeight: 700 }}>{property.priceLabel}</span>
          <div className="flex items-center gap-2 text-slate-400" style={{ fontSize: "11px" }}>
            <span className="flex items-center gap-0.5"><Eye size={11} /> {property.views}</span>
          </div>
        </div>
        {property.bedrooms > 0 && (
          <div className="flex items-center gap-3 mt-2 pt-2 border-t border-slate-100 text-slate-500" style={{ fontSize: "11px" }}>
            <span>{property.bedrooms} Bed</span>
            <span>•</span>
            <span>{property.bathrooms} Bath</span>
            <span>•</span>
            <span>{property.area.toLocaleString()} sqft</span>
          </div>
        )}
        <div className="mt-2 flex items-center justify-between">
          <span className="text-slate-400" style={{ fontSize: "11px" }}>{property.postedAgo}</span>
          <div className="bg-amber-50 border border-amber-200 rounded-md px-2 py-0.5 flex items-center gap-1" style={{ fontSize: "11px", fontWeight: 600, color: "#b45309" }}>
            <Coins size={10} />
            2 coins to view
          </div>
        </div>
      </div>
    </div>
  );
}

const stats = [
  { label: "Properties Listed", value: "4,231+", icon: Building2, color: "bg-red-50 text-red-600" },
  { label: "Active Users", value: "12,500+", icon: Home, color: "bg-blue-50 text-blue-600" },
  { label: "Districts Covered", value: "77", icon: MapPin, color: "bg-emerald-50 text-emerald-600" },
  { label: "Transactions/Day", value: "500+", icon: Coins, color: "bg-amber-50 text-amber-600" },
];

export function WebHome() {
  const navigate = useNavigate();

  return (
    <div>
      {/* Hero Section */}
      <div className="relative bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-white overflow-hidden">
        {/* Background pattern */}
        <div className="absolute inset-0 opacity-5">
          <div className="absolute inset-0" style={{
            backgroundImage: "radial-gradient(circle at 2px 2px, white 1px, transparent 0)",
            backgroundSize: "40px 40px"
          }}/>
        </div>
        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24">
          <div className="text-center max-w-3xl mx-auto">
            <div className="inline-flex items-center gap-2 bg-red-600/20 border border-red-500/30 rounded-full px-4 py-1.5 mb-6" style={{ fontSize: "13px" }}>
              <Coins size={14} className="text-amber-400" />
              <span className="text-slate-200">Nepal's First Coin-Based Property Marketplace</span>
            </div>
            <h1 className="text-white mb-4" style={{ fontSize: "clamp(28px, 5vw, 48px)", fontWeight: 800, lineHeight: 1.2 }}>
              Find Your Dream Property<br />
              <span className="text-amber-400">Pay Only For What You Use</span>
            </h1>
            <p className="text-slate-300 mb-8 max-w-xl mx-auto" style={{ fontSize: "16px" }}>
              No monthly subscriptions. No hidden fees. Buy coins, use them for exactly what you need. Browse free, pay when you're ready.
            </p>

            {/* Search Bar */}
            <div className="bg-white rounded-2xl p-2 shadow-2xl max-w-2xl mx-auto">
              <div className="flex flex-col sm:flex-row gap-2">
                <div className="flex-1 flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-2.5">
                  <Search size={16} className="text-slate-400" />
                  <input
                    type="text"
                    placeholder="Search by location, property type..."
                    className="flex-1 bg-transparent outline-none text-slate-700 placeholder:text-slate-400"
                    style={{ fontSize: "14px" }}
                  />
                </div>
                <select className="bg-slate-50 rounded-xl px-3 py-2.5 text-slate-700 outline-none border-0" style={{ fontSize: "14px" }}>
                  <option>All Types</option>
                  <option>Apartment</option>
                  <option>House</option>
                  <option>Villa</option>
                  <option>Land</option>
                  <option>Commercial</option>
                </select>
                <button
                  onClick={() => navigate("/web/browse")}
                  className="bg-red-600 hover:bg-red-700 text-white rounded-xl px-6 py-2.5 transition-colors"
                  style={{ fontSize: "14px", fontWeight: 600 }}
                >
                  Search
                </button>
              </div>
            </div>

            {/* Quick filters */}
            <div className="flex flex-wrap items-center justify-center gap-2 mt-4">
              {["Kathmandu", "Lalitpur", "Bhaktapur", "Pokhara", "Biratnagar"].map((city) => (
                <button
                  key={city}
                  onClick={() => navigate("/web/browse")}
                  className="bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-full px-3 py-1 transition-colors"
                  style={{ fontSize: "12px" }}
                >
                  {city}
                </button>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Stats bar */}
      <div className="bg-white border-b border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 py-4">
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
            {stats.map((stat) => (
              <div key={stat.label} className="flex items-center gap-3">
                <div className={`w-10 h-10 rounded-xl ${stat.color} flex items-center justify-center`}>
                  <stat.icon size={18} />
                </div>
                <div>
                  <div className="text-slate-900" style={{ fontSize: "18px", fontWeight: 700 }}>{stat.value}</div>
                  <div className="text-slate-500" style={{ fontSize: "12px" }}>{stat.label}</div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        {/* Featured Properties */}
        <div className="mb-10">
          <div className="flex items-center justify-between mb-5">
            <div>
              <h2 className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>Featured Properties</h2>
              <p className="text-slate-500" style={{ fontSize: "13px" }}>Boosted listings with maximum visibility</p>
            </div>
            <button
              onClick={() => navigate("/web/browse")}
              className="flex items-center gap-1.5 text-red-600 hover:text-red-700 transition-colors"
              style={{ fontSize: "13px", fontWeight: 600 }}
            >
              View all <ArrowRight size={14} />
            </button>
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {PROPERTIES.slice(0, 3).map((p) => (
              <PropertyCard
                key={p.id}
                property={p}
                onClick={() => navigate(`/web/property/${p.id}`)}
              />
            ))}
          </div>
        </div>

        {/* All Properties */}
        <div className="mb-12">
          <div className="flex items-center justify-between mb-5">
            <div>
              <h2 className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>Latest Listings</h2>
              <p className="text-slate-500" style={{ fontSize: "13px" }}>Fresh properties added recently</p>
            </div>
            <button
              onClick={() => navigate("/web/browse")}
              className="flex items-center gap-1.5 text-red-600 hover:text-red-700 transition-colors"
              style={{ fontSize: "13px", fontWeight: 600 }}
            >
              View all <ArrowRight size={14} />
            </button>
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {PROPERTIES.slice(3).map((p) => (
              <PropertyCard
                key={p.id}
                property={p}
                onClick={() => navigate(`/web/property/${p.id}`)}
              />
            ))}
          </div>
        </div>

        {/* How It Works */}
        <div className="bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl p-8 mb-12 text-white">
          <div className="text-center mb-8">
            <h2 className="text-white" style={{ fontSize: "24px", fontWeight: 700 }}>How It Works</h2>
            <p className="text-slate-400" style={{ fontSize: "14px" }}>Simple, transparent, pay-as-you-go</p>
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-6">
            {[
              {
                step: "01",
                title: "Register & Get Free Coins",
                desc: "Sign up for free and instantly receive 5 welcome coins to get started.",
                icon: CheckCircle,
                color: "text-emerald-400",
              },
              {
                step: "02",
                title: "Browse or List Properties",
                desc: "Browse for free. Use coins to view full details, contact owners, or list your own property.",
                icon: Search,
                color: "text-blue-400",
              },
              {
                step: "03",
                title: "Buy More Coins Anytime",
                desc: "Need more coins? Top up instantly via eSewa or Khalti. No expiry, no lock-in.",
                icon: Coins,
                color: "text-amber-400",
              },
            ].map((item) => (
              <div key={item.step} className="text-center">
                <div className="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-3">
                  <item.icon size={24} className={item.color} />
                </div>
                <div className="text-slate-500 mb-1" style={{ fontSize: "12px", fontWeight: 600 }}>STEP {item.step}</div>
                <h3 className="text-white mb-2" style={{ fontSize: "15px", fontWeight: 600 }}>{item.title}</h3>
                <p className="text-slate-400" style={{ fontSize: "13px" }}>{item.desc}</p>
              </div>
            ))}
          </div>
        </div>

        {/* Coin Costs */}
        <div className="mb-12">
          <div className="text-center mb-6">
            <h2 className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>What Each Action Costs</h2>
            <p className="text-slate-500" style={{ fontSize: "13px" }}>Transparent pricing — no surprises</p>
          </div>
          <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            {ACTION_COSTS.map((ac) => (
              <div key={ac.action} className="bg-white border border-slate-200 rounded-xl p-4 text-center hover:shadow-md transition-shadow">
                <div className="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mx-auto mb-2">
                  <Coins size={18} className="text-amber-500" />
                </div>
                <div className="text-amber-600" style={{ fontSize: "20px", fontWeight: 800 }}>{ac.cost}</div>
                <div className="text-amber-500" style={{ fontSize: "10px", fontWeight: 600 }}>COINS</div>
                <div className="text-slate-600 mt-1" style={{ fontSize: "11px" }}>{ac.action}</div>
              </div>
            ))}
          </div>
        </div>

        {/* Coin Packages */}
        <div className="mb-12">
          <div className="text-center mb-6">
            <h2 className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>Coin Packages</h2>
            <p className="text-slate-500" style={{ fontSize: "13px" }}>Top up your coin wallet — more coins, more savings</p>
          </div>
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
            {COIN_PACKAGES.map((pkg) => (
              <div
                key={pkg.id}
                className={`relative bg-white rounded-xl border-2 p-5 text-center hover:shadow-lg transition-all cursor-pointer ${
                  pkg.popular ? "border-red-500 shadow-red-100 shadow-md" : "border-slate-200"
                }`}
                onClick={() => navigate("/web/buy-coins")}
              >
                {pkg.popular && (
                  <div className="absolute -top-3 left-1/2 -translate-x-1/2 bg-red-600 text-white px-3 py-0.5 rounded-full" style={{ fontSize: "10px", fontWeight: 700 }}>
                    MOST POPULAR
                  </div>
                )}
                <div className="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                  <Coins size={24} className="text-amber-500" />
                </div>
                <div className="text-slate-900" style={{ fontSize: "22px", fontWeight: 800 }}>{pkg.coins + pkg.bonus}</div>
                <div className="text-slate-500" style={{ fontSize: "12px" }}>coins {pkg.bonus > 0 && <span className="text-emerald-600">+{pkg.bonus} bonus</span>}</div>
                <div className="text-slate-900 mt-2" style={{ fontSize: "18px", fontWeight: 700 }}>NPR {pkg.price}</div>
                <div className="text-slate-400" style={{ fontSize: "11px" }}>{pkg.name} Pack</div>
                <button className={`mt-3 w-full py-2 rounded-lg text-sm transition-colors ${pkg.popular ? "bg-red-600 hover:bg-red-700 text-white" : "bg-slate-100 hover:bg-slate-200 text-slate-700"}`}>
                  Buy Now
                </button>
              </div>
            ))}
          </div>
        </div>

        {/* CTA */}
        <div className="bg-red-600 rounded-2xl p-8 text-center text-white">
          <h2 className="text-white mb-2" style={{ fontSize: "24px", fontWeight: 700 }}>Ready to Get Started?</h2>
          <p className="text-red-100 mb-6" style={{ fontSize: "14px" }}>Join 12,500+ users already using RealEstate Nepal. Get 5 free coins on signup!</p>
          <div className="flex flex-col sm:flex-row gap-3 justify-center">
            <button className="bg-white text-red-600 hover:bg-red-50 rounded-xl px-6 py-3 transition-colors" style={{ fontSize: "14px", fontWeight: 700 }}>
              Sign Up Free
            </button>
            <button
              onClick={() => navigate("/web/browse")}
              className="bg-red-700 hover:bg-red-800 text-white rounded-xl px-6 py-3 transition-colors border border-red-500"
              style={{ fontSize: "14px", fontWeight: 600 }}
            >
              Browse Properties
            </button>
          </div>
        </div>
      </div>

      {/* Footer */}
      <footer className="bg-slate-900 text-slate-400 py-8 mt-4">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 text-center" style={{ fontSize: "13px" }}>
          <div className="flex items-center justify-center gap-2 mb-3">
            <div className="w-7 h-7 bg-red-600 rounded-lg flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "10px", fontWeight: 800 }}>RE</span>
            </div>
            <span className="text-white" style={{ fontWeight: 600 }}>RealEstate Nepal</span>
          </div>
          <p>Nepal's first coin-based real estate marketplace. Pay per use, no subscriptions.</p>
          <div className="flex items-center justify-center gap-4 mt-4 text-slate-500" style={{ fontSize: "12px" }}>
            <span>Privacy Policy</span>
            <span>Terms of Service</span>
            <span>Contact Us</span>
          </div>
        </div>
      </footer>
    </div>
  );
}
