import { Outlet, useNavigate, useLocation } from "react-router";
import { useState, useRef, useEffect } from "react";
import {
  Home, Search, LayoutDashboard, Coins, Bell, Menu, X, LogIn,
  UserCircle, ChevronDown, LogOut, Settings, Plus, Shield
} from "lucide-react";
import { useAuth } from "../../context/AuthContext";

const navLinks = [
  { label: "Home", path: "/web", icon: Home },
  { label: "Browse", path: "/web/browse", icon: Search },
  { label: "Dashboard", path: "/web/dashboard", icon: LayoutDashboard },
  { label: "Buy Coins", path: "/web/buy-coins", icon: Coins },
];

export function WebApp() {
  const navigate = useNavigate();
  const location = useLocation();
  const { user, isLoggedIn, logout } = useAuth();
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [userDropdownOpen, setUserDropdownOpen] = useState(false);
  const dropdownRef = useRef<HTMLDivElement>(null);

  // Hide auth pages from main nav appearance
  const isAuthPage = ["/web/login", "/web/register", "/web/verify-otp"].includes(location.pathname);

  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target as Node)) {
        setUserDropdownOpen(false);
      }
    };
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  const initials = user?.name
    .split(" ")
    .map((n) => n[0])
    .join("")
    .toUpperCase()
    .slice(0, 2) || "??";

  return (
    <div className="min-h-screen bg-slate-50">
      {/* Web Navbar */}
      <nav className="bg-white border-b border-slate-200 sticky top-[44px] z-50 shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6">
          <div className="flex items-center justify-between h-16">
            {/* Logo */}
            <div
              className="flex items-center gap-2 cursor-pointer"
              onClick={() => navigate("/web")}
            >
              <div className="w-9 h-9 bg-red-600 rounded-lg flex items-center justify-center">
                <span className="text-white" style={{ fontSize: "14px", fontWeight: 800 }}>RE</span>
              </div>
              <div>
                <div className="text-slate-900" style={{ fontSize: "15px", fontWeight: 700, lineHeight: 1.2 }}>
                  RealEstate<span className="text-red-600">Nepal</span>
                </div>
                <div className="text-slate-400" style={{ fontSize: "10px" }}>Coin-Based Marketplace</div>
              </div>
            </div>

            {/* Desktop Nav */}
            <div className="hidden md:flex items-center gap-1">
              {navLinks.map((link) => {
                const isActive =
                  link.path === "/web"
                    ? location.pathname === "/web"
                    : location.pathname.startsWith(link.path);
                return (
                  <button
                    key={link.path}
                    onClick={() => navigate(link.path)}
                    className={`flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm transition-colors ${
                      isActive
                        ? "bg-red-50 text-red-600"
                        : "text-slate-600 hover:bg-slate-50 hover:text-slate-900"
                    }`}
                  >
                    <link.icon size={15} />
                    {link.label}
                  </button>
                );
              })}
              {/* List Property CTA */}
              <button
                onClick={() => navigate("/web/list-property")}
                className={`flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm transition-colors ${
                  location.pathname === "/web/list-property"
                    ? "bg-red-600 text-white"
                    : "bg-red-50 text-red-600 hover:bg-red-100"
                }`}
              >
                <Plus size={14} />
                List Property
              </button>
            </div>

            {/* Right side */}
            <div className="hidden md:flex items-center gap-2">
              {isLoggedIn && user ? (
                <>
                  {/* Coin balance */}
                  <button
                    onClick={() => navigate("/web/buy-coins")}
                    className="flex items-center gap-1.5 bg-amber-50 border border-amber-200 rounded-lg px-3 py-1.5 hover:bg-amber-100 transition-colors"
                  >
                    <div className="w-5 h-5 bg-amber-400 rounded-full flex items-center justify-center">
                      <span className="text-white" style={{ fontSize: "9px", fontWeight: 700 }}>C</span>
                    </div>
                    <span className="text-amber-700" style={{ fontSize: "13px", fontWeight: 600 }}>{user.coins} coins</span>
                  </button>

                  {/* Notifications */}
                  <button className="relative w-9 h-9 flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-500">
                    <Bell size={18} />
                    <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                  </button>

                  {/* User avatar + dropdown */}
                  <div className="relative" ref={dropdownRef}>
                    <button
                      onClick={() => setUserDropdownOpen(!userDropdownOpen)}
                      className="flex items-center gap-2 pl-1 pr-2 py-1 rounded-xl hover:bg-slate-100 transition-colors"
                    >
                      <div className="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <span className="text-red-700" style={{ fontSize: "12px", fontWeight: 700 }}>{initials}</span>
                      </div>
                      <span className="text-slate-700" style={{ fontSize: "13px", fontWeight: 500 }}>{user.name.split(" ")[0]}</span>
                      <ChevronDown size={14} className={`text-slate-400 transition-transform ${userDropdownOpen ? "rotate-180" : ""}`} />
                    </button>

                    {/* Dropdown menu */}
                    {userDropdownOpen && (
                      <div className="absolute right-0 top-full mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50">
                        {/* User info */}
                        <div className="px-4 py-3 border-b border-slate-100">
                          <div className="flex items-center gap-2">
                            <div className="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center">
                              <span className="text-red-700" style={{ fontSize: "12px", fontWeight: 700 }}>{initials}</span>
                            </div>
                            <div>
                              <div className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>{user.name}</div>
                              <div className="text-slate-500" style={{ fontSize: "11px" }}>+977 {user.phone}</div>
                            </div>
                          </div>
                          {user.verified && (
                            <div className="flex items-center gap-1 mt-2 bg-emerald-50 rounded-lg px-2 py-1">
                              <Shield size={10} className="text-emerald-600" />
                              <span className="text-emerald-600" style={{ fontSize: "10px", fontWeight: 600 }}>Verified Account</span>
                            </div>
                          )}
                        </div>

                        {/* Coin balance */}
                        <div className="px-4 py-2 border-b border-slate-100">
                          <div className="flex items-center justify-between">
                            <span className="text-slate-600" style={{ fontSize: "12px" }}>Coin Balance</span>
                            <div className="flex items-center gap-1">
                              <span className="text-amber-600" style={{ fontSize: "13px", fontWeight: 700 }}>{user.coins} coins</span>
                            </div>
                          </div>
                        </div>

                        {/* Menu items */}
                        {[
                          { label: "My Dashboard", icon: LayoutDashboard, path: "/web/dashboard" },
                          { label: "List a Property", icon: Plus, path: "/web/list-property" },
                          { label: "Account Settings", icon: Settings, path: "/web/account" },
                          { label: "Buy Coins", icon: Coins, path: "/web/buy-coins" },
                        ].map((item) => (
                          <button
                            key={item.path}
                            onClick={() => { navigate(item.path); setUserDropdownOpen(false); }}
                            className="w-full flex items-center gap-2.5 px-4 py-2.5 hover:bg-slate-50 transition-colors text-left"
                          >
                            <item.icon size={15} className="text-slate-500" />
                            <span className="text-slate-700" style={{ fontSize: "13px" }}>{item.label}</span>
                          </button>
                        ))}

                        <div className="border-t border-slate-100 mt-1">
                          <button
                            onClick={() => { logout(); setUserDropdownOpen(false); navigate("/web"); }}
                            className="w-full flex items-center gap-2.5 px-4 py-2.5 hover:bg-red-50 transition-colors text-left"
                          >
                            <LogOut size={15} className="text-red-500" />
                            <span className="text-red-600" style={{ fontSize: "13px" }}>Sign Out</span>
                          </button>
                        </div>
                      </div>
                    )}
                  </div>
                </>
              ) : (
                <>
                  <button
                    onClick={() => navigate("/web/login")}
                    className="flex items-center gap-1.5 px-4 py-2 text-slate-700 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors"
                    style={{ fontSize: "13px", fontWeight: 500 }}
                  >
                    <LogIn size={15} />
                    Sign In
                  </button>
                  <button
                    onClick={() => navigate("/web/register")}
                    className="flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors shadow-sm shadow-red-100"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    <UserCircle size={15} />
                    Register Free
                  </button>
                </>
              )}
            </div>

            {/* Mobile menu button */}
            <button
              className="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            >
              {mobileMenuOpen ? <X size={20} /> : <Menu size={20} />}
            </button>
          </div>
        </div>

        {/* Mobile menu */}
        {mobileMenuOpen && (
          <div className="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            {navLinks.map((link) => (
              <button
                key={link.path}
                onClick={() => { navigate(link.path); setMobileMenuOpen(false); }}
                className="flex items-center gap-2 w-full px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm"
              >
                <link.icon size={15} />
                {link.label}
              </button>
            ))}
            <button
              onClick={() => { navigate("/web/list-property"); setMobileMenuOpen(false); }}
              className="flex items-center gap-2 w-full px-3 py-2 rounded-lg bg-red-50 text-red-600 text-sm"
            >
              <Plus size={15} />
              List Property
            </button>
            <div className="pt-2 border-t border-slate-100 space-y-2">
              {isLoggedIn && user ? (
                <>
                  <div className="flex items-center gap-3 px-3 py-2">
                    <div className="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center">
                      <span className="text-red-700" style={{ fontSize: "13px", fontWeight: 700 }}>{initials}</span>
                    </div>
                    <div>
                      <div className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>{user.name}</div>
                      <div className="flex items-center gap-1">
                        <span className="text-amber-600" style={{ fontSize: "12px", fontWeight: 600 }}>{user.coins} coins</span>
                      </div>
                    </div>
                  </div>
                  <button
                    onClick={() => { navigate("/web/account"); setMobileMenuOpen(false); }}
                    className="flex items-center gap-2 w-full px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm"
                  >
                    <Settings size={15} /> Account Settings
                  </button>
                  <button
                    onClick={() => { logout(); setMobileMenuOpen(false); navigate("/web"); }}
                    className="flex items-center gap-2 w-full px-3 py-2 rounded-lg text-red-600 bg-red-50 text-sm"
                  >
                    <LogOut size={15} /> Sign Out
                  </button>
                </>
              ) : (
                <div className="flex gap-2">
                  <button
                    onClick={() => { navigate("/web/login"); setMobileMenuOpen(false); }}
                    className="flex-1 border border-slate-200 text-slate-700 rounded-lg px-3 py-2 text-sm text-center"
                  >
                    Sign In
                  </button>
                  <button
                    onClick={() => { navigate("/web/register"); setMobileMenuOpen(false); }}
                    className="flex-1 bg-red-600 text-white rounded-lg px-3 py-2 text-sm text-center"
                    style={{ fontWeight: 600 }}
                  >
                    Register Free
                  </button>
                </div>
              )}
            </div>
          </div>
        )}
      </nav>

      {/* Page Content */}
      <Outlet />
    </div>
  );
}
