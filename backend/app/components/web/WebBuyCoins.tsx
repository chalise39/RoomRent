import { useState } from "react";
import { Coins, CheckCircle, Zap, Shield, CreditCard, Smartphone } from "lucide-react";
import { COIN_PACKAGES } from "../../data/mockData";

export function WebBuyCoins() {
  const [selectedPkg, setSelectedPkg] = useState("standard");
  const [paymentMethod, setPaymentMethod] = useState("esewa");
  const [step, setStep] = useState<"select" | "pay" | "success">("select");

  const pkg = COIN_PACKAGES.find((p) => p.id === selectedPkg)!;
  const totalCoins = pkg.coins + pkg.bonus;

  if (step === "success") {
    return (
      <div className="max-w-md mx-auto px-4 py-16 text-center">
        <div className="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5">
          <CheckCircle size={40} className="text-emerald-500" />
        </div>
        <h1 className="text-slate-900 mb-2" style={{ fontSize: "26px", fontWeight: 700 }}>Payment Successful!</h1>
        <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>
          <strong>{totalCoins} coins</strong> have been added to your account.
        </p>
        <div className="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6">
          <div className="flex items-center justify-center gap-3">
            <div className="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center">
              <Coins size={24} className="text-white" />
            </div>
            <div className="text-left">
              <div className="text-amber-700" style={{ fontSize: "13px" }}>New Balance</div>
              <div className="text-amber-900" style={{ fontSize: "28px", fontWeight: 800 }}>53 coins</div>
            </div>
          </div>
        </div>
        <button
          onClick={() => setStep("select")}
          className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-3 transition-colors"
          style={{ fontSize: "14px", fontWeight: 600 }}
        >
          Done
        </button>
      </div>
    );
  }

  return (
    <div className="max-w-5xl mx-auto px-4 sm:px-6 py-8">
      {/* Header */}
      <div className="text-center mb-8">
        <div className="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
          <Coins size={28} className="text-amber-500" />
        </div>
        <h1 className="text-slate-900 mb-2" style={{ fontSize: "28px", fontWeight: 700 }}>Buy Coins</h1>
        <p className="text-slate-500" style={{ fontSize: "14px" }}>
          Use coins for all platform actions. No expiry, no lock-in.<br />
          Current balance: <strong className="text-amber-600">28 coins</strong>
        </p>
      </div>

      {step === "select" && (
        <>
          {/* What can you do with coins */}
          <div className="bg-slate-50 border border-slate-200 rounded-2xl p-5 mb-8">
            <h2 className="text-slate-900 mb-4 text-center" style={{ fontSize: "16px", fontWeight: 600 }}>What Can You Do With Coins?</h2>
            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
              {[
                { label: "List Property", cost: 5 },
                { label: "View Details", cost: 2 },
                { label: "Contact Owner", cost: 3 },
                { label: "Boost Listing", cost: "10–20" },
                { label: "Edit Property", cost: 2 },
                { label: "Refresh Listing", cost: 3 },
              ].map((a) => (
                <div key={a.label} className="bg-white rounded-xl p-3 text-center border border-slate-200">
                  <div className="text-amber-500" style={{ fontSize: "20px", fontWeight: 800 }}>{a.cost}</div>
                  <div className="text-amber-400" style={{ fontSize: "9px", fontWeight: 600 }}>COINS</div>
                  <div className="text-slate-600 mt-1" style={{ fontSize: "11px" }}>{a.label}</div>
                </div>
              ))}
            </div>
          </div>

          {/* Packages */}
          <h2 className="text-slate-900 mb-4" style={{ fontSize: "20px", fontWeight: 700 }}>Choose a Package</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            {COIN_PACKAGES.map((pkg) => {
              const total = pkg.coins + pkg.bonus;
              return (
                <div
                  key={pkg.id}
                  onClick={() => setSelectedPkg(pkg.id)}
                  className={`relative rounded-2xl border-2 p-5 cursor-pointer transition-all hover:shadow-md ${
                    selectedPkg === pkg.id
                      ? "border-red-500 bg-red-50 shadow-red-100 shadow-md"
                      : "border-slate-200 bg-white"
                  }`}
                >
                  {pkg.popular && (
                    <div className="absolute -top-3 left-1/2 -translate-x-1/2 bg-red-600 text-white px-3 py-0.5 rounded-full" style={{ fontSize: "10px", fontWeight: 700 }}>
                      MOST POPULAR
                    </div>
                  )}
                  {pkg.bonus > 0 && (
                    <div className="absolute -top-2 right-3 bg-emerald-500 text-white px-2 py-0.5 rounded-full" style={{ fontSize: "10px", fontWeight: 700 }}>
                      +{pkg.bonus} BONUS
                    </div>
                  )}

                  {/* Radio */}
                  <div className="flex items-center justify-between mb-3">
                    <div className={`w-5 h-5 rounded-full border-2 flex items-center justify-center ${selectedPkg === pkg.id ? "border-red-500 bg-red-500" : "border-slate-300"}`}>
                      {selectedPkg === pkg.id && <div className="w-2 h-2 bg-white rounded-full" />}
                    </div>
                    <div className={`text-xs font-bold px-2 py-0.5 rounded-md ${
                      pkg.id === "starter" ? "bg-slate-100 text-slate-600" :
                      pkg.id === "standard" ? "bg-red-100 text-red-600" :
                      pkg.id === "premium" ? "bg-amber-100 text-amber-700" :
                      "bg-emerald-100 text-emerald-700"
                    }`} style={{ fontSize: "10px" }}>
                      {pkg.name.toUpperCase()}
                    </div>
                  </div>

                  <div className="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mb-3">
                    <Coins size={24} className="text-amber-500" />
                  </div>
                  <div>
                    <div className="text-slate-900" style={{ fontSize: "28px", fontWeight: 800 }}>{total}</div>
                    <div className="text-slate-500" style={{ fontSize: "12px" }}>
                      coins {pkg.bonus > 0 && <span className="text-emerald-600">({pkg.coins} + {pkg.bonus} bonus)</span>}
                    </div>
                  </div>
                  <div className="mt-3 pt-3 border-t border-slate-200">
                    <div className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>NPR {pkg.price}</div>
                    <div className="text-slate-400" style={{ fontSize: "11px" }}>≈ NPR {(pkg.price / total).toFixed(0)} per coin</div>
                  </div>

                  {pkg.id === "enterprise" && (
                    <div className="mt-2 bg-emerald-50 rounded-lg px-2 py-1 text-emerald-700 flex items-center gap-1" style={{ fontSize: "11px" }}>
                      <Zap size={11} /> Best value for agents
                    </div>
                  )}
                </div>
              );
            })}
          </div>

          {/* Payment method */}
          <div className="bg-white border border-slate-200 rounded-2xl p-6 mb-6">
            <h2 className="text-slate-900 mb-4" style={{ fontSize: "18px", fontWeight: 600 }}>Payment Method</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              {[
                { id: "esewa", name: "eSewa", desc: "Nepal's most popular digital wallet", color: "bg-green-50 border-green-300", icon: "🟢" },
                { id: "khalti", name: "Khalti", desc: "Fast & secure mobile payments", color: "bg-purple-50 border-purple-300", icon: "🟣" },
              ].map((method) => (
                <div
                  key={method.id}
                  onClick={() => setPaymentMethod(method.id)}
                  className={`flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all ${
                    paymentMethod === method.id ? method.color : "border-slate-200 bg-white"
                  }`}
                >
                  <div className={`w-10 h-10 rounded-xl flex items-center justify-center ${paymentMethod === method.id ? "" : "bg-slate-100"}`}>
                    <span style={{ fontSize: "20px" }}>{method.icon}</span>
                  </div>
                  <div className="flex-1">
                    <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{method.name}</div>
                    <div className="text-slate-500" style={{ fontSize: "12px" }}>{method.desc}</div>
                  </div>
                  <div className={`w-5 h-5 rounded-full border-2 flex items-center justify-center ${
                    paymentMethod === method.id ? "border-red-500 bg-red-500" : "border-slate-300"
                  }`}>
                    {paymentMethod === method.id && <div className="w-2 h-2 bg-white rounded-full" />}
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Order summary */}
          <div className="bg-white border border-slate-200 rounded-2xl p-6 mb-6">
            <h2 className="text-slate-900 mb-4" style={{ fontSize: "18px", fontWeight: 600 }}>Order Summary</h2>
            <div className="space-y-2 mb-4">
              <div className="flex justify-between text-slate-600" style={{ fontSize: "14px" }}>
                <span>{pkg.name} Pack ({pkg.coins} coins)</span>
                <span>NPR {pkg.price}</span>
              </div>
              {pkg.bonus > 0 && (
                <div className="flex justify-between text-emerald-600" style={{ fontSize: "14px" }}>
                  <span>Bonus coins</span>
                  <span>+{pkg.bonus} coins FREE</span>
                </div>
              )}
              <div className="border-t border-slate-100 pt-2 flex justify-between text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>
                <span>Total</span>
                <span>NPR {pkg.price}</span>
              </div>
            </div>
            <div className="flex items-center gap-2 text-slate-500 bg-slate-50 rounded-xl p-3" style={{ fontSize: "12px" }}>
              <Shield size={14} className="text-emerald-500" />
              Your payment is secured & processed by {paymentMethod === "esewa" ? "eSewa" : "Khalti"}. Coins are credited instantly.
            </div>
          </div>

          <button
            onClick={() => setStep("pay")}
            className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-4 flex items-center justify-center gap-3 transition-colors shadow-lg shadow-red-200"
            style={{ fontSize: "16px", fontWeight: 700 }}
          >
            <CreditCard size={20} />
            Pay NPR {pkg.price} via {paymentMethod === "esewa" ? "eSewa" : "Khalti"}
          </button>
        </>
      )}

      {step === "pay" && (
        <div className="max-w-md mx-auto">
          <div className="bg-white border border-slate-200 rounded-2xl p-8 text-center">
            <div className={`w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 ${paymentMethod === "esewa" ? "bg-green-100" : "bg-purple-100"}`}>
              <Smartphone size={32} className={paymentMethod === "esewa" ? "text-green-600" : "text-purple-600"} />
            </div>
            <h2 className="text-slate-900 mb-2" style={{ fontSize: "22px", fontWeight: 700 }}>
              Redirecting to {paymentMethod === "esewa" ? "eSewa" : "Khalti"}
            </h2>
            <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>
              You'll be redirected to complete payment of <strong>NPR {pkg.price}</strong> for <strong>{totalCoins} coins</strong>.
            </p>
            <div className="bg-slate-50 rounded-xl p-4 mb-6 text-left space-y-2">
              <div className="flex justify-between" style={{ fontSize: "13px", color: "#64748b" }}>
                <span>Package</span><span style={{ fontWeight: 600, color: "#0f172a" }}>{pkg.name} Pack</span>
              </div>
              <div className="flex justify-between" style={{ fontSize: "13px", color: "#64748b" }}>
                <span>Coins</span><span style={{ fontWeight: 600, color: "#0f172a" }}>{totalCoins}</span>
              </div>
              <div className="flex justify-between" style={{ fontSize: "13px", color: "#64748b" }}>
                <span>Amount</span><span style={{ fontWeight: 600, color: "#0f172a" }}>NPR {pkg.price}</span>
              </div>
              <div className="flex justify-between" style={{ fontSize: "13px", color: "#64748b" }}>
                <span>Gateway</span><span style={{ fontWeight: 600, color: "#0f172a" }}>{paymentMethod === "esewa" ? "eSewa" : "Khalti"}</span>
              </div>
            </div>
            <div className="flex gap-3">
              <button
                onClick={() => setStep("select")}
                className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-3 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Back
              </button>
              <button
                onClick={() => setStep("success")}
                className={`flex-1 text-white rounded-xl py-3 transition-colors ${paymentMethod === "esewa" ? "bg-green-600 hover:bg-green-700" : "bg-purple-600 hover:bg-purple-700"}`}
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Proceed to Pay
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
