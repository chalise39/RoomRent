import {
  AreaChart, Area, BarChart, Bar, PieChart, Pie, Cell, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, Legend
} from "recharts";
import { TrendingUp, TrendingDown, Users, Building2, Coins, CreditCard } from "lucide-react";

const revenueMonthly = [
  { month: "Oct", revenue: 185000, coinSales: 162000, boosts: 23000, users: 890 },
  { month: "Nov", revenue: 210000, coinSales: 183000, boosts: 27000, users: 1020 },
  { month: "Dec", revenue: 265000, coinSales: 228000, boosts: 37000, users: 1180 },
  { month: "Jan", revenue: 298000, coinSales: 254000, boosts: 44000, users: 1340 },
  { month: "Feb", revenue: 345000, coinSales: 298500, boosts: 46500, users: 1234 },
  { month: "Mar", revenue: 412000, coinSales: 356000, boosts: 56000, users: 1560 },
];

const propertyTypes = [
  { name: "Apartment", value: 42, color: "#dc2626" },
  { name: "House", value: 28, color: "#2563eb" },
  { name: "Land", value: 15, color: "#16a34a" },
  { name: "Villa", value: 10, color: "#f59e0b" },
  { name: "Commercial", value: 5, color: "#7c3aed" },
];

const topLocations = [
  { name: "Kathmandu", listings: 1842, revenue: 145000, color: "bg-red-500" },
  { name: "Lalitpur", listings: 756, revenue: 62000, color: "bg-blue-500" },
  { name: "Bhaktapur", listings: 423, revenue: 38000, color: "bg-emerald-500" },
  { name: "Pokhara", listings: 312, revenue: 28000, color: "bg-amber-500" },
  { name: "Biratnagar", listings: 215, revenue: 19000, color: "bg-purple-500" },
];

const coinPackageStats = [
  { name: "Starter", sales: 342, revenue: 34200, color: "#94a3b8" },
  { name: "Standard", sales: 567, revenue: 113400, color: "#dc2626" },
  { name: "Premium", sales: 213, revenue: 74550, color: "#f59e0b" },
  { name: "Enterprise", sales: 87, revenue: 52200, color: "#16a34a" },
];

const userGrowth = [
  { month: "Oct", total: 8920, new: 680, active: 6230 },
  { month: "Nov", total: 9780, new: 860, active: 6890 },
  { month: "Dec", total: 10600, new: 820, active: 7450 },
  { month: "Jan", total: 11340, new: 740, active: 7980 },
  { month: "Feb", total: 12574, new: 1234, active: 8567 },
  { month: "Mar", total: 14134, new: 1560, active: 9890 },
];

const kpis = [
  { label: "Monthly Revenue", value: "NPR 4.12L", change: "+19.4%", up: true, icon: CreditCard, color: "text-emerald-600", bg: "bg-emerald-50" },
  { label: "New Users", value: "1,560", change: "+26.5%", up: true, icon: Users, color: "text-blue-600", bg: "bg-blue-50" },
  { label: "Active Listings", value: "4,231", change: "+8.2%", up: true, icon: Building2, color: "text-violet-600", bg: "bg-violet-50" },
  { label: "Coin Transactions", value: "4,521", change: "+31.2%", up: true, icon: Coins, color: "text-amber-600", bg: "bg-amber-50" },
  { label: "Approval Rate", value: "94.5%", change: "+1.2%", up: true, icon: Building2, color: "text-emerald-600", bg: "bg-emerald-50" },
  { label: "Churn Rate", value: "2.3%", change: "-0.5%", up: false, icon: Users, color: "text-red-600", bg: "bg-red-50" },
];

