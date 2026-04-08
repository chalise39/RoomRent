import { useNavigate } from "react-router";
import { Users, Building2, CreditCard, Coins, TrendingUp, Clock, CheckCircle, AlertTriangle, ArrowUpRight, Eye, Zap, UserPlus } from "lucide-react";
import { AreaChart, Area, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, BarChart, Bar } from "recharts";

const revenueData = [
  { date: "Mar 18", revenue: 12400, coins: 45 },
  { date: "Mar 19", revenue: 18700, coins: 72 },
  { date: "Mar 20", revenue: 15200, coins: 58 },
  { date: "Mar 21", revenue: 21300, coins: 81 },
  { date: "Mar 22", revenue: 19800, coins: 75 },
  { date: "Mar 23", revenue: 24500, coins: 95 },
  { date: "Mar 24", revenue: 28900, coins: 112 },
];

const activityData = [
  { time: "8AM", listings: 2, views: 18, purchases: 3 },
  { time: "9AM", listings: 5, views: 34, purchases: 8 },
  { time: "10AM", listings: 8, views: 52, purchases: 12 },
  { time: "11AM", listings: 6, views: 47, purchases: 9 },
  { time: "12PM", listings: 4, views: 38, purchases: 6 },
  { time: "1PM", listings: 7, views: 55, purchases: 11 },
  { time: "2PM", listings: 9, views: 61, purchases: 14 },
];

const recentActivity = [
  { type: "property", msg: "New property submitted — 2BHK in Baneshwor", time: "2m ago", icon: Building2, color: "text-blue-600 bg-blue-50" },
  { type: "payment", msg: "Sita Sharma purchased Standard Pack (NPR 200)", time: "8m ago", icon: CreditCard, color: "text-emerald-600 bg-emerald-50" },
  { type: "user", msg: "New user registered — Hari KC", time: "15m ago", icon: UserPlus, color: "text-violet-600 bg-violet-50" },
  { type: "boost", msg: "Property boosted — Villa in Lazimpat", time: "22m ago", icon: Zap, color: "text-amber-600 bg-amber-50" },
  { type: "approval", msg: "Property approved — Land plot in Bhaktapur", time: "35m ago", icon: CheckCircle, color: "text-emerald-600 bg-emerald-50" },
  { type: "payment", msg: "Ram Prasad purchased Premium Pack (NPR 350)", time: "1h ago", icon: CreditCard, color: "text-emerald-600 bg-emerald-50" },
];

const pendingActions = [
  { label: "Properties Pending Approval", count: 45, icon: Building2, color: "text-amber-600", bg: "bg-amber-50", path: "/admin/properties" },
  { label: "Refund Requests", count: 3, icon: CreditCard, color: "text-red-600", bg: "bg-red-50", path: "/admin/transactions" },
  { label: "Reported Listings", count: 12, icon: AlertTriangle, color: "text-orange-600", bg: "bg-orange-50", path: "/admin/properties" },
  { label: "User Verifications", count: 5, icon: Users, color: "text-blue-600", bg: "bg-blue-50", path: "/admin/users" },
];

