import { Outlet, useNavigate, useLocation } from "react-router";
import { useState } from "react";
import {
  LayoutDashboard, Building2, Users, CreditCard, BarChart3, Bell, Settings, Menu, X, LogOut, ChevronRight, AlertCircle
} from "lucide-react";

const navItems = [
  { label: "Overview", path: "/admin", icon: LayoutDashboard, badge: null },
  { label: "Properties", path: "/admin/properties", icon: Building2, badge: "45" },
  { label: "Users", path: "/admin/users", icon: Users, badge: null },
  { label: "Transactions", path: "/admin/transactions", icon: CreditCard, badge: null },
  { label: "Analytics", path: "/admin/analytics", icon: BarChart3, badge: null },
];

export function AdminApp() {
  const navigate = useNavigate();
  const location = useLocation();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const isActive = (path: string) =>
    path === "/admin" ? location.pathname === "/admin" : location.pathname.startsWith(path);

  return (
    <div className="flex h-[calc(100vh-44px)] bg-slate-100 overflow-hidden">
      {/* Sidebar */}
      <div className={`
        fixed inset-y-0 top-[44px] left-0 z-40 w-60 bg-slate-900 text-white flex flex-col transition-transform duration-300
        ${sidebarOpen ? "translate-x-0" : "-translate-x-full"}
        lg:relative lg:top-0 lg:translate-x-0 lg:flex
      `}>
        {/* Logo */}
        <div className="px-5 py-4 border-b border-slate-700">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-red-600 rounded-xl flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "13px", fontWeight: 800 }}>RE</span>
            </div>
            <div>
              <div className="text-white" style={{ fontSize: "13px", fontWeight: 700 }}>Admin Panel</div>
              <div className="text-slate-400" style={{ fontSize: "10px" }}>RealEstate Nepal</div>
            </div>
          </div>
        </div>

        {/* Nav */}
        <nav className="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
          {navItems.map((item) => (
            <button
              key={item.path}
              onClick={() => { navigate(item.path); setSidebarOpen(false); }}
              className={`w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all group ${
                isActive(item.path)
                  ? "bg-red-600 text-white"
                  : "text-slate-400 hover:bg-slate-800 hover:text-white"
              }`}
            >
              <div className="flex items-center gap-3">
                <item.icon size={17} />
                <span style={{ fontSize: "13px", fontWeight: isActive(item.path) ? 600 : 400 }}>{item.label}</span>
              </div>
              {item.badge && (
                <span className={`px-2 py-0.5 rounded-full text-xs font-bold ${isActive(item.path) ? "bg-red-500 text-white" : "bg-red-600 text-white"}`} style={{ fontSize: "10px" }}>
                  {item.badge}
                </span>
              )}
            </button>
          ))}
        </nav>

        {/* Pending alert */}
        <div className="mx-3 mb-4 bg-amber-900/40 border border-amber-700/50 rounded-xl p-3">
          <div className="flex items-center gap-2 text-amber-400 mb-1" style={{ fontSize: "11px", fontWeight: 600 }}>
            <AlertCircle size={13} /> Action Required
          </div>
          <p className="text-amber-200" style={{ fontSize: "10px" }}>
            45 properties pending approval
          </p>
          <button
            onClick={() => navigate("/admin/properties")}
            className="mt-2 flex items-center gap-1 text-amber-400 hover:text-amber-300 transition-colors"
            style={{ fontSize: "11px", fontWeight: 600 }}
          >
            Review now <ChevronRight size={11} />
          </button>
        </div>

        {/* User */}
        <div className="px-3 pb-4 border-t border-slate-700 pt-3">
          <div className="flex items-center gap-3 px-3 py-2">
            <div className="w-8 h-8 bg-red-700 rounded-full flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "11px", fontWeight: 700 }}>SA</span>
            </div>
            <div className="flex-1 min-w-0">
              <div className="text-white" style={{ fontSize: "12px", fontWeight: 600 }}>Super Admin</div>
              <div className="text-slate-400" style={{ fontSize: "10px", overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>admin@realestate.np</div>
            </div>
            <button className="text-slate-400 hover:text-red-400 transition-colors">
              <LogOut size={15} />
            </button>
          </div>
        </div>
      </div>

      {/* Mobile sidebar overlay */}
      {sidebarOpen && (
        <div className="fixed inset-0 bg-black/50 z-30 lg:hidden" onClick={() => setSidebarOpen(false)} />
      )}

      {/* Main content */}
      <div className="flex-1 flex flex-col min-w-0 overflow-hidden">
        {/* Top bar */}
        <div className="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between shrink-0">
          <button
            onClick={() => setSidebarOpen(true)}
            className="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
          >
            <Menu size={20} />
          </button>
          <div className="hidden lg:block">
            <p className="text-slate-900" style={{ fontSize: "15px", fontWeight: 600 }}>
              {navItems.find(n => isActive(n.path))?.label || "Dashboard"}
            </p>
          </div>
          <div className="flex items-center gap-3 ml-auto">
            <button className="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100">
              <Bell size={18} />
              <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>
            <button className="p-2 rounded-lg text-slate-500 hover:bg-slate-100">
              <Settings size={18} />
            </button>
            <div className="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
              <span className="text-red-700" style={{ fontSize: "11px", fontWeight: 700 }}>SA</span>
            </div>
          </div>
        </div>

        {/* Page content */}
        <div className="flex-1 overflow-y-auto">
          <Outlet />
        </div>
      </div>
    </div>
  );
}
