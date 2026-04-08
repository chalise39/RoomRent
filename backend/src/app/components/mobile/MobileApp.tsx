import { useState } from "react";
import { Home, Search, Heart, Coins, User, MapPin, Bell, ChevronRight, Eye, Star, ArrowLeft, Phone, MessageCircle, Zap, CheckCircle, Plus, TrendingUp, Filter, Lock, Mail, ShieldCheck, RefreshCw, LogOut, Shield } from "lucide-react";
import { PROPERTIES, COIN_PACKAGES } from "../../data/mockData";

type Screen = "home" | "browse" | "detail" | "wallet" | "profile" | "buy-coins" | "login" | "register" | "otp";
function PhoneStatusBar() {
  return (
    <div className="flex items-center justify-between px-5 pt-3 pb-1 bg-white">
      <span style={{ fontSize: "12px", fontWeight: 700, color: "#0f172a" }}>9:41</span>
      <div className="flex items-center gap-1">
        <div className="w-4 h-2 flex gap-0.5 items-end">
          <div className="w-0.5 bg-slate-900 rounded-sm" style={{ height: "30%" }}></div>
          <div className="w-0.5 bg-slate-900 rounded-sm" style={{ height: "55%" }}></div>
          <div className="w-0.5 bg-slate-900 rounded-sm" style={{ height: "75%" }}></div>
          <div className="w-0.5 bg-slate-900 rounded-sm" style={{ height: "100%" }}></div>
        </div>
        <svg width="16" height="12" viewBox="0 0 16 12" fill="none">
          <path d="M8 3C9.85 3 11.54 3.68 12.84 4.84L14 3.68C12.39 2.33 10.29 1.5 8 1.5C5.71 1.5 3.61 2.33 2 3.68L3.16 4.84C4.46 3.68 6.15 3 8 3Z" fill="#0f172a"/>
          <path d="M8 6C9.1 6 10.1 6.43 10.83 7.17L12 6C10.95 5.07 9.54 4.5 8 4.5C6.46 4.5 5.05 5.07 4 6L5.17 7.17C5.9 6.43 6.9 6 8 6Z" fill="#0f172a"/>
          <circle cx="8" cy="10" r="1.5" fill="#0f172a"/>
        </svg>
        <div className="flex items-center gap-0.5">
          <div className="w-5 h-2.5 border border-slate-900 rounded-sm relative">
            <div className="absolute inset-0.5 bg-slate-900 rounded-sm" style={{ width: "70%" }}></div>
          </div>
        </div>
      </div>
    </div>
  );
}