export function AdminOverview() {
  const navigate = useNavigate();

  return (
    <div className="p-4 sm:p-6 space-y-6">
      {/* Stats cards */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {[
          { label: "Total Users", value: "12,543", change: "+234 this week", icon: Users, iconBg: "bg-violet-50", iconColor: "text-violet-600", trend: "up" },
          { label: "Active Properties", value: "4,231", change: "+56 today", icon: Building2, iconBg: "bg-blue-50", iconColor: "text-blue-600", trend: "up" },
          { label: "Today's Revenue", value: "NPR 45,600", change: "+18% vs yesterday", icon: CreditCard, iconBg: "bg-emerald-50", iconColor: "text-emerald-600", trend: "up" },
          { label: "Coin Transactions", value: "234", change: "this month: 4,521", icon: Coins, iconBg: "bg-amber-50", iconColor: "text-amber-600", trend: "up" },
        ].map((stat) => (
          <div key={stat.label} className="bg-white border border-slate-200 rounded-xl p-4">
            <div className="flex items-start justify-between mb-3">
              <div className={`w-10 h-10 ${stat.iconBg} rounded-xl flex items-center justify-center`}>
                <stat.icon size={20} className={stat.iconColor} />
              </div>
              <div className="flex items-center gap-1 text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg" style={{ fontSize: "11px", fontWeight: 600 }}>
                <TrendingUp size={10} /> +
              </div>
            </div>
            <div className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>{stat.value}</div>
            <div className="text-slate-600 mt-0.5" style={{ fontSize: "12px" }}>{stat.label}</div>
            <div className="text-slate-400 mt-1" style={{ fontSize: "11px" }}>{stat.change}</div>
          </div>
        ))}
      </div>

      {/* Pending actions */}
      <div className="bg-white border border-slate-200 rounded-xl p-5">
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Pending Actions</h2>
          <span className="bg-red-100 text-red-600 rounded-full px-2 py-0.5" style={{ fontSize: "11px", fontWeight: 700 }}>65 total</span>
        </div>
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
          {pendingActions.map((action) => (
            <button
              key={action.label}
              onClick={() => navigate(action.path)}
              className={`${action.bg} rounded-xl p-4 text-left hover:opacity-80 transition-opacity`}
            >
              <div className="flex items-center justify-between mb-2">
                <action.icon size={18} className={action.color} />
                <ArrowUpRight size={14} className={action.color} />
              </div>
              <div className={`${action.color}`} style={{ fontSize: "24px", fontWeight: 800 }}>{action.count}</div>
              <div className="text-slate-600 mt-0.5" style={{ fontSize: "11px" }}>{action.label}</div>
            </button>
          ))}
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {/* Revenue chart */}
        <div className="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-5">
          <div className="flex items-center justify-between mb-4">
            <div>
              <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Revenue (Last 7 Days)</h2>
              <p className="text-slate-500" style={{ fontSize: "12px" }}>NPR 1,40,800 total</p>
            </div>
            <select className="bg-slate-50 border border-slate-200 rounded-lg px-2 py-1 text-slate-600 outline-none" style={{ fontSize: "12px" }}>
              <option>Last 7 days</option>
              <option>Last 30 days</option>
              <option>This month</option>
            </select>
          </div>
          <div style={{ height: 200 }}>
            <ResponsiveContainer width="100%" height="100%">
              <AreaChart data={revenueData} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" />
                <XAxis dataKey="date" tick={{ fontSize: 11, fill: "#94a3b8" }} axisLine={false} tickLine={false} />
                <YAxis tick={{ fontSize: 11, fill: "#94a3b8" }} axisLine={false} tickLine={false} tickFormatter={(v) => `${(v/1000).toFixed(0)}k`} />
                <Tooltip
                  formatter={(v: number) => [`NPR ${v.toLocaleString()}`, "Revenue"]}
                  contentStyle={{ borderRadius: 8, border: "1px solid #e2e8f0", fontSize: 12 }}
                />
                <Area type="monotone" dataKey="revenue" stroke="#dc2626" fill="#fef2f2" strokeWidth={2} />
              </AreaChart>
            </ResponsiveContainer>
          </div>
        </div>

        {/* Activity chart */}
        <div className="bg-white border border-slate-200 rounded-xl p-5">
          <div className="mb-4">
            <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Today's Activity</h2>
            <p className="text-slate-500" style={{ fontSize: "12px" }}>Listings, views, purchases</p>
          </div>
          <div style={{ height: 200 }}>
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={activityData} margin={{ top: 5, right: 0, left: -20, bottom: 0 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" />
                <XAxis dataKey="time" tick={{ fontSize: 10, fill: "#94a3b8" }} axisLine={false} tickLine={false} />
                <YAxis tick={{ fontSize: 10, fill: "#94a3b8" }} axisLine={false} tickLine={false} />
                <Tooltip contentStyle={{ borderRadius: 8, border: "1px solid #e2e8f0", fontSize: 11 }} />
                <Bar dataKey="listings" fill="#dc2626" radius={[3, 3, 0, 0]} />
                <Bar dataKey="views" fill="#f59e0b" radius={[3, 3, 0, 0]} />
                <Bar dataKey="purchases" fill="#10b981" radius={[3, 3, 0, 0]} />
              </BarChart>
            </ResponsiveContainer>
          </div>
        </div>
      </div>

      {/* Recent activity */}
      <div className="bg-white border border-slate-200 rounded-xl p-5">
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-slate-900" style={{ fontSize: "16px", fontWeight: 600 }}>Recent Activity</h2>
          <button className="text-red-600 flex items-center gap-1" style={{ fontSize: "12px", fontWeight: 600 }}>View all <ArrowUpRight size={12} /></button>
        </div>
        <div className="space-y-2">
          {recentActivity.map((activity, i) => (
            <div key={i} className="flex items-center gap-3 py-2">
              <div className={`w-8 h-8 rounded-xl flex items-center justify-center shrink-0 ${activity.color}`}>
                <activity.icon size={15} />
              </div>
              <div className="flex-1 min-w-0">
                <p className="text-slate-700" style={{ fontSize: "13px", overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{activity.msg}</p>
              </div>
              <span className="text-slate-400 shrink-0" style={{ fontSize: "11px" }}>{activity.time}</span>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}