export function AdminAnalytics() {
  return (
    <div className="p-4 sm:p-6 space-y-6">
      {/* Period selector */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>Analytics & Reports</h1>
          <p className="text-slate-500" style={{ fontSize: "13px" }}>Platform performance — March 2026</p>
        </div>
        <div className="flex items-center gap-2">
          <select className="bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none" style={{ fontSize: "13px" }}>
            <option>Last 6 months</option>
            <option>Last 30 days</option>
            <option>This year</option>
          </select>
          <button className="bg-red-600 hover:bg-red-700 text-white rounded-xl px-4 py-2 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
            Export CSV
          </button>
        </div>
      </div>

      {/* KPI Grid */}
      <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        {kpis.map((kpi) => (
          <div key={kpi.label} className="bg-white border border-slate-200 rounded-xl p-4">
            <div className={`w-9 h-9 ${kpi.bg} rounded-xl flex items-center justify-center mb-3`}>
              <kpi.icon size={17} className={kpi.color} />
            </div>
            <p className="text-slate-900" style={{ fontSize: "18px", fontWeight: 700 }}>{kpi.value}</p>
            <p className="text-slate-500" style={{ fontSize: "11px" }}>{kpi.label}</p>
            <div className={`flex items-center gap-1 mt-1 ${kpi.up ? "text-emerald-600" : "text-red-500"}`} style={{ fontSize: "11px", fontWeight: 600 }}>
              {kpi.up ? <TrendingUp size={11} /> : <TrendingDown size={11} />}
              {kpi.change}
            </div>
          </div>
        ))}
      </div>

      {/* Revenue chart */}
      <div className="bg-white border border-slate-200 rounded-xl p-5">
        <div className="flex items-center justify-between mb-4">
          <div>
            <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Revenue Breakdown</h2>
            <p className="text-slate-500" style={{ fontSize: "12px" }}>Coin sales vs. boost revenue</p>
          </div>
          <div className="flex items-center gap-3">
            <div className="flex items-center gap-1.5" style={{ fontSize: "11px", color: "#64748b" }}>
              <div className="w-3 h-3 bg-red-500 rounded-sm"></div> Coin Sales
            </div>
            <div className="flex items-center gap-1.5" style={{ fontSize: "11px", color: "#64748b" }}>
              <div className="w-3 h-3 bg-amber-400 rounded-sm"></div> Boosts
            </div>
          </div>
        </div>
        <div style={{ height: 240 }}>
          <ResponsiveContainer width="100%" height="100%">
            <BarChart data={revenueMonthly} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
              <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" />
              <XAxis dataKey="month" tick={{ fontSize: 12, fill: "#94a3b8" }} axisLine={false} tickLine={false} />
              <YAxis tick={{ fontSize: 11, fill: "#94a3b8" }} axisLine={false} tickLine={false} tickFormatter={(v) => `${(v/1000).toFixed(0)}k`} />
              <Tooltip
                formatter={(v: number, name: string) => [`NPR ${v.toLocaleString()}`, name === "coinSales" ? "Coin Sales" : "Boosts"]}
                contentStyle={{ borderRadius: 8, border: "1px solid #e2e8f0", fontSize: 12 }}
              />
              <Bar dataKey="coinSales" fill="#dc2626" radius={[4, 4, 0, 0]} stackId="a" />
              <Bar dataKey="boosts" fill="#f59e0b" radius={[4, 4, 0, 0]} stackId="a" />
            </BarChart>
          </ResponsiveContainer>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {/* User growth */}
        <div className="bg-white border border-slate-200 rounded-xl p-5">
          <h2 className="text-slate-900 mb-1" style={{ fontSize: "16px", fontWeight: 600 }}>User Growth</h2>
          <p className="text-slate-500 mb-4" style={{ fontSize: "12px" }}>New vs. active users per month</p>
          <div style={{ height: 200 }}>
            <ResponsiveContainer width="100%" height="100%">
              <AreaChart data={userGrowth} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" />
                <XAxis dataKey="month" tick={{ fontSize: 11, fill: "#94a3b8" }} axisLine={false} tickLine={false} />
                <YAxis tick={{ fontSize: 11, fill: "#94a3b8" }} axisLine={false} tickLine={false} tickFormatter={(v) => `${(v/1000).toFixed(1)}k`} />
                <Tooltip contentStyle={{ borderRadius: 8, border: "1px solid #e2e8f0", fontSize: 12 }} />
                <Area type="monotone" dataKey="active" stroke="#2563eb" fill="#eff6ff" strokeWidth={2} name="Active Users" />
                <Area type="monotone" dataKey="new" stroke="#10b981" fill="#f0fdf4" strokeWidth={2} name="New Users" />
              </AreaChart>
            </ResponsiveContainer>
          </div>
        </div>

        {/* Property types */}
        <div className="bg-white border border-slate-200 rounded-xl p-5">
          <h2 className="text-slate-900 mb-1" style={{ fontSize: "16px", fontWeight: 600 }}>Property Type Distribution</h2>
          <p className="text-slate-500 mb-4" style={{ fontSize: "12px" }}>Breakdown of all active listings</p>
          <div className="flex items-center gap-4">
            <div style={{ height: 180, width: 180, flexShrink: 0 }}>
              <ResponsiveContainer width="100%" height="100%">
                <PieChart>
                  <Pie
                    data={propertyTypes}
                    cx="50%"
                    cy="50%"
                    innerRadius={50}
                    outerRadius={80}
                    paddingAngle={3}
                    dataKey="value"
                  >
                    {propertyTypes.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={entry.color} />
                    ))}
                  </Pie>
                  <Tooltip formatter={(v: number) => [`${v}%`, ""]} contentStyle={{ borderRadius: 8, fontSize: 12 }} />
                </PieChart>
              </ResponsiveContainer>
            </div>
            <div className="flex-1 space-y-2">
              {propertyTypes.map((type) => (
                <div key={type.name} className="flex items-center justify-between">
                  <div className="flex items-center gap-2">
                    <div className="w-3 h-3 rounded-sm" style={{ background: type.color }}></div>
                    <span className="text-slate-700" style={{ fontSize: "12px" }}>{type.name}</span>
                  </div>
                  <span className="text-slate-900" style={{ fontSize: "12px", fontWeight: 600 }}>{type.value}%</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Coin packages & locations */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {/* Coin package performance */}
        <div className="bg-white border border-slate-200 rounded-xl p-5">
          <h2 className="text-slate-900 mb-4" style={{ fontSize: "16px", fontWeight: 600 }}>Coin Package Performance</h2>
          <div className="space-y-3">
            {coinPackageStats.map((pkg) => (
              <div key={pkg.name}>
                <div className="flex items-center justify-between mb-1">
                  <span className="text-slate-700" style={{ fontSize: "13px", fontWeight: 500 }}>{pkg.name} Pack</span>
                  <div className="flex items-center gap-3">
                    <span className="text-slate-500" style={{ fontSize: "11px" }}>{pkg.sales} sales</span>
                    <span className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>NPR {(pkg.revenue / 1000).toFixed(0)}k</span>
                  </div>
                </div>
                <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                  <div
                    className="h-full rounded-full transition-all"
                    style={{ width: `${(pkg.sales / 567) * 100}%`, background: pkg.color }}
                  ></div>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Top locations */}
        <div className="bg-white border border-slate-200 rounded-xl p-5">
          <h2 className="text-slate-900 mb-4" style={{ fontSize: "16px", fontWeight: 600 }}>Top Locations by Listings</h2>
          <div className="space-y-3">
            {topLocations.map((loc, i) => (
              <div key={loc.name} className="flex items-center gap-3">
                <div className="w-6 h-6 bg-slate-100 rounded-full flex items-center justify-center shrink-0" style={{ fontSize: "10px", fontWeight: 700, color: "#64748b" }}>
                  {i + 1}
                </div>
                <div className="flex-1">
                  <div className="flex items-center justify-between mb-1">
                    <span className="text-slate-700" style={{ fontSize: "13px", fontWeight: 500 }}>{loc.name}</span>
                    <span className="text-slate-500" style={{ fontSize: "11px" }}>{loc.listings} listings</span>
                  </div>
                  <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div
                      className={`h-full rounded-full ${loc.color}`}
                      style={{ width: `${(loc.listings / 1842) * 100}%` }}
                    ></div>
                  </div>
                </div>
                <span className="text-slate-900 shrink-0" style={{ fontSize: "12px", fontWeight: 600 }}>
                  NPR {(loc.revenue / 1000).toFixed(0)}k
                </span>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
