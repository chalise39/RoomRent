import { useState, useRef, useEffect } from "react";
import { useNavigate, useLocation } from "react-router";
import { ChevronLeft, ShieldCheck, RefreshCw } from "lucide-react";
import { useAuth } from "../../context/AuthContext";

export function WebOTPVerify() {
  const navigate = useNavigate();
  const location = useLocation();
  const { login, pendingPhone } = useAuth();

  const state = location.state as { fromRegister?: boolean; name?: string; phone?: string; email?: string } | null;
  const isRegister = state?.fromRegister ?? false;
  const displayPhone = state?.phone || pendingPhone || "98XXXXXXXX";
  const userName = state?.name || "User";
  const userEmail = state?.email || "";

  const [otp, setOtp] = useState(["", "", "", "", "", ""]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [success, setSuccess] = useState(false);
  const [countdown, setCountdown] = useState(60);
  const [resending, setResending] = useState(false);
  const inputRefs = useRef<(HTMLInputElement | null)[]>([]);

  useEffect(() => {
    inputRefs.current[0]?.focus();
  }, []);

  useEffect(() => {
    if (countdown === 0) return;
    const timer = setTimeout(() => setCountdown((c) => c - 1), 1000);
    return () => clearTimeout(timer);
  }, [countdown]);

  const handleChange = (idx: number, val: string) => {
    if (!/^\d*$/.test(val)) return;
    const newOtp = [...otp];
    newOtp[idx] = val.slice(-1);
    setOtp(newOtp);
    setError("");
    if (val && idx < 5) {
      inputRefs.current[idx + 1]?.focus();
    }
    // Auto-submit when all filled
    if (val && idx === 5 && newOtp.every((d) => d !== "")) {
      handleVerify(newOtp.join(""));
    }
  };

  const handleKeyDown = (idx: number, e: React.KeyboardEvent) => {
    if (e.key === "Backspace" && !otp[idx] && idx > 0) {
      inputRefs.current[idx - 1]?.focus();
    }
    if (e.key === "ArrowLeft" && idx > 0) inputRefs.current[idx - 1]?.focus();
    if (e.key === "ArrowRight" && idx < 5) inputRefs.current[idx + 1]?.focus();
  };

  const handlePaste = (e: React.ClipboardEvent) => {
    e.preventDefault();
    const pasted = e.clipboardData.getData("text").replace(/\D/g, "").slice(0, 6);
    if (pasted.length === 6) {
      const newOtp = pasted.split("");
      setOtp(newOtp);
      inputRefs.current[5]?.focus();
      setTimeout(() => handleVerify(pasted), 100);
    }
  };

  const handleVerify = (code?: string) => {
    const finalCode = code || otp.join("");
    if (finalCode.length < 6) {
      setError("Please enter all 6 digits.");
      return;
    }
    setLoading(true);
    setError("");
    setTimeout(() => {
      // Accept any 6-digit code for demo
      if (finalCode.length === 6) {
        setSuccess(true);
        setTimeout(() => {
          login({
            name: isRegister ? userName : "Ram Sharma",
            phone: displayPhone,
            email: isRegister ? userEmail : "ram.sharma@email.com",
            coins: isRegister ? 5 : 28,
            memberSince: new Date().toLocaleDateString("en-US", { month: "short", year: "numeric" }),
            verified: true,
          });
          navigate("/web/dashboard");
        }, 1500);
      } else {
        setError("Invalid OTP. Please try again.");
        setOtp(["", "", "", "", "", ""]);
        inputRefs.current[0]?.focus();
      }
      setLoading(false);
    }, 1200);
  };

  const handleResend = () => {
    setResending(true);
    setOtp(["", "", "", "", "", ""]);
    setError("");
    inputRefs.current[0]?.focus();
    setTimeout(() => {
      setCountdown(60);
      setResending(false);
    }, 1000);
  };

  return (
    <div className="min-h-[calc(100vh-44px)] flex items-center justify-center bg-slate-50 p-6">
      <div className="w-full max-w-md">
        {/* Back button */}
        <button
          onClick={() => navigate(isRegister ? "/web/register" : "/web/login")}
          className="flex items-center gap-1.5 text-slate-500 hover:text-slate-700 mb-8 transition-colors"
          style={{ fontSize: "13px" }}
        >
          <ChevronLeft size={16} /> Back
        </button>

        {/* Card */}
        <div className="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
          {!success ? (
            <>
              {/* Header */}
              <div className="text-center mb-8">
                <div className="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                  <ShieldCheck size={30} className="text-red-600" />
                </div>
                <h2 className="text-slate-900 mb-2" style={{ fontSize: "24px", fontWeight: 800 }}>
                  Verify your number
                </h2>
                <p className="text-slate-500" style={{ fontSize: "14px", lineHeight: 1.6 }}>
                  We sent a 6-digit OTP to
                </p>
                <p className="text-slate-900" style={{ fontSize: "15px", fontWeight: 700 }}>
                  +977 {displayPhone}
                </p>
                <button
                  onClick={() => navigate(isRegister ? "/web/register" : "/web/login")}
                  className="text-red-600 hover:text-red-700 mt-1 transition-colors"
                  style={{ fontSize: "12px" }}
                >
                  Change number
                </button>
              </div>

              {/* OTP boxes */}
              <div className="flex gap-3 justify-center mb-6" onPaste={handlePaste}>
                {otp.map((digit, idx) => (
                  <input
                    key={idx}
                    ref={(el) => { inputRefs.current[idx] = el; }}
                    type="text"
                    inputMode="numeric"
                    maxLength={1}
                    value={digit}
                    onChange={(e) => handleChange(idx, e.target.value)}
                    onKeyDown={(e) => handleKeyDown(idx, e)}
                    className={`w-12 h-14 text-center bg-slate-50 border-2 rounded-xl text-slate-900 focus:outline-none transition-all ${
                      digit
                        ? "border-red-500 bg-red-50"
                        : "border-slate-200 focus:border-red-400"
                    } ${error ? "border-red-300 shake" : ""}`}
                    style={{ fontSize: "20px", fontWeight: 700 }}
                  />
                ))}
              </div>

              {error && (
                <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-4 text-center" style={{ fontSize: "13px" }}>
                  {error}
                </div>
              )}

              {/* Verify button */}
              <button
                onClick={() => handleVerify()}
                disabled={loading || otp.some((d) => !d)}
                className="w-full bg-red-600 hover:bg-red-700 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl py-3.5 flex items-center justify-center gap-2 transition-colors mb-6"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                {loading ? (
                  <><div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> Verifying...</>
                ) : "Verify OTP"}
              </button>

              {/* Resend */}
              <div className="text-center">
                {countdown > 0 ? (
                  <p className="text-slate-500" style={{ fontSize: "13px" }}>
                    Resend OTP in{" "}
                    <span className="text-red-600 font-semibold">
                      {String(Math.floor(countdown / 60)).padStart(2, "0")}:{String(countdown % 60).padStart(2, "0")}
                    </span>
                  </p>
                ) : (
                  <button
                    onClick={handleResend}
                    disabled={resending}
                    className="flex items-center gap-1.5 text-red-600 hover:text-red-700 disabled:text-slate-400 transition-colors mx-auto"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    <RefreshCw size={14} className={resending ? "animate-spin" : ""} />
                    Resend OTP
                  </button>
                )}
              </div>

              {/* Demo hint */}
              <div className="mt-6 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-center">
                <p className="text-blue-700" style={{ fontSize: "12px" }}>
                  <strong>Demo:</strong> Enter any 6 digits to verify
                </p>
              </div>
            </>
          ) : (
            /* Success state */
            <div className="text-center py-4">
              <div className="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#16a34a" strokeWidth="2.5">
                  <path d="M20 6L9 17l-5-5" />
                </svg>
              </div>
              <h3 className="text-slate-900 mb-2" style={{ fontSize: "24px", fontWeight: 800 }}>
                {isRegister ? "Account Created!" : "Verified!"}
              </h3>
              <p className="text-slate-500 mb-4" style={{ fontSize: "14px" }}>
                {isRegister
                  ? `Welcome to RealEstate Nepal! 🎉 Your account is ready with 5 free coins.`
                  : "You're verified! Redirecting to your dashboard..."}
              </p>
              {isRegister && (
                <div className="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4">
                  <div className="flex items-center justify-center gap-2">
                    <div className="w-10 h-10 bg-amber-400 rounded-full flex items-center justify-center">
                      <span className="text-white" style={{ fontSize: "16px" }}>🪙</span>
                    </div>
                    <div className="text-left">
                      <div className="text-amber-700" style={{ fontSize: "12px" }}>Welcome Bonus</div>
                      <div className="text-amber-900" style={{ fontSize: "18px", fontWeight: 800 }}>+5 Coins Added!</div>
                    </div>
                  </div>
                </div>
              )}
              <div className="flex items-center justify-center gap-2 text-slate-400">
                <div className="w-4 h-4 border-2 border-slate-200 border-t-slate-500 rounded-full animate-spin" />
                <span style={{ fontSize: "13px" }}>Redirecting to dashboard...</span>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
