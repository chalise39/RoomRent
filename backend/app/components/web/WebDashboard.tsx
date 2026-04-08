import { useState } from "react";
import { useNavigate } from "react-router";
import { Home, Coins, Eye, Heart, Bell, Plus, TrendingUp, Clock, CheckCircle, XCircle, Zap, ArrowUpRight, MoreVertical, Edit, Trash2 } from "lucide-react";
import { PROPERTIES } from "../../data/mockData";

const tabs = ["Overview", "My Properties", "Coin Wallet", "Favorites", "Notifications"];

const coinTransactions = [
  { id: 1, type: "purchase", desc: "Bought Standard Pack", amount: "+25", date: "Mar 24, 2026", badge: "bg-emerald-100 text-emerald-700" },
  { id: 2, type: "spent", desc: "View property details", amount: "-2", date: "Mar 23, 2026", badge: "bg-red-100 text-red-700" },
  { id: 3, type: "spent", desc: "List property — 2BHK Apartment", amount: "-5", date: "Mar 22, 2026", badge: "bg-red-100 text-red-700" },
  { id: 4, type: "spent", desc: "Contact owner", amount: "-3", date: "Mar 22, 2026", badge: "bg-red-100 text-red-700" },
  { id: 5, type: "bonus", desc: "Welcome bonus coins", amount: "+5", date: "Mar 20, 2026", badge: "bg-blue-100 text-blue-700" },
  { id: 6, type: "spent", desc: "Boost property listing", amount: "-15", date: "Mar 19, 2026", badge: "bg-red-100 text-red-700" },
];

const myProperties = [
  { ...PROPERTIES[0], status: "active", myViews: 142, coinSpent: 20 },
  { ...PROPERTIES[2], status: "pending", myViews: 0, coinSpent: 5 },
  { id: 7, title: "1BHK Apartment", type: "Apartment", location: "Thamel, KTM", priceLabel: "NPR 35L", status: "rejected", myViews: 0, coinSpent: 5, image: PROPERTIES[5].image, featured: false, views: 0, postedBy: "Me", postedAgo: "1 week ago" },
];

const notifications = [
  { id: 1, type: "success", msg: "Your property '2BHK Apartment' has been approved!", time: "2h ago" },
  { id: 2, type: "info", msg: "Someone viewed your property in Baneshwor", time: "4h ago" },
  { id: 3, type: "warning", msg: "Your property 'Studio Apartment' was rejected. Reason: Poor image quality.", time: "1 day ago" },
  { id: 4, type: "info", msg: "Payment successful — 25 coins added to your account", time: "2 days ago" },
];

export function WebDashboard() {
  const navigate = useNavigate();
  const [activeTab, setActiveTab] = useState("Overview");

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: "24px", fontWeight: 700 }}>My Dashboard</h1>
          <p className="text-slate-500" style={{ fontSize: "14px" }}>Welcome back, <strong>Ram Sharma</strong></p>
        </div>
        <button
          onClick={() => navigate("/web/buy-coins")}
          className="bg-amber-400 hover:bg-amber-500 text-white rounded-xl px-4 py-2.5 flex items-center gap-2 transition-colors"
          style={{ fontSize: "14px", fontWeight: 600 }}
        >
          <Coins size={16} />
          28 Coins — Top Up
        </button>
      </div>

      {/* Tabs */}
      <div className="flex gap-1 bg-slate-100 rounded-xl p-1 mb-6 overflow-x-auto">
        {tabs.map((tab) => (
          <button
            key={tab}
            onClick={() => setActiveTab(tab)}
            className={`shrink-0 px-4 py-2 rounded-lg transition-colors ${
              activeTab === tab
                ? "bg-white text-slate-900 shadow-sm"
                : "text-slate-500 hover:text-slate-700"
            }`}
            style={{ fontSize: "13px", fontWeight: activeTab === tab ? 600 : 400 }}
          >
            {tab}
            {tab === "Notifications" && (
              <span className="ml-1.5 bg-red-500 text-white rounded-full px-1.5 py-0.5" style={{ fontSize: "10px" }}>3</span>
            )}
          </button>
        ))}
      </div>

      {/* Overview Tab */}
      {activeTab === "Overview" && (
        <div>
          {/* Stats cards */}
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            {[
              { label: "Active Listings", value: "2", icon: Home, color: "bg-red-50", iconColor: "text-red-600", change: "+1 this week" },
              { label: "Coin Balance", value: "28", icon: Coins, color: "bg-amber-50", iconColor: "text-amber-600", change: "25 spent this month" },
              { label: "Total Views", value: "231", icon: Eye, color: "bg-blue-50", iconColor: "text-blue-600", change: "+45 this week" },
              { label: "Saved Properties", value: "7", icon: Heart, color: "bg-pink-50", iconColor: "text-pink-600", change: "2 new matches" },
            ].map((stat) => (
              <div key={stat.label} className="bg-white border border-slate-200 rounded-xl p-4">
                <div className={`w-10 h-10 ${stat.color} rounded-xl flex items-center justify-center mb-3`}>
                  <stat.icon size={20} className={stat.iconColor} />
                </div>
                <div className="text-slate-900" style={{ fontSize: "24px", fontWeight: 700 }}>{stat.value}</div>
                <div className="text-slate-600" style={{ fontSize: "13px" }}>{stat.label}</div>
                <div className="text-slate-400 mt-1" style={{ fontSize: "11px" }}>{stat.change}</div>
              </div>
            ))}
          </div>

          {/* My properties quick view */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div className="bg-white border border-slate-200 rounded-xl p-5">
              <div className="flex items-center justify-between mb-4">
                <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>My Properties</h2>
                <button onClick={() => setActiveTab("My Properties")} className="text-red-600 hover:text-red-700 flex items-center gap-1" style={{ fontSize: "12px", fontWeight: 600 }}>
                  View all <ArrowUpRight size={12} />
                </button>
              </div>
              <div className="space-y-3">
                {myProperties.map((p) => (
                  <div key={p.id} className="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors">
                    <img src={p.image} alt={p.title} className="w-14 h-12 rounded-lg object-cover" />
                    <div className="flex-1 min-w-0">
                      <div className="text-slate-800" style={{ fontSize: "13px", fontWeight: 600, overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{p.title}</div>
                      <div className="text-slate-500" style={{ fontSize: "11px" }}>{p.location}</div>
                    </div>
                    <div>
                      <span className={`px-2 py-0.5 rounded-md ${
                        p.status === "active" ? "bg-emerald-100 text-emerald-700" :
                        p.status === "pending" ? "bg-amber-100 text-amber-700" :
                        "bg-red-100 text-red-700"
                      }`} style={{ fontSize: "10px", fontWeight: 600 }}>
                        {p.status.toUpperCase()}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
              <button
                onClick={() => navigate("/web/list-property")}
                className="w-full mt-3 border-2 border-dashed border-slate-200 rounded-xl py-3 text-slate-400 hover:border-red-300 hover:text-red-500 transition-colors flex items-center justify-center gap-2"
                style={{ fontSize: "13px" }}
              >
                <Plus size={15} /> Add New Property (5 coins)
              </button>
            </div>

            {/* Recent transactions */}
            <div className="bg-white border border-slate-200 rounded-xl p-5">
              <div className="flex items-center justify-between mb-4">
                <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Recent Coin Activity</h2>
                <button onClick={() => setActiveTab("Coin Wallet")} className="text-red-600 hover:text-red-700 flex items-center gap-1" style={{ fontSize: "12px", fontWeight: 600 }}>
                  View all <ArrowUpRight size={12} />
                </button>
              </div>
              <div className="space-y-2">
                {coinTransactions.slice(0, 5).map((tx) => (
                  <div key={tx.id} className="flex items-center justify-between py-2">
                    <div className="flex items-center gap-2">
                      <div className={`px-1.5 py-0.5 rounded-md ${tx.badge}`} style={{ fontSize: "10px", fontWeight: 700 }}>
                        {tx.amount}
                      </div>
                      <div>
                        <div className="text-slate-700" style={{ fontSize: "12px" }}>{tx.desc}</div>
                        <div className="text-slate-400" style={{ fontSize: "11px" }}>{tx.date}</div>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* My Properties Tab */}
      {activeTab === "My Properties" && (
        <div>
          <div className="flex items-center justify-between mb-4">
            <h2 className="text-slate-900" style={{ fontSize: "18px", fontWeight: 600 }}>My Listings ({myProperties.length})</h2>
            <button className="bg-red-600 hover:bg-red-700 text-white rounded-xl px-4 py-2 flex items-center gap-2 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }} onClick={() => navigate("/web/list-property")}>
              <Plus size={14} /> Add Property
            </button>
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {myProperties.map((p) => (
              <div key={p.id} className="bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow">
                <div className="relative h-40 overflow-hidden">
                  <img src={p.image} alt={p.title} className="w-full h-full object-cover" />
                  <div className={`absolute top-2 left-2 px-2 py-0.5 rounded-md ${
                    p.status === "active" ? "bg-emerald-500 text-white" :
                    p.status === "pending" ? "bg-amber-500 text-white" :
                    "bg-red-500 text-white"
                  }`} style={{ fontSize: "10px", fontWeight: 700 }}>
                    {p.status === "active" ? "✓ LIVE" : p.status === "pending" ? "⏳ PENDING" : "✗ REJECTED"}
                  </div>
                  <button className="absolute top-2 right-2 w-7 h-7 bg-white rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-100 shadow">
                    <MoreVertical size={13} />
                  </button>
                </div>
                <div className="p-4">
                  <h3 className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{p.title}</h3>
                  <p className="text-slate-500" style={{ fontSize: "12px" }}>{p.location}</p>
                  <div className="flex items-center justify-between mt-2">
                    <span className="text-red-600" style={{ fontSize: "15px", fontWeight: 700 }}>{p.priceLabel}</span>
                    <span className="text-slate-400 flex items-center gap-1" style={{ fontSize: "11px" }}><Eye size={11} />{p.myViews}</span>
                  </div>
                  {p.status === "active" && (
                    <div className="flex gap-2 mt-3">
                      <button className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg py-2 flex items-center justify-center gap-1 transition-colors" style={{ fontSize: "12px" }}>
                        <Edit size={12} /> Edit
                      </button>
                      <button className="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg py-2 flex items-center justify-center gap-1 transition-colors" style={{ fontSize: "12px" }}>
                        <Zap size={12} /> Boost
                      </button>
                    </div>
                  )}
                  {p.status === "rejected" && (
                    <div className="mt-2 bg-red-50 rounded-lg px-3 py-2 text-red-600" style={{ fontSize: "11px" }}>
                      Reason: Poor image quality. Coins refunded.
                    </div>
                  )}
                  {p.status === "pending" && (
                    <div className="mt-2 bg-amber-50 rounded-lg px-3 py-2 text-amber-700 flex items-center gap-2" style={{ fontSize: "11px" }}>
                      <Clock size={12} /> Under review (24–48 hours)
                    </div>
                  )}
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* Coin Wallet Tab */}
      {activeTab === "Coin Wallet" && (
        <div>
          {/* Balance card */}
          <div className="bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl p-6 text-white mb-6">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-amber-100 mb-1" style={{ fontSize: "13px" }}>Current Balance</p>
                <div className="flex items-baseline gap-2">
                  <span style={{ fontSize: "48px", fontWeight: 800 }}>28</span>
                  <span className="text-amber-200" style={{ fontSize: "18px" }}>coins</span>
                </div>
                <p className="text-amber-100 mt-1" style={{ fontSize: "12px" }}>≈ NPR 224 value</p>
              </div>
              <div className="text-right">
                <div className="bg-white/20 rounded-xl p-3 mb-2">
                  <div className="text-amber-100" style={{ fontSize: "11px" }}>Total Purchased</div>
                  <div className="text-white" style={{ fontSize: "18px", fontWeight: 700 }}>55 coins</div>
                </div>
                <div className="bg-white/20 rounded-xl p-3">
                  <div className="text-amber-100" style={{ fontSize: "11px" }}>Total Spent</div>
                  <div className="text-white" style={{ fontSize: "18px", fontWeight: 700 }}>27 coins</div>
                </div>
              </div>
            </div>
            <button
              onClick={() => navigate("/web/buy-coins")}
              className="mt-4 bg-white text-amber-600 hover:bg-amber-50 rounded-xl px-5 py-2.5 transition-colors"
              style={{ fontSize: "13px", fontWeight: 700 }}
            >
              + Buy More Coins
            </button>
          </div>

          {/* Transaction history */}
          <div className="bg-white border border-slate-200 rounded-xl">
            <div className="p-4 border-b border-slate-100">
              <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Transaction History</h2>
            </div>
            <div className="divide-y divide-slate-100">
              {coinTransactions.map((tx) => (
                <div key={tx.id} className="flex items-center justify-between px-4 py-3">
                  <div className="flex items-center gap-3">
                    <div className={`w-8 h-8 rounded-full flex items-center justify-center ${
                      tx.type === "purchase" ? "bg-emerald-100" :
                      tx.type === "bonus" ? "bg-blue-100" : "bg-red-100"
                    }`}>
                      {tx.type === "purchase" ? <TrendingUp size={14} className="text-emerald-600" /> :
                       tx.type === "bonus" ? <Coins size={14} className="text-blue-600" /> :
                       <ArrowUpRight size={14} className="text-red-600" />}
                    </div>
                    <div>
                      <div className="text-slate-800" style={{ fontSize: "13px", fontWeight: 500 }}>{tx.desc}</div>
                      <div className="text-slate-400" style={{ fontSize: "11px" }}>{tx.date}</div>
                    </div>
                  </div>
                  <span className={`${tx.badge} px-2 py-1 rounded-lg`} style={{ fontSize: "13px", fontWeight: 700 }}>
                    {tx.amount}
                  </span>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* Favorites Tab */}
      {activeTab === "Favorites" && (
        <div>
          <h2 className="text-slate-900 mb-4" style={{ fontSize: "18px", fontWeight: 600 }}>Saved Properties (7)</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {PROPERTIES.slice(0, 4).map((p) => (
              <div key={p.id} className="bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow group cursor-pointer" onClick={() => navigate(`/web/property/${p.id}`)}>
                <div className="relative h-40 overflow-hidden">
                  <img src={p.image} alt={p.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                  <button className="absolute top-2 right-2 w-8 h-8 bg-red-500 rounded-full flex items-center justify-center text-white shadow hover:bg-red-600">
                    <Heart size={14} fill="white" />
                  </button>
                </div>
                <div className="p-4">
                  <h3 className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{p.title}</h3>
                  <p className="text-slate-500" style={{ fontSize: "12px" }}>{p.location}</p>
                  <div className="flex items-center justify-between mt-2">
                    <span className="text-red-600" style={{ fontSize: "15px", fontWeight: 700 }}>{p.priceLabel}</span>
                    <span className="bg-amber-50 text-amber-700 border border-amber-200 rounded px-1.5 py-0.5" style={{ fontSize: "11px", fontWeight: 600 }}>
                      2 coins
                    </span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* Notifications Tab */}
      {activeTab === "Notifications" && (
        <div className="max-w-2xl">
          <h2 className="text-slate-900 mb-4" style={{ fontSize: "18px", fontWeight: 600 }}>Notifications</h2>
          <div className="space-y-3">
            {notifications.map((n) => (
              <div key={n.id} className={`bg-white border rounded-xl p-4 flex gap-3 ${
                n.type === "success" ? "border-emerald-200" :
                n.type === "warning" ? "border-red-200" : "border-slate-200"
              }`}>
                <div className={`w-9 h-9 rounded-xl flex items-center justify-center shrink-0 ${
                  n.type === "success" ? "bg-emerald-100" :
                  n.type === "warning" ? "bg-red-100" : "bg-blue-100"
                }`}>
                  {n.type === "success" ? <CheckCircle size={18} className="text-emerald-600" /> :
                   n.type === "warning" ? <XCircle size={18} className="text-red-600" /> :
                   <Bell size={18} className="text-blue-600" />}
                </div>
                <div className="flex-1">
                  <p className="text-slate-700" style={{ fontSize: "13px" }}>{n.msg}</p>
                  <p className="text-slate-400 mt-1" style={{ fontSize: "11px" }}>{n.time}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}