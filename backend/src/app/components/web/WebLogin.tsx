import { useState } from "react";
import { useNavigate } from "react-router";
import { Eye, EyeOff, Phone, Lock, ArrowRight, ChevronLeft, Coins } from "lucide-react";
import { useAuth } from "../../context/AuthContext";

const BG_IMAGE =
  "https://images.unsplash.com/photo-1601062224947-3ca636754fb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080";

export function WebLogin() {
  const navigate = useNavigate();
  const { login } = useAuth();

  const [phone, setPhone] = useState("");
  const [password, setPassword] = useState("");
  const [showPass, setShowPass] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [mode, setMode] = useState<"login" | "forgot">("login");
  const [forgotPhone, setForgotPhone] = useState("");
  const [forgotSent, setForgotSent] = useState(false);

  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    if (!phone || !password) {
      setError("Please fill in all fields.");
      return;
    }
    if (phone.length < 10) {
      setError("Enter a valid 10-digit phone number.");
      return;
    }
    setLoading(true);
    setTimeout(() => {
      login({
        name: "Ram Sharma",
        phone,
        email: "ram.sharma@email.com",
        coins: 28,
        memberSince: "Jan 2025",
        verified: true,
      });
      setLoading(false);
      navigate("/web/dashboard");
    }, 1400);
  };

  const handleForgot = (e: React.FormEvent) => {
    e.preventDefault();
    if (!forgotPhone || forgotPhone.length < 10) {
      setError("Enter a valid 10-digit phone number.");
      return;
    }
    setLoading(true);
    setTimeout(() => {
      setLoading(false);
      setForgotSent(true);
    }, 1200);
  };

  return (
    <div className="min-h-[calc(100vh-44px)] flex">
      {/* Left panel — branding */}
      <div className="hidden lg:flex lg:w-[52%] relative overflow-hidden">
        <img
          src={BG_IMAGE}
          alt="Kathmandu"
          className="absolute inset-0 w-full h-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-slate-900/75 to-red-900/60" />
        <div className="relative z-10 flex flex-col justify-between p-12 w-full">
          {/* Logo */}
          <div
            className="flex items-center gap-3 cursor-pointer"
            onClick={() => navigate("/web")}
          >
            <div className="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg">
              <span className="text-white" style={{ fontSize: "15px", fontWeight: 800 }}>RE</span>
            </div>
            <div>
              <div className="text-white" style={{ fontSize: "18px", fontWeight: 700, lineHeight: 1.2 }}>
                RealEstate<span className="text-red-400">Nepal</span>
              </div>
              <div className="text-slate-400" style={{ fontSize: "11px" }}>Coin-Based Marketplace</div>
            </div>
          </div>

          {/* Middle content */}
          <div>
            <div className="mb-8">
              <h1 className="text-white mb-3" style={{ fontSize: "36px", fontWeight: 800, lineHeight: 1.2 }}>
                Nepal's smartest<br />
                <span className="text-red-400">real estate</span> platform
              </h1>
              <p className="text-slate-300" style={{ fontSize: "15px", lineHeight: 1.7 }}>
                Browse properties, list yours, and connect with owners — all with a simple coin system. No subscriptions, no hidden fees.
              </p>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-3 gap-4 mb-8">
              {[
                { label: "Active Listings", value: "4,231" },
                { label: "Verified Users", value: "12,543" },
                { label: "Avg. Response", value: "< 2 hrs" },
              ].map((s) => (
                <div key={s.label} className="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                  <div className="text-white" style={{ fontSize: "22px", fontWeight: 800 }}>{s.value}</div>
                  <div className="text-slate-400" style={{ fontSize: "11px" }}>{s.label}</div>
                </div>
              ))}
            </div>

            {/* Coin badge */}
            <div className="flex items-center gap-3 bg-amber-500/20 border border-amber-500/30 rounded-xl p-4">
              <div className="w-10 h-10 bg-amber-400 rounded-full flex items-center justify-center shrink-0">
                <Coins size={20} className="text-white" />
              </div>
              <div>
                <div className="text-white" style={{ fontSize: "13px", fontWeight: 600 }}>5 Free Coins on Sign Up</div>
                <div className="text-amber-300" style={{ fontSize: "11px" }}>Use coins to browse, list, and contact owners</div>
              </div>
            </div>
          </div>

          {/* Testimonial */}
          <div className="bg-white/10 backdrop-blur-sm rounded-xl p-5 border border-white/10">
            <p className="text-slate-300 mb-3" style={{ fontSize: "13px", lineHeight: 1.7, fontStyle: "italic" }}>
              "Found my dream apartment in Baneshwor in just 3 days. The coin system made it so affordable — only spent NPR 50 to get the owner's contact!"
            </p>
            <div className="flex items-center gap-3">
              <div className="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                <span className="text-white" style={{ fontSize: "11px", fontWeight: 700 }}>SK</span>
              </div>
              <div>
                <div className="text-white" style={{ fontSize: "12px", fontWeight: 600 }}>Suman KC</div>
                <div className="text-slate-400" style={{ fontSize: "10px" }}>Kathmandu, Nepal</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Right panel — form */}
      <div className="flex-1 flex items-center justify-center p-6 sm:p-10 bg-white">
        <div className="w-full max-w-md">
          {/* Mobile logo */}
          <div
            className="lg:hidden flex items-center gap-2 mb-8 cursor-pointer"
            onClick={() => navigate("/web")}
          >
            <div className="w-9 h-9 bg-red-600 rounded-lg flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "13px", fontWeight: 800 }}>RE</span>
            </div>
            <div className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>
              RealEstate<span className="text-red-600">Nepal</span>
            </div>
          </div>

          {mode === "login" ? (
            <>
              <div className="mb-8">
                <h2 className="text-slate-900 mb-1" style={{ fontSize: "28px", fontWeight: 800 }}>Welcome back</h2>
                <p className="text-slate-500" style={{ fontSize: "14px" }}>
                  Sign in to your account to continue
                </p>
              </div>

              <form onSubmit={handleLogin} className="space-y-4">
                {/* Phone */}
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                    Phone Number
                  </label>
                  <div className="relative">
                    <div className="absolute left-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                      <span className="text-slate-500" style={{ fontSize: "13px" }}>🇳🇵 +977</span>
                      <div className="w-px h-4 bg-slate-200" />
                    </div>
                    <input
                      type="tel"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                      placeholder="98XXXXXXXX"
                      className="w-full pl-[88px] pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900"
                      style={{ fontSize: "14px" }}
                    />
                  </div>
                </div>

                {/* Password */}
                <div>
                  <div className="flex items-center justify-between mb-1.5">
                    <label className="text-slate-700" style={{ fontSize: "13px", fontWeight: 600 }}>Password</label>
                    <button
                      type="button"
                      onClick={() => setMode("forgot")}
                      className="text-red-600 hover:text-red-700 transition-colors"
                      style={{ fontSize: "12px", fontWeight: 500 }}
                    >
                      Forgot password?
                    </button>
                  </div>
                  <div className="relative">
                    <input
                      type={showPass ? "text" : "password"}
                      value={password}
                      onChange={(e) => setPassword(e.target.value)}
                      placeholder="Enter your password"
                      className="w-full pl-4 pr-11 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900"
                      style={{ fontSize: "14px" }}
                    />
                    <button
                      type="button"
                      onClick={() => setShowPass(!showPass)}
                      className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                    >
                      {showPass ? <EyeOff size={18} /> : <Eye size={18} />}
                    </button>
                  </div>
                </div>

                {error && (
                  <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3" style={{ fontSize: "13px" }}>
                    {error}
                  </div>
                )}

                <button
                  type="submit"
                  disabled={loading}
                  className="w-full bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white rounded-xl py-3.5 flex items-center justify-center gap-2 transition-colors shadow-lg shadow-red-100"
                  style={{ fontSize: "14px", fontWeight: 600 }}
                >
                  {loading ? (
                    <>
                      <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                      Signing in...
                    </>
                  ) : (
                    <>
                      Sign In <ArrowRight size={16} />
                    </>
                  )}
                </button>
              </form>

              {/* Divider */}
              <div className="flex items-center gap-3 my-6">
                <div className="flex-1 h-px bg-slate-200" />
                <span className="text-slate-400" style={{ fontSize: "12px" }}>or continue with</span>
                <div className="flex-1 h-px bg-slate-200" />
              </div>

              {/* Social login */}
              <div className="grid grid-cols-2 gap-3 mb-6">
                <button className="flex items-center justify-center gap-2 border border-slate-200 rounded-xl py-3 hover:bg-slate-50 transition-colors text-slate-700" style={{ fontSize: "13px", fontWeight: 500 }}>
                  <svg width="18" height="18" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                  </svg>
                  Google
                </button>
                <button className="flex items-center justify-center gap-2 border border-slate-200 rounded-xl py-3 hover:bg-slate-50 transition-colors text-slate-700" style={{ fontSize: "13px", fontWeight: 500 }}>
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                  </svg>
                  Facebook
                </button>
              </div>

              <p className="text-center text-slate-500" style={{ fontSize: "13px" }}>
                Don't have an account?{" "}
                <button
                  onClick={() => navigate("/web/register")}
                  className="text-red-600 hover:text-red-700 font-semibold transition-colors"
                >
                  Create account
                </button>
              </p>

              {/* Demo hint */}
              <div className="mt-6 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-center">
                <p className="text-blue-700" style={{ fontSize: "12px" }}>
                  <strong>Demo:</strong> Enter any phone number & password to sign in
                </p>
              </div>
            </>
          ) : (
            <>
              {/* Forgot password */}
              <button
                onClick={() => { setMode("login"); setForgotSent(false); setError(""); }}
                className="flex items-center gap-1.5 text-slate-500 hover:text-slate-700 mb-6 transition-colors"
                style={{ fontSize: "13px" }}
              >
                <ChevronLeft size={16} /> Back to sign in
              </button>

              {!forgotSent ? (
                <>
                  <div className="mb-8">
                    <div className="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mb-4">
                      <Phone size={26} className="text-red-600" />
                    </div>
                    <h2 className="text-slate-900 mb-1" style={{ fontSize: "26px", fontWeight: 800 }}>Reset password</h2>
                    <p className="text-slate-500" style={{ fontSize: "14px" }}>
                      Enter your phone number and we'll send you an OTP to reset your password.
                    </p>
                  </div>

                  <form onSubmit={handleForgot} className="space-y-4">
                    <div>
                      <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Phone Number</label>
                      <div className="relative">
                        <div className="absolute left-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                          <span className="text-slate-500" style={{ fontSize: "13px" }}>🇳🇵 +977</span>
                          <div className="w-px h-4 bg-slate-200" />
                        </div>
                        <input
                          type="tel"
                          value={forgotPhone}
                          onChange={(e) => setForgotPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                          placeholder="98XXXXXXXX"
                          className="w-full pl-[88px] pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                          style={{ fontSize: "14px" }}
                        />
                      </div>
                    </div>

                    {error && (
                      <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3" style={{ fontSize: "13px" }}>
                        {error}
                      </div>
                    )}

                    <button
                      type="submit"
                      disabled={loading}
                      className="w-full bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white rounded-xl py-3.5 flex items-center justify-center gap-2 transition-colors"
                      style={{ fontSize: "14px", fontWeight: 600 }}
                    >
                      {loading ? (
                        <><div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> Sending OTP...</>
                      ) : "Send Reset OTP"}
                    </button>
                  </form>
                </>
              ) : (
                <div className="text-center">
                  <div className="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#16a34a" strokeWidth="2.5">
                      <path d="M20 6L9 17l-5-5"/>
                    </svg>
                  </div>
                  <h3 className="text-slate-900 mb-2" style={{ fontSize: "22px", fontWeight: 700 }}>OTP Sent!</h3>
                  <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>
                    An OTP has been sent to <strong>+977 {forgotPhone}</strong>. Check your SMS.
                  </p>
                  <button
                    onClick={() => navigate("/web/verify-otp")}
                    className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2"
                    style={{ fontSize: "14px", fontWeight: 600 }}
                  >
                    Enter OTP <ArrowRight size={16} />
                  </button>
                </div>
              )}
            </>
          )}
        </div>
      </div>
    </div>
  );
}
