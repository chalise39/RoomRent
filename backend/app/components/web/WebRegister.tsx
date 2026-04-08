import { useState } from "react";
import { useNavigate } from "react-router";
import { Eye, EyeOff, User, Phone, Mail, Lock, ArrowRight, CheckCircle, Gift } from "lucide-react";
import { useAuth } from "../../context/AuthContext";

const BENEFITS = [
  { icon: "🏠", text: "List properties instantly" },
  { icon: "🔍", text: "Browse all listings for free" },
  { icon: "🪙", text: "Get 5 free coins on sign up" },
  { icon: "📱", text: "Contact verified owners directly" },
];

const NEPAL_DISTRICTS = [
  "Kathmandu", "Lalitpur", "Bhaktapur", "Pokhara", "Chitwan", "Biratnagar",
  "Birgunj", "Butwal", "Dharan", "Hetauda", "Itahari", "Janakpur",
];

export function WebRegister() {
  const navigate = useNavigate();
  const { setPendingPhone } = useAuth();

  const [step, setStep] = useState(1);
  const [form, setForm] = useState({
    fullName: "",
    phone: "",
    email: "",
    district: "",
    password: "",
    confirmPassword: "",
    referral: "",
    terms: false,
  });
  const [showPass, setShowPass] = useState(false);
  const [showConfirm, setShowConfirm] = useState(false);
  const [loading, setLoading] = useState(false);
  const [errors, setErrors] = useState<Record<string, string>>({});

  const update = (field: string, val: string | boolean) =>
    setForm((prev) => ({ ...prev, [field]: val }));

  const validateStep1 = () => {
    const errs: Record<string, string> = {};
    if (!form.fullName.trim()) errs.fullName = "Full name is required.";
    if (!form.phone || form.phone.length !== 10) errs.phone = "Enter a valid 10-digit number.";
    if (!form.phone.startsWith("9")) errs.phone = "Nepal numbers start with 9X.";
    if (!form.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) errs.email = "Enter a valid email.";
    setErrors(errs);
    return Object.keys(errs).length === 0;
  };

  const validateStep2 = () => {
    const errs: Record<string, string> = {};
    if (!form.password || form.password.length < 8) errs.password = "Password must be at least 8 characters.";
    if (form.password !== form.confirmPassword) errs.confirmPassword = "Passwords do not match.";
    if (!form.terms) errs.terms = "You must agree to the terms.";
    setErrors(errs);
    return Object.keys(errs).length === 0;
  };

  const handleNext = () => {
    if (validateStep1()) setStep(2);
  };

  const handleRegister = (e: React.FormEvent) => {
    e.preventDefault();
    if (!validateStep2()) return;
    setLoading(true);
    setTimeout(() => {
      setPendingPhone(form.phone);
      setLoading(false);
      navigate("/web/verify-otp", { state: { fromRegister: true, name: form.fullName, phone: form.phone, email: form.email } });
    }, 1400);
  };

  return (
    <div className="min-h-[calc(100vh-44px)] flex">
      {/* Left panel */}
      <div className="hidden lg:flex lg:w-[45%] bg-gradient-to-br from-slate-900 to-red-950 flex-col justify-between p-12">
        <div className="flex items-center gap-3 cursor-pointer" onClick={() => navigate("/web")}>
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

        <div>
          <div className="inline-flex items-center gap-2 bg-amber-500/20 border border-amber-500/30 rounded-full px-4 py-1.5 mb-6">
            <Gift size={14} className="text-amber-400" />
            <span className="text-amber-300" style={{ fontSize: "12px", fontWeight: 600 }}>5 FREE coins on sign up</span>
          </div>
          <h2 className="text-white mb-4" style={{ fontSize: "34px", fontWeight: 800, lineHeight: 1.2 }}>
            Join Nepal's largest<br />
            <span className="text-red-400">property network</span>
          </h2>
          <p className="text-slate-400 mb-8" style={{ fontSize: "14px", lineHeight: 1.7 }}>
            Whether you're buying, selling, or renting — RealEstate Nepal gives you the tools to do it all with a simple pay-per-use coin system.
          </p>

          <div className="space-y-4">
            {BENEFITS.map((b) => (
              <div key={b.text} className="flex items-center gap-3">
                <div className="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center shrink-0">
                  <span style={{ fontSize: "16px" }}>{b.icon}</span>
                </div>
                <span className="text-slate-300" style={{ fontSize: "13px" }}>{b.text}</span>
              </div>
            ))}
          </div>
        </div>

        {/* Coin packages preview */}
        <div className="bg-white/5 border border-white/10 rounded-2xl p-5">
          <p className="text-slate-400 mb-3" style={{ fontSize: "11px", fontWeight: 600, textTransform: "uppercase", letterSpacing: "0.5px" }}>
            Coin packages starting from
          </p>
          <div className="flex items-baseline gap-2">
            <span className="text-white" style={{ fontSize: "32px", fontWeight: 800 }}>NPR 100</span>
            <span className="text-slate-400" style={{ fontSize: "14px" }}>for 10 coins</span>
          </div>
          <p className="text-slate-500 mt-1" style={{ fontSize: "12px" }}>Pay only for what you need. No monthly fees.</p>
        </div>
      </div>

      {/* Right panel — form */}
      <div className="flex-1 flex items-center justify-center p-6 sm:p-10 bg-white overflow-y-auto">
        <div className="w-full max-w-md">
          {/* Mobile logo */}
          <div className="lg:hidden flex items-center gap-2 mb-8 cursor-pointer" onClick={() => navigate("/web")}>
            <div className="w-9 h-9 bg-red-600 rounded-lg flex items-center justify-center">
              <span className="text-white" style={{ fontSize: "13px", fontWeight: 800 }}>RE</span>
            </div>
            <div className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>
              RealEstate<span className="text-red-600">Nepal</span>
            </div>
          </div>

          {/* Step indicator */}
          <div className="flex items-center gap-3 mb-8">
            {[1, 2].map((s) => (
              <div key={s} className="flex items-center gap-2">
                <div className={`w-8 h-8 rounded-full flex items-center justify-center transition-all ${
                  step > s ? "bg-emerald-500" : step === s ? "bg-red-600" : "bg-slate-200"
                }`}>
                  {step > s ? (
                    <CheckCircle size={16} className="text-white" />
                  ) : (
                    <span className={step === s ? "text-white" : "text-slate-400"} style={{ fontSize: "12px", fontWeight: 700 }}>{s}</span>
                  )}
                </div>
                <span className={step === s ? "text-slate-900" : "text-slate-400"} style={{ fontSize: "12px", fontWeight: step === s ? 600 : 400 }}>
                  {s === 1 ? "Personal Info" : "Security"}
                </span>
                {s < 2 && <div className={`w-8 h-px ${step > s ? "bg-emerald-400" : "bg-slate-200"}`} />}
              </div>
            ))}
          </div>

          <div className="mb-8">
            <h2 className="text-slate-900 mb-1" style={{ fontSize: "26px", fontWeight: 800 }}>
              {step === 1 ? "Create your account" : "Secure your account"}
            </h2>
            <p className="text-slate-500" style={{ fontSize: "14px" }}>
              {step === 1
                ? "Enter your details to get started"
                : "Set a strong password to protect your account"}
            </p>
          </div>

          {step === 1 ? (
            <div className="space-y-4">
              {/* Full Name */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Full Name</label>
                <div className="relative">
                  <User size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type="text"
                    value={form.fullName}
                    onChange={(e) => update("fullName", e.target.value)}
                    placeholder="Ram Bahadur Sharma"
                    className={`w-full pl-10 pr-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 ${errors.fullName ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                </div>
                {errors.fullName && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.fullName}</p>}
              </div>

              {/* Phone */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Phone Number</label>
                <div className="relative">
                  <div className="absolute left-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                    <span className="text-slate-500" style={{ fontSize: "13px" }}>🇳🇵 +977</span>
                    <div className="w-px h-4 bg-slate-200" />
                  </div>
                  <input
                    type="tel"
                    value={form.phone}
                    onChange={(e) => update("phone", e.target.value.replace(/\D/g, "").slice(0, 10))}
                    placeholder="98XXXXXXXX"
                    className={`w-full pl-[88px] pr-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 ${errors.phone ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                </div>
                {errors.phone && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.phone}</p>}
              </div>

              {/* Email */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Email Address</label>
                <div className="relative">
                  <Mail size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type="email"
                    value={form.email}
                    onChange={(e) => update("email", e.target.value)}
                    placeholder="ram@example.com"
                    className={`w-full pl-10 pr-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 ${errors.email ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                </div>
                {errors.email && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.email}</p>}
              </div>

              {/* District */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                  District <span className="text-slate-400" style={{ fontSize: "11px", fontWeight: 400 }}>(optional)</span>
                </label>
                <select
                  value={form.district}
                  onChange={(e) => update("district", e.target.value)}
                  className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 appearance-none"
                  style={{ fontSize: "14px" }}
                >
                  <option value="">Select your district</option>
                  {NEPAL_DISTRICTS.map((d) => <option key={d} value={d}>{d}</option>)}
                </select>
              </div>

              {/* Referral */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Referral Code <span className="text-slate-400" style={{ fontSize: "11px", fontWeight: 400 }}>(optional)</span>
                </label>
                <input
                  type="text"
                  value={form.referral}
                  onChange={(e) => update("referral", e.target.value.toUpperCase())}
                  placeholder="RXXXXXXX"
                  className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900"
                  style={{ fontSize: "14px" }}
                />
              </div>

              <button
                onClick={handleNext}
                className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-3.5 flex items-center justify-center gap-2 transition-colors shadow-lg shadow-red-100"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Continue <ArrowRight size={16} />
              </button>
            </div>
          ) : (
            <form onSubmit={handleRegister} className="space-y-4">
              {/* Password */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Password</label>
                <div className="relative">
                  <Lock size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type={showPass ? "text" : "password"}
                    value={form.password}
                    onChange={(e) => update("password", e.target.value)}
                    placeholder="Minimum 8 characters"
                    className={`w-full pl-10 pr-11 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 ${errors.password ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                  <button type="button" onClick={() => setShowPass(!showPass)} className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                    {showPass ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
                {errors.password && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.password}</p>}

                {/* Password strength */}
                {form.password && (
                  <div className="mt-2 flex gap-1">
                    {[...Array(4)].map((_, i) => {
                      const strength = form.password.length >= 12 ? 4 : form.password.length >= 10 ? 3 : form.password.length >= 8 ? 2 : 1;
                      return (
                        <div key={i} className={`flex-1 h-1 rounded-full transition-colors ${
                          i < strength ? (strength >= 4 ? "bg-emerald-500" : strength >= 3 ? "bg-blue-500" : strength >= 2 ? "bg-amber-500" : "bg-red-400") : "bg-slate-200"
                        }`} />
                      );
                    })}
                  </div>
                )}
              </div>

              {/* Confirm Password */}
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Confirm Password</label>
                <div className="relative">
                  <Lock size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type={showConfirm ? "text" : "password"}
                    value={form.confirmPassword}
                    onChange={(e) => update("confirmPassword", e.target.value)}
                    placeholder="Re-enter your password"
                    className={`w-full pl-10 pr-11 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all text-slate-900 ${errors.confirmPassword ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                  <button type="button" onClick={() => setShowConfirm(!showConfirm)} className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                    {showConfirm ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
                {errors.confirmPassword && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.confirmPassword}</p>}
                {form.confirmPassword && form.password === form.confirmPassword && (
                  <p className="text-emerald-600 mt-1 flex items-center gap-1" style={{ fontSize: "11px" }}>
                    <CheckCircle size={11} /> Passwords match
                  </p>
                )}
              </div>

              {/* Terms */}
              <div>
                <label className="flex items-start gap-3 cursor-pointer">
                  <div
                    onClick={() => update("terms", !form.terms)}
                    className={`w-5 h-5 rounded border-2 flex items-center justify-center shrink-0 mt-0.5 transition-colors ${form.terms ? "bg-red-600 border-red-600" : "border-slate-300"}`}
                  >
                    {form.terms && <svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4l3 3 5-6" stroke="white" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"/></svg>}
                  </div>
                  <span className="text-slate-600" style={{ fontSize: "13px", lineHeight: 1.5 }}>
                    I agree to the{" "}
                    <button type="button" className="text-red-600 hover:underline">Terms of Service</button>
                    {" "}and{" "}
                    <button type="button" className="text-red-600 hover:underline">Privacy Policy</button>
                  </span>
                </label>
                {errors.terms && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.terms}</p>}
              </div>

              <div className="flex gap-3">
                <button
                  type="button"
                  onClick={() => setStep(1)}
                  className="flex-1 border border-slate-200 text-slate-700 rounded-xl py-3.5 hover:bg-slate-50 transition-colors"
                  style={{ fontSize: "14px", fontWeight: 500 }}
                >
                  Back
                </button>
                <button
                  type="submit"
                  disabled={loading}
                  className="flex-2 flex-grow bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white rounded-xl py-3.5 flex items-center justify-center gap-2 transition-colors shadow-lg shadow-red-100"
                  style={{ fontSize: "14px", fontWeight: 600 }}
                >
                  {loading ? (
                    <><div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> Creating account...</>
                  ) : (
                    <>Create Account <ArrowRight size={16} /></>
                  )}
                </button>
              </div>
            </form>
          )}

          <p className="text-center text-slate-500 mt-6" style={{ fontSize: "13px" }}>
            Already have an account?{" "}
            <button onClick={() => navigate("/web/login")} className="text-red-600 hover:text-red-700 font-semibold transition-colors">
              Sign in
            </button>
          </p>
        </div>
      </div>
    </div>
  );
}