function HomeScreen({ onNavigate }: { onNavigate: (s: Screen, id?: number) => void }) {
  return (
    <div className="flex-1 overflow-y-auto bg-slate-50">
      {/* Header */}
      <div className="bg-white px-4 pb-4">
        <div className="flex items-center justify-between mb-3">
          <div>
            <p className="text-slate-500" style={{ fontSize: "11px" }}>Good morning,</p>
            <p className="text-slate-900" style={{ fontSize: "15px", fontWeight: 700 }}>Ram Sharma 👋</p>
          </div>
          <div className="flex items-center gap-2">
            <button
              onClick={() => onNavigate("wallet")}
              className="flex items-center gap-1 bg-amber-100 rounded-full px-2.5 py-1.5"
            >
              <Coins size={12} className="text-amber-600" />
              <span className="text-amber-700" style={{ fontSize: "11px", fontWeight: 700 }}>28</span>
            </button>
            <div className="relative w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center">
              <Bell size={14} className="text-slate-600" />
              <div className="absolute top-0.5 right-0.5 w-2 h-2 bg-red-500 rounded-full"></div>
            </div>
          </div>
        </div>
        {/* Search */}
        <div className="flex gap-2">
          <div className="flex-1 flex items-center gap-2 bg-slate-100 rounded-xl px-3 py-2.5" onClick={() => onNavigate("browse")}>
            <Search size={14} className="text-slate-400" />
            <span className="text-slate-400" style={{ fontSize: "13px" }}>Search properties...</span>
          </div>
          <button className="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center">
            <Filter size={16} className="text-white" />
          </button>
        </div>
      </div>

      <div className="px-4 py-4 space-y-4">
        {/* Categories */}
        <div>
          <div className="flex items-center justify-between mb-2">
            <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Property Types</p>
          </div>
          <div className="flex gap-2 overflow-x-auto pb-1">
            {[
              { label: "All", bg: "bg-red-600", text: "text-white" },
              { label: "Apartment", bg: "bg-white", text: "text-slate-700" },
              { label: "House", bg: "bg-white", text: "text-slate-700" },
              { label: "Villa", bg: "bg-white", text: "text-slate-700" },
              { label: "Land", bg: "bg-white", text: "text-slate-700" },
            ].map((cat) => (
              <button key={cat.label} className={`shrink-0 px-3 py-1.5 rounded-full border border-slate-200 ${cat.bg} ${cat.text}`} style={{ fontSize: "11px", fontWeight: 500 }}>
                {cat.label}
              </button>
            ))}
          </div>
        </div>

        {/* Featured */}
        <div>
          <div className="flex items-center justify-between mb-2">
            <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Featured</p>
            <button onClick={() => onNavigate("browse")} className="text-red-600" style={{ fontSize: "11px", fontWeight: 600 }}>See all</button>
          </div>
          <div className="flex gap-3 overflow-x-auto pb-1">
            {PROPERTIES.slice(0, 3).map((p) => (
              <div
                key={p.id}
                onClick={() => onNavigate("detail", p.id)}
                className="shrink-0 w-44 bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm cursor-pointer"
              >
                <div className="relative h-28 overflow-hidden">
                  <img src={p.image} alt={p.title} className="w-full h-full object-cover" />
                  {p.featured && (
                    <div className="absolute top-1.5 left-1.5 bg-amber-400 text-white px-1.5 py-0.5 rounded-md flex items-center gap-0.5" style={{ fontSize: "9px", fontWeight: 600 }}>
                      <Star size={8} fill="white" /> Featured
                    </div>
                  )}
                </div>
                <div className="p-2">
                  <p className="text-slate-900" style={{ fontSize: "11px", fontWeight: 600, overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{p.title}</p>
                  <p className="text-slate-500 flex items-center gap-0.5" style={{ fontSize: "10px" }}><MapPin size={9} />{p.location}</p>
                  <div className="flex items-center justify-between mt-1">
                    <span className="text-red-600" style={{ fontSize: "12px", fontWeight: 700 }}>{p.priceLabel}</span>
                    <span className="text-amber-600 bg-amber-50 rounded px-1 py-0.5" style={{ fontSize: "9px", fontWeight: 600 }}>2🪙</span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Latest */}
        <div>
          <div className="flex items-center justify-between mb-2">
            <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Latest</p>
            <button onClick={() => onNavigate("browse")} className="text-red-600" style={{ fontSize: "11px", fontWeight: 600 }}>See all</button>
          </div>
          <div className="space-y-2">
            {PROPERTIES.slice(3, 6).map((p) => (
              <div
                key={p.id}
                onClick={() => onNavigate("detail", p.id)}
                className="bg-white rounded-xl border border-slate-200 flex overflow-hidden shadow-sm cursor-pointer"
              >
                <div className="w-20 h-16 overflow-hidden shrink-0">
                  <img src={p.image} alt={p.title} className="w-full h-full object-cover" />
                </div>
                <div className="p-2.5 flex-1">
                  <p className="text-slate-900" style={{ fontSize: "12px", fontWeight: 600, overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{p.title}</p>
                  <p className="text-slate-500 flex items-center gap-0.5" style={{ fontSize: "10px" }}><MapPin size={9} />{p.location}</p>
                  <div className="flex items-center justify-between mt-1">
                    <span className="text-red-600" style={{ fontSize: "12px", fontWeight: 700 }}>{p.priceLabel}</span>
                    <span className="text-amber-600" style={{ fontSize: "10px" }}>2🪙</span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

function BrowseScreen({ onNavigate }: { onNavigate: (s: Screen, id?: number) => void }) {
  return (
    <div className="flex-1 overflow-y-auto bg-slate-50">
      <div className="bg-white px-4 py-3 border-b border-slate-100">
        <p className="text-slate-900 mb-2" style={{ fontSize: "16px", fontWeight: 700 }}>Browse Properties</p>
        <div className="flex gap-2">
          <div className="flex-1 flex items-center gap-2 bg-slate-100 rounded-xl px-3 py-2">
            <Search size={14} className="text-slate-400" />
            <span className="text-slate-400" style={{ fontSize: "12px" }}>Search...</span>
          </div>
          <button className="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center">
            <Filter size={14} className="text-slate-600" />
          </button>
        </div>
        <div className="flex gap-2 mt-2 overflow-x-auto">
          {["All", "Apt", "House", "Villa", "Land"].map((t, i) => (
            <button key={t} className={`shrink-0 px-3 py-1 rounded-full text-xs border ${i === 0 ? "bg-red-600 text-white border-red-600" : "bg-white text-slate-600 border-slate-200"}`}>{t}</button>
          ))}
        </div>
      </div>
      <div className="p-3">
        <p className="text-slate-500 mb-3" style={{ fontSize: "11px" }}>{PROPERTIES.length} properties found</p>
        <div className="grid grid-cols-2 gap-2">
          {PROPERTIES.map((p) => (
            <div key={p.id} onClick={() => onNavigate("detail", p.id)} className="bg-white rounded-xl overflow-hidden border border-slate-200 cursor-pointer shadow-sm">
              <div className="h-24 overflow-hidden relative">
                <img src={p.image} alt={p.title} className="w-full h-full object-cover" />
                {p.featured && <div className="absolute top-1 left-1 bg-amber-400 text-white px-1 py-0.5 rounded" style={{ fontSize: "8px", fontWeight: 700 }}>⭐</div>}
              </div>
              <div className="p-2">
                <p className="text-slate-900" style={{ fontSize: "10px", fontWeight: 600, overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{p.title}</p>
                <p className="text-slate-500" style={{ fontSize: "9px" }}>{p.location.split(",")[0]}</p>
                <p className="text-red-600 mt-0.5" style={{ fontSize: "11px", fontWeight: 700 }}>{p.priceLabel}</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

function DetailScreen({ propertyId, onBack }: { propertyId: number; onBack: () => void }) {
  const property = PROPERTIES.find((p) => p.id === propertyId) || PROPERTIES[0];
  const [showContact, setShowContact] = useState(false);

  return (
    <div className="flex-1 overflow-y-auto bg-white">
      <div className="relative h-52 overflow-hidden">
        <img src={property.image} alt={property.title} className="w-full h-full object-cover" />
        <button onClick={onBack} className="absolute top-3 left-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
          <ArrowLeft size={16} className="text-slate-700" />
        </button>
        <button className="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow">
          <Heart size={16} className="text-slate-700" />
        </button>
        {property.featured && (
          <div className="absolute bottom-3 left-3 bg-amber-400 text-white px-2 py-0.5 rounded-md flex items-center gap-1" style={{ fontSize: "10px", fontWeight: 600 }}>
            <Star size={9} fill="white" /> Featured
          </div>
        )}
      </div>
      <div className="px-4 py-4">
        <div className="flex items-start justify-between mb-2">
          <h2 className="text-slate-900 flex-1 pr-3" style={{ fontSize: "16px", fontWeight: 700 }}>{property.title}</h2>
          <span className="text-red-600 shrink-0" style={{ fontSize: "17px", fontWeight: 800 }}>{property.priceLabel}</span>
        </div>
        <p className="text-slate-500 flex items-center gap-1 mb-3" style={{ fontSize: "12px" }}><MapPin size={11} className="text-red-500" />{property.location}</p>

        {property.bedrooms > 0 && (
          <div className="grid grid-cols-3 gap-2 mb-4">
            {[
              { label: "Beds", value: property.bedrooms },
              { label: "Baths", value: property.bathrooms },
              { label: "sqft", value: property.area.toLocaleString() },
            ].map((s) => (
              <div key={s.label} className="bg-slate-50 rounded-xl py-2 text-center">
                <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 700 }}>{s.value}</p>
                <p className="text-slate-500" style={{ fontSize: "10px" }}>{s.label}</p>
              </div>
            ))}
          </div>
        )}

        <div className="mb-4">
          <p className="text-slate-900 mb-1" style={{ fontSize: "13px", fontWeight: 600 }}>Description</p>
          <p className="text-slate-600" style={{ fontSize: "12px", lineHeight: 1.7 }}>
            Located in {property.location}, this {property.type.toLowerCase()} is ideal for families and investors seeking prime real estate in Nepal's growing property market.
          </p>
        </div>

        {/* Owner card */}
        {!showContact ? (
          <div className="bg-slate-50 rounded-xl p-3 mb-4">
            <p className="text-slate-700 mb-1" style={{ fontSize: "12px", fontWeight: 600 }}>Property Owner</p>
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <div className="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                  <span className="text-red-700" style={{ fontSize: "11px", fontWeight: 700 }}>
                    {property.postedBy.split(" ").map((n) => n[0]).join("")}
                  </span>
                </div>
                <div>
                  <p className="text-slate-900" style={{ fontSize: "12px", fontWeight: 600 }}>{property.postedBy}</p>
                  <p className="text-slate-500" style={{ fontSize: "10px" }}>Posted {property.postedAgo}</p>
                </div>
              </div>
              <div className="flex items-center gap-1 text-slate-500" style={{ fontSize: "10px" }}>
                <Eye size={10} />{property.views}
              </div>
            </div>
          </div>
        ) : (
          <div className="bg-emerald-50 border border-emerald-200 rounded-xl p-3 mb-4">
            <p className="text-emerald-700" style={{ fontSize: "12px", fontWeight: 600 }}>Contact Revealed!</p>
            <p className="text-emerald-900" style={{ fontSize: "14px", fontWeight: 700 }}>981-234-5678</p>
          </div>
        )}
      </div>

      {/* Bottom action */}
      <div className="sticky bottom-0 bg-white border-t border-slate-100 px-4 py-3">
        {!showContact ? (
          <div className="flex gap-2">
            <button className="flex-1 bg-slate-100 text-slate-700 rounded-xl py-3 flex items-center justify-center gap-1.5" style={{ fontSize: "12px", fontWeight: 600 }}>
              <Heart size={14} /> Save
            </button>
            <button
              onClick={() => setShowContact(true)}
              className="flex-1 bg-red-600 text-white rounded-xl py-3 flex items-center justify-center gap-1.5"
              style={{ fontSize: "12px", fontWeight: 600 }}
            >
              <Phone size={14} /> Contact (3🪙)
            </button>
          </div>
        ) : (
          <div className="flex gap-2">
            <button className="flex-1 bg-emerald-600 text-white rounded-xl py-3 flex items-center justify-center gap-1.5" style={{ fontSize: "12px", fontWeight: 600 }}>
              <Phone size={14} /> Call
            </button>
            <button className="flex-1 bg-emerald-100 text-emerald-700 rounded-xl py-3 flex items-center justify-center gap-1.5" style={{ fontSize: "12px", fontWeight: 600 }}>
              <MessageCircle size={14} /> WhatsApp
            </button>
          </div>
        )}
      </div>
    </div>
  );
}

function WalletScreen({ onBuyCoins }: { onBuyCoins: () => void }) {
  return (
    <div className="flex-1 overflow-y-auto bg-slate-50">
      <div className="bg-gradient-to-br from-amber-400 to-orange-500 px-4 py-6 text-white">
        <p className="text-amber-100 mb-1" style={{ fontSize: "12px" }}>Coin Balance</p>
        <div className="flex items-baseline gap-2 mb-4">
          <span style={{ fontSize: "48px", fontWeight: 800 }}>28</span>
          <span className="text-amber-200" style={{ fontSize: "18px" }}>coins</span>
        </div>
        <div className="grid grid-cols-3 gap-2">
          {[
            { label: "Purchased", val: "55" },
            { label: "Spent", val: "27" },
            { label: "Saved", val: "28" },
          ].map((s) => (
            <div key={s.label} className="bg-white/20 rounded-xl p-2 text-center">
              <p style={{ fontSize: "16px", fontWeight: 700 }}>{s.val}</p>
              <p className="text-amber-100" style={{ fontSize: "9px" }}>{s.label}</p>
            </div>
          ))}
        </div>
      </div>

      <div className="px-4 py-4">
        <button
          onClick={onBuyCoins}
          className="w-full bg-amber-400 hover:bg-amber-500 text-white rounded-xl py-3 flex items-center justify-center gap-2 mb-4 transition-colors"
          style={{ fontSize: "14px", fontWeight: 700 }}
        >
          <Plus size={16} /> Buy More Coins
        </button>

        {/* Mini packages */}
        <p className="text-slate-900 mb-3" style={{ fontSize: "13px", fontWeight: 600 }}>Quick Top-Up</p>
        <div className="grid grid-cols-2 gap-2 mb-4">
          {COIN_PACKAGES.map((pkg) => (
            <button
              key={pkg.id}
              onClick={onBuyCoins}
              className={`bg-white border-2 rounded-xl p-3 text-left transition-all ${pkg.popular ? "border-red-500" : "border-slate-200"}`}
            >
              <p className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>{pkg.coins + pkg.bonus}</p>
              <p className="text-slate-500" style={{ fontSize: "10px" }}>coins</p>
              <p className="text-red-600 mt-1" style={{ fontSize: "13px", fontWeight: 700 }}>NPR {pkg.price}</p>
              {pkg.popular && <span className="text-red-500" style={{ fontSize: "9px", fontWeight: 600 }}>★ Popular</span>}
            </button>
          ))}
        </div>

        {/* Transactions */}
        <p className="text-slate-900 mb-2" style={{ fontSize: "13px", fontWeight: 600 }}>Recent Activity</p>
        <div className="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
          {[
            { desc: "Bought Standard Pack", amount: "+25", color: "text-emerald-600", date: "Mar 24" },
            { desc: "View property details", amount: "-2", color: "text-red-500", date: "Mar 23" },
            { desc: "List property", amount: "-5", color: "text-red-500", date: "Mar 22" },
            { desc: "Contact owner", amount: "-3", color: "text-red-500", date: "Mar 22" },
            { desc: "Welcome bonus", amount: "+5", color: "text-blue-600", date: "Mar 20" },
          ].map((tx, i) => (
            <div key={i} className="flex items-center justify-between px-3 py-2.5">
              <div>
                <p className="text-slate-700" style={{ fontSize: "12px" }}>{tx.desc}</p>
                <p className="text-slate-400" style={{ fontSize: "10px" }}>{tx.date}</p>
              </div>
              <span className={`${tx.color}`} style={{ fontSize: "13px", fontWeight: 700 }}>{tx.amount}</span>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

function BuyCoinsScreen({ onBack }: { onBack: () => void }) {
  const [selected, setSelected] = useState("standard");
  return (
    <div className="flex-1 overflow-y-auto bg-slate-50">
      <div className="bg-white px-4 py-3 flex items-center gap-3 border-b border-slate-100">
        <button onClick={onBack}><ArrowLeft size={20} className="text-slate-700" /></button>
        <p className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>Buy Coins</p>
      </div>
      <div className="p-4 space-y-3">
        {COIN_PACKAGES.map((pkg) => (
          <div
            key={pkg.id}
            onClick={() => setSelected(pkg.id)}
            className={`bg-white rounded-xl border-2 p-4 flex items-center gap-3 cursor-pointer transition-all ${selected === pkg.id ? "border-red-500 bg-red-50" : "border-slate-200"}`}
          >
            <div className="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
              <Coins size={24} className="text-amber-500" />
            </div>
            <div className="flex-1">
              <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 700 }}>{pkg.coins + pkg.bonus} coins</p>
              <p className="text-slate-500" style={{ fontSize: "11px" }}>{pkg.name} Pack {pkg.bonus > 0 && `• +${pkg.bonus} bonus`}</p>
            </div>
            <div className="text-right">
              <p className="text-red-600" style={{ fontSize: "16px", fontWeight: 700 }}>NPR {pkg.price}</p>
              {pkg.popular && <p className="text-red-400" style={{ fontSize: "9px" }}>Popular</p>}
            </div>
          </div>
        ))}

        <div className="bg-white rounded-xl border border-slate-200 p-4">
          <p className="text-slate-700 mb-2" style={{ fontSize: "13px", fontWeight: 600 }}>Pay via</p>
          <div className="grid grid-cols-2 gap-2">
            <button className="bg-green-50 border-2 border-green-400 rounded-xl py-3 flex items-center justify-center gap-2" style={{ fontSize: "12px", fontWeight: 600, color: "#16a34a" }}>
              🟢 eSewa
            </button>
            <button className="bg-slate-50 border-2 border-slate-200 rounded-xl py-3 flex items-center justify-center gap-2" style={{ fontSize: "12px", fontWeight: 600, color: "#64748b" }}>
              🟣 Khalti
            </button>
          </div>
        </div>

        <button className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-4 flex items-center justify-center gap-2 transition-colors shadow-lg shadow-red-100" style={{ fontSize: "14px", fontWeight: 700 }}>
          <CheckCircle size={18} /> Proceed to Pay
        </button>
      </div>
    </div>
  );
}

function ProfileScreen({ onLogout }: { onLogout: () => void }) {
  return (
    <div className="flex-1 overflow-y-auto bg-slate-50">
      {/* Profile header */}
      <div className="bg-white px-4 py-5 text-center border-b border-slate-100">
        <div className="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
          <span className="text-red-700" style={{ fontSize: "20px", fontWeight: 700 }}>RS</span>
        </div>
        <p className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>Ram Sharma</p>
        <p className="text-slate-500" style={{ fontSize: "12px" }}>ram.sharma@email.com</p>
        <div className="flex items-center justify-center gap-1 mt-1">
          <div className="w-2 h-2 bg-emerald-500 rounded-full"></div>
          <span className="text-emerald-600" style={{ fontSize: "11px" }}>Active member since Jan 2025</span>
        </div>
      </div>

      <div className="px-4 py-4 space-y-3">
        {/* Stats */}
        <div className="grid grid-cols-3 gap-2">
          {[
            { label: "Properties", val: "2" },
            { label: "Views", val: "231" },
            { label: "Coins", val: "28" },
          ].map((s) => (
            <div key={s.label} className="bg-white rounded-xl py-3 text-center border border-slate-200">
              <p className="text-slate-900" style={{ fontSize: "18px", fontWeight: 700 }}>{s.val}</p>
              <p className="text-slate-500" style={{ fontSize: "10px" }}>{s.label}</p>
            </div>
          ))}
        </div>

        {/* Menu items */}
        <div className="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
          {[
            { icon: Home, label: "My Properties", badge: "2" },
            { icon: Coins, label: "Coin Wallet", badge: "28" },
            { icon: Heart, label: "Saved Properties", badge: "7" },
            { icon: TrendingUp, label: "Property Analytics" },
            { icon: Bell, label: "Notifications", badge: "3" },
          ].map((item) => (
            <div key={item.label} className="flex items-center justify-between px-4 py-3">
              <div className="flex items-center gap-3">
                <item.icon size={16} className="text-slate-500" />
                <span className="text-slate-700" style={{ fontSize: "13px" }}>{item.label}</span>
              </div>
              <div className="flex items-center gap-2">
                {item.badge && (
                  <span className="bg-slate-100 text-slate-600 rounded-full px-2 py-0.5" style={{ fontSize: "11px", fontWeight: 600 }}>{item.badge}</span>
                )}
                <ChevronRight size={14} className="text-slate-400" />
              </div>
            </div>
          ))}
        </div>

        <button
          onClick={onLogout}
          className="w-full bg-red-50 text-red-600 border border-red-200 rounded-xl py-3 transition-colors"
          style={{ fontSize: "13px", fontWeight: 600 }}
        >
          Sign Out
        </button>
      </div>
    </div>
  );
}

function LoginScreen({ onNavigate, onLogin }: { onNavigate: (s: Screen) => void; onLogin: () => void }) {
  const [phone, setPhone] = useState("");
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const handleLogin = () => {
    if (!phone || !password) { setError("Fill in all fields"); return; }
    setLoading(true);
    setError("");
    setTimeout(() => { setLoading(false); onLogin(); }, 1200);
  };

  return (
    <div className="flex-1 overflow-y-auto bg-white">
      {/* Header */}
      <div className="bg-gradient-to-br from-slate-900 to-red-950 px-5 py-8 text-center">
        <div className="w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg">
          <span className="text-white" style={{ fontSize: "18px", fontWeight: 800 }}>RE</span>
        </div>
        <p className="text-white" style={{ fontSize: "18px", fontWeight: 700 }}>RealEstate<span className="text-red-400">Nepal</span></p>
        <p className="text-slate-400" style={{ fontSize: "11px" }}>Coin-Based Marketplace</p>
      </div>

      <div className="px-5 py-6">
        <p className="text-slate-900 mb-5" style={{ fontSize: "18px", fontWeight: 700 }}>Sign in to continue</p>

        <div className="space-y-3 mb-4">
          <div>
            <p className="text-slate-600 mb-1" style={{ fontSize: "11px", fontWeight: 600 }}>Phone Number</p>
            <div className="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5">
              <span className="text-slate-500" style={{ fontSize: "11px" }}>🇳🇵 +977</span>
              <div className="w-px h-3 bg-slate-300" />
              <input
                type="tel"
                value={phone}
                onChange={(e) => setPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                placeholder="98XXXXXXXX"
                className="flex-1 bg-transparent focus:outline-none text-slate-900"
                style={{ fontSize: "13px" }}
              />
            </div>
          </div>

          <div>
            <p className="text-slate-600 mb-1" style={{ fontSize: "11px", fontWeight: 600 }}>Password</p>
            <div className="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5">
              <Lock size={13} className="text-slate-400" />
              <input
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="Enter password"
                className="flex-1 bg-transparent focus:outline-none text-slate-900"
                style={{ fontSize: "13px" }}
              />
            </div>
          </div>
        </div>

        {error && <p className="text-red-500 mb-3" style={{ fontSize: "11px" }}>{error}</p>}

        <button
          className="w-full text-right mb-4"
          style={{ fontSize: "11px", color: "#dc2626" }}
        >
          Forgot password?
        </button>

        <button
          onClick={handleLogin}
          disabled={loading}
          className="w-full bg-red-600 text-white rounded-xl py-3 flex items-center justify-center gap-2 mb-4"
          style={{ fontSize: "13px", fontWeight: 700 }}
        >
          {loading ? <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> : "Sign In"}
        </button>

        {/* Divider */}
        <div className="flex items-center gap-2 mb-4">
          <div className="flex-1 h-px bg-slate-200" />
          <span className="text-slate-400" style={{ fontSize: "10px" }}>or</span>
          <div className="flex-1 h-px bg-slate-200" />
        </div>

        {/* Social */}
        <div className="grid grid-cols-2 gap-2 mb-5">
          <button className="flex items-center justify-center gap-1.5 border border-slate-200 rounded-xl py-2.5 text-slate-700" style={{ fontSize: "11px", fontWeight: 500 }}>
            <svg width="14" height="14" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Google
          </button>
          <button className="flex items-center justify-center gap-1.5 border border-slate-200 rounded-xl py-2.5 text-slate-700" style={{ fontSize: "11px", fontWeight: 500 }}>
            <span style={{ fontSize: "14px" }}>🟢</span> eSewa
          </button>
        </div>

        <p className="text-center text-slate-500" style={{ fontSize: "11px" }}>
          No account?{" "}
          <button onClick={() => onNavigate("register")} className="text-red-600" style={{ fontWeight: 600 }}>Create one free</button>
        </p>

        {/* Demo hint */}
        <div className="mt-4 bg-blue-50 border border-blue-200 rounded-xl px-3 py-2 text-center">
          <p className="text-blue-700" style={{ fontSize: "10px" }}>Demo: any phone & password works</p>
        </div>
      </div>
    </div>
  );
}

function RegisterScreen({ onNavigate }: { onNavigate: (s: Screen) => void }) {
  const [form, setForm] = useState({ name: "", phone: "", email: "", password: "" });
  const [loading, setLoading] = useState(false);

  const handleRegister = () => {
    if (!form.name || !form.phone || !form.password) return;
    setLoading(true);
    setTimeout(() => { setLoading(false); onNavigate("otp"); }, 1200);
  };

  return (
    <div className="flex-1 overflow-y-auto bg-white">
      <div className="bg-gradient-to-br from-slate-900 to-red-950 px-5 py-6">
        <button onClick={() => onNavigate("login")} className="flex items-center gap-1 text-slate-400 mb-3" style={{ fontSize: "11px" }}>
          <ArrowLeft size={14} /> Back to Sign In
        </button>
        <p className="text-white" style={{ fontSize: "17px", fontWeight: 700 }}>Create Account</p>
        <p className="text-slate-400" style={{ fontSize: "11px" }}>Join 12,000+ users · Get 5 free coins</p>
      </div>

      <div className="px-5 py-5 space-y-3">
        {[
          { key: "name", label: "Full Name", placeholder: "Ram Sharma", type: "text" },
          { key: "email", label: "Email", placeholder: "ram@example.com", type: "email" },
          { key: "password", label: "Password", placeholder: "Min. 8 characters", type: "password" },
        ].map((f) => (
          <div key={f.key}>
            <p className="text-slate-600 mb-1" style={{ fontSize: "11px", fontWeight: 600 }}>{f.label}</p>
            <input
              type={f.type}
              value={form[f.key as keyof typeof form]}
              onChange={(e) => setForm((prev) => ({ ...prev, [f.key]: e.target.value }))}
              placeholder={f.placeholder}
              className="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-900 focus:outline-none"
              style={{ fontSize: "13px" }}
            />
          </div>
        ))}

        <div>
          <p className="text-slate-600 mb-1" style={{ fontSize: "11px", fontWeight: 600 }}>Phone Number</p>
          <div className="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5">
            <span className="text-slate-500" style={{ fontSize: "11px" }}>🇳🇵 +977</span>
            <div className="w-px h-3 bg-slate-300" />
            <input
              type="tel"
              value={form.phone}
              onChange={(e) => setForm((prev) => ({ ...prev, phone: e.target.value.replace(/\D/g, "").slice(0, 10) }))}
              placeholder="98XXXXXXXX"
              className="flex-1 bg-transparent focus:outline-none text-slate-900"
              style={{ fontSize: "13px" }}
            />
          </div>
        </div>

        {/* Bonus badge */}
        <div className="flex items-center gap-2 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2.5">
          <span style={{ fontSize: "16px" }}>🎁</span>
          <div>
            <p className="text-amber-800" style={{ fontSize: "11px", fontWeight: 600 }}>Welcome Bonus</p>
            <p className="text-amber-600" style={{ fontSize: "10px" }}>5 free coins added after verification</p>
          </div>
        </div>

        <button
          onClick={handleRegister}
          disabled={loading || !form.name || !form.phone || !form.password}
          className="w-full bg-red-600 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl py-3 flex items-center justify-center gap-2"
          style={{ fontSize: "13px", fontWeight: 700 }}
        >
          {loading ? <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> : "Continue to Verify →"}
        </button>

        <p className="text-center text-slate-500" style={{ fontSize: "10px" }}>
          Already have an account?{" "}
          <button onClick={() => onNavigate("login")} className="text-red-600" style={{ fontWeight: 600 }}>Sign in</button>
        </p>
      </div>
    </div>
  );
}

function MobileOTPScreen({ onLogin }: { onLogin: () => void }) {
  const [otp, setOtp] = useState(["", "", "", "", "", ""]);
  const [loading, setLoading] = useState(false);
  const [success, setSuccess] = useState(false);
  const [countdown, setCountdown] = useState(59);

  const handleVerify = () => {
    if (otp.some((d) => !d)) return;
    setLoading(true);
    setTimeout(() => {
      setLoading(false);
      setSuccess(true);
      setTimeout(() => onLogin(), 1200);
    }, 1200);
  };

  return (
    <div className="flex-1 overflow-y-auto bg-white">
      <div className="px-5 py-6">
        {!success ? (
          <>
            <div className="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mb-4">
              <ShieldCheck size={26} className="text-red-600" />
            </div>
            <p className="text-slate-900 mb-1" style={{ fontSize: "17px", fontWeight: 700 }}>Verify your number</p>
            <p className="text-slate-500 mb-5" style={{ fontSize: "12px" }}>
              Enter the 6-digit OTP sent to <strong>+977 98XXXXXXXX</strong>
            </p>

            {/* OTP boxes */}
            <div className="flex gap-2 mb-5">
              {otp.map((digit, idx) => (
                <input
                  key={idx}
                  type="text"
                  inputMode="numeric"
                  maxLength={1}
                  value={digit}
                  onChange={(e) => {
                    const val = e.target.value.replace(/\D/g, "").slice(-1);
                    const newOtp = [...otp];
                    newOtp[idx] = val;
                    setOtp(newOtp);
                  }}
                  className={`flex-1 h-11 text-center bg-slate-50 border-2 rounded-xl text-slate-900 focus:outline-none transition-all ${digit ? "border-red-500 bg-red-50" : "border-slate-200"}`}
                  style={{ fontSize: "18px", fontWeight: 700 }}
                />
              ))}
            </div>

            <button
              onClick={handleVerify}
              disabled={loading || otp.some((d) => !d)}
              className="w-full bg-red-600 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl py-3 flex items-center justify-center gap-2 mb-4"
              style={{ fontSize: "13px", fontWeight: 700 }}
            >
              {loading ? <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> : "Verify OTP"}
            </button>

            <p className="text-center text-slate-500" style={{ fontSize: "11px" }}>
              Resend in <span className="text-red-600 font-semibold">0:{String(countdown).padStart(2, "0")}</span>
            </p>

            <div className="mt-4 bg-blue-50 border border-blue-200 rounded-xl px-3 py-2 text-center">
              <p className="text-blue-700" style={{ fontSize: "10px" }}>Demo: Enter any 6 digits</p>
            </div>
          </>
        ) : (
          <div className="text-center py-8">
            <div className="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#16a34a" strokeWidth="2.5"><path d="M20 6L9 17l-5-5" /></svg>
            </div>
            <p className="text-slate-900 mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>Account Created! 🎉</p>
            <p className="text-slate-500 mb-4" style={{ fontSize: "12px" }}>5 free coins added to your wallet</p>
            <div className="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-center justify-center gap-2">
              <Coins size={18} className="text-amber-600" />
              <span className="text-amber-800" style={{ fontSize: "14px", fontWeight: 700 }}>+5 Welcome Coins!</span>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}

const screenLabels: Record<Screen, string> = {
  home: "Home",
  browse: "Browse",
  detail: "Detail",
  wallet: "Wallet",
  profile: "Profile",
  "buy-coins": "Buy Coins",
  login: "Login",
  register: "Register",
  otp: "OTP Verify",
};

const mobileScreens: { label: string; screens: Screen[] }[] = [
  { label: "Login", screens: ["login"] },
  { label: "Register", screens: ["register"] },
  { label: "OTP Verify", screens: ["otp"] },
  { label: "Home", screens: ["home"] },
  { label: "Browse", screens: ["browse"] },
  { label: "Property Detail", screens: ["detail"] },
  { label: "Wallet", screens: ["wallet"] },
  { label: "Profile", screens: ["profile"] },
];

export function MobileApp() {
  const [currentScreen, setCurrentScreen] = useState<Screen>("login");
  const [selectedPropertyId, setSelectedPropertyId] = useState(1);
  const [isLoggedIn, setIsLoggedIn] = useState(false);

  const handleNavigate = (screen: Screen, id?: number) => {
    if (id) setSelectedPropertyId(id);
    setCurrentScreen(screen);
  };

  const handleLogin = () => {
    setIsLoggedIn(true);
    setCurrentScreen("home");
  };

  const handleLogout = () => {
    setIsLoggedIn(false);
    setCurrentScreen("login");
  };

  const bottomNav = [
    { icon: <Home size={18} />, label: "Home", screen: "home" as Screen },
    { icon: <Search size={18} />, label: "Browse", screen: "browse" as Screen },
    { icon: <Heart size={18} />, label: "Saved", screen: "browse" as Screen },
    { icon: <Coins size={18} />, label: "Wallet", screen: "wallet" as Screen },
    { icon: <User size={18} />, label: "Profile", screen: "profile" as Screen },
  ];

  return (
    <div className="min-h-screen bg-slate-100 flex flex-col items-center py-8 px-4">
      {/* Screen selector */}
      <div className="mb-8 text-center">
        <h2 className="text-slate-900 mb-1" style={{ fontSize: "22px", fontWeight: 700 }}>Mobile App Preview</h2>
        <p className="text-slate-500 mb-4" style={{ fontSize: "13px" }}>iOS & Android — React Native / Flutter</p>
        <div className="flex flex-wrap justify-center gap-2">
          {mobileScreens.map((s) => (
            <button
              key={s.label}
              onClick={() => handleNavigate(s.screens[0], s.screens[0] === "detail" ? 1 : undefined)}
              className={`px-4 py-2 rounded-xl border-2 transition-all ${
                s.screens.includes(currentScreen)
                  ? "bg-red-600 text-white border-red-600 shadow"
                  : "bg-white text-slate-600 border-slate-200 hover:border-red-300"
              }`}
              style={{ fontSize: "13px", fontWeight: 500 }}
            >
              {s.label}
            </button>
          ))}
        </div>
      </div>

      {/* Phone frame */}
      <div
        className="relative mx-auto"
        style={{
          width: "320px",
          height: "680px",
          background: "#1a1a1a",
          borderRadius: "44px",
          padding: "12px",
          boxShadow: "0 40px 80px rgba(0,0,0,0.4), inset 0 2px 8px rgba(255,255,255,0.1)",
        }}
      >
        {/* Side buttons */}
        <div className="absolute -left-1 top-24 w-1 h-8 bg-slate-700 rounded-l-full"></div>
        <div className="absolute -left-1 top-36 w-1 h-8 bg-slate-700 rounded-l-full"></div>
        <div className="absolute -right-1 top-32 w-1 h-12 bg-slate-700 rounded-r-full"></div>

        {/* Screen */}
        <div
          className="w-full h-full bg-white overflow-hidden flex flex-col"
          style={{ borderRadius: "36px" }}
        >
          {/* Dynamic island */}
          <div className="flex justify-center pt-3 pb-1 bg-white">
            <div className="w-24 h-6 bg-black rounded-full flex items-center justify-center gap-2">
              <div className="w-2 h-2 bg-slate-700 rounded-full"></div>
              <div className="w-3 h-3 bg-slate-800 rounded-full"></div>
            </div>
          </div>

          <PhoneStatusBar />

          {/* Screen content */}
          {currentScreen === "login" && <LoginScreen onNavigate={handleNavigate} onLogin={handleLogin} />}
          {currentScreen === "register" && <RegisterScreen onNavigate={handleNavigate} />}
          {currentScreen === "otp" && <MobileOTPScreen onLogin={handleLogin} />}
          {currentScreen === "home" && <HomeScreen onNavigate={handleNavigate} />}
          {currentScreen === "browse" && <BrowseScreen onNavigate={handleNavigate} />}
          {currentScreen === "detail" && <DetailScreen propertyId={selectedPropertyId} onBack={() => setCurrentScreen("browse")} />}
          {currentScreen === "wallet" && <WalletScreen onBuyCoins={() => setCurrentScreen("buy-coins")} />}
          {currentScreen === "buy-coins" && <BuyCoinsScreen onBack={() => setCurrentScreen("wallet")} />}
          {currentScreen === "profile" && <ProfileScreen onLogout={handleLogout} />}

          {/* Bottom nav */}
          {!["detail", "buy-coins", "login", "register", "otp"].includes(currentScreen) && (
            <div className="bg-white border-t border-slate-100 px-3 py-2 flex items-center justify-around shrink-0">
              {bottomNav.map((item) => {
                const isActive = item.screen === currentScreen || (currentScreen === "detail" && item.screen === "browse");
                return (
                  <button
                    key={item.label}
                    onClick={() => handleNavigate(item.screen)}
                    className={`flex flex-col items-center gap-0.5 px-2 py-1 rounded-lg transition-colors ${
                      isActive ? "text-red-600" : "text-slate-400"
                    }`}
                  >
                    {item.icon}
                    <span style={{ fontSize: "9px", fontWeight: isActive ? 700 : 400 }}>{item.label}</span>
                  </button>
                );
              })}
            </div>
          )}
        </div>
      </div>

      {/* Features grid below */}
      <div className="mt-12 max-w-3xl w-full">
        <h3 className="text-slate-900 text-center mb-6" style={{ fontSize: "18px", fontWeight: 700 }}>Mobile App Features</h3>
        <div className="grid grid-cols-2 sm:grid-cols-3 gap-3">
          {[
            { title: "Push Notifications", desc: "Instant alerts for approvals, views, contacts" },
            { title: "One-Tap Coin Top-Up", desc: "eSewa & Khalti integrated natively" },
            { title: "Offline Browse", desc: "Cached listings available offline" },
            { title: "Real-time Chat", desc: "In-app messaging with property owners" },
            { title: "Location Search", desc: "GPS-based nearby properties" },
            { title: "Biometric Login", desc: "Face ID / fingerprint authentication" },
          ].map((f) => (
            <div key={f.title} className="bg-white rounded-xl border border-slate-200 p-4">
              <div className="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center mb-2">
                <CheckCircle size={16} className="text-red-600" />
              </div>
              <p className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>{f.title}</p>
              <p className="text-slate-500" style={{ fontSize: "11px" }}>{f.desc}</p>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}