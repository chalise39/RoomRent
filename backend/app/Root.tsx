import { Outlet, useLocation, useNavigate } from "react-router";
import { AuthProvider } from "./context/AuthContext";

export default function Root() {
  const location = useLocation();
  const navigate = useNavigate();

  const surface = location.pathname.startsWith("/admin")
    ? "admin"
    : location.pathname.startsWith("/mobile")
    ? "mobile"
    : "web";

  return (
    <AuthProvider>
      <div className="min-h-screen bg-slate-100">
        {/* Surface Switcher */}
        <div className="bg-slate-900 text-white px-4 py-2 flex items-center justify-between sticky top-0 z-[100]">
          <div className="flex items-center gap-2">
            <div className="w-6 h-6 rounded-full bg-red-600 flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "10px", fontWeight: 700 }}>RE</span>
            </div>
            <span className="text-white" style={{ fontSize: "13px", fontWeight: 600, letterSpacing: "0.5px" }}>
              RealEstate Nepal — UI Prototype
            </span>
          </div>
          <div className="flex items-center gap-1 bg-slate-800 rounded-lg p-1">
            <button
              onClick={() => navigate("/web")}
              className={`px-3 py-1.5 rounded-md transition-all text-xs font-medium flex items-center gap-1.5 ${
                surface === "web"
                  ? "bg-red-600 text-white shadow"
                  : "text-slate-400 hover:text-white"
              }`}
            >
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <path d="M3 9h18M9 21V9"/>
              </svg>
              Web App
            </button>
            <button
              onClick={() => navigate("/mobile")}
              className={`px-3 py-1.5 rounded-md transition-all text-xs font-medium flex items-center gap-1.5 ${
                surface === "mobile"
                  ? "bg-red-600 text-white shadow"
                  : "text-slate-400 hover:text-white"
              }`}
            >
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <rect x="5" y="2" width="14" height="20" rx="2"/>
                <circle cx="12" cy="18" r="1"/>
              </svg>
              Mobile App
            </button>
            <button
              onClick={() => navigate("/admin")}
              className={`px-3 py-1.5 rounded-md transition-all text-xs font-medium flex items-center gap-1.5 ${
                surface === "admin"
                  ? "bg-red-600 text-white shadow"
                  : "text-slate-400 hover:text-white"
              }`}
            >
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              Admin Dashboard
            </button>
          </div>
        </div>
        <Outlet />
      </div>
    </AuthProvider>
  );
}