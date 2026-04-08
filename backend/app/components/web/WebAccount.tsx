import { useState } from "react";
import { useNavigate } from "react-router";
import {
  User, Phone, Mail, Lock, Bell, Shield, Trash2, LogOut, Eye, EyeOff,
  Camera, ChevronRight, CheckCircle, Edit3, Save, X, Coins, AlertTriangle
} from "lucide-react";
import { useAuth } from "../../context/AuthContext";

export function WebAccount() {
  const navigate = useNavigate();
  const { user, logout, updateUser } = useAuth();

  const [activeSection, setActiveSection] = useState<string | null>(null);
  const [editName, setEditName] = useState(user?.name || "");
  const [editEmail, setEditEmail] = useState(user?.email || "");
  const [savingProfile, setSavingProfile] = useState(false);
  const [profileSaved, setProfileSaved] = useState(false);

  const [passwords, setPasswords] = useState({ current: "", newPass: "", confirm: "" });
  const [showPass, setShowPass] = useState({ current: false, new: false, confirm: false });
  const [passError, setPassError] = useState("");
  const [passSaved, setPassSaved] = useState(false);
  const [savingPass, setSavingPass] = useState(false);

  const [notifications, setNotifications] = useState({
    propertyApproved: true,
    newViews: true,
    coinActivity: true,
    promotions: false,
    smsAlerts: true,
  });

  const [showDeleteConfirm, setShowDeleteConfirm] = useState(false);
  const [deleteText, setDeleteText] = useState("");
  const [logoutConfirm, setLogoutConfirm] = useState(false);

  const handleSaveProfile = () => {
    if (!editName.trim() || !editEmail.trim()) return;
    setSavingProfile(true);
    setTimeout(() => {
      updateUser({ name: editName, email: editEmail });
      setSavingProfile(false);
      setProfileSaved(true);
      setActiveSection(null);
      setTimeout(() => setProfileSaved(false), 3000);
    }, 1000);
  };

  const handleChangePassword = (e: React.FormEvent) => {
    e.preventDefault();
    setPassError("");
    if (!passwords.current) { setPassError("Enter your current password."); return; }
    if (passwords.newPass.length < 8) { setPassError("New password must be at least 8 characters."); return; }
    if (passwords.newPass !== passwords.confirm) { setPassError("Passwords do not match."); return; }
    setSavingPass(true);
    setTimeout(() => {
      setSavingPass(false);
      setPassSaved(true);
      setPasswords({ current: "", newPass: "", confirm: "" });
      setActiveSection(null);
      setTimeout(() => setPassSaved(false), 3000);
    }, 1200);
  };

  const initials = user?.name
    .split(" ")
    .map((n) => n[0])
    .join("")
    .toUpperCase()
    .slice(0, 2) || "??";

  if (!user) {
    return (
      <div className="max-w-xl mx-auto px-4 py-20 text-center">
        <div className="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <User size={28} className="text-slate-400" />
        </div>
        <h2 className="text-slate-900 mb-2" style={{ fontSize: "20px", fontWeight: 700 }}>You're not signed in</h2>
        <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>Please sign in to view your account settings.</p>
        <button
          onClick={() => navigate("/web/login")}
          className="bg-red-600 hover:bg-red-700 text-white rounded-xl px-6 py-3 transition-colors"
          style={{ fontSize: "14px", fontWeight: 600 }}
        >
          Sign In
        </button>
      </div>
    );
  }

  return (
    <div className="max-w-3xl mx-auto px-4 sm:px-6 py-8">
      {/* Page header */}
      <div className="mb-8">
        <h1 className="text-slate-900 mb-1" style={{ fontSize: "26px", fontWeight: 800 }}>Account Settings</h1>
        <p className="text-slate-500" style={{ fontSize: "14px" }}>Manage your profile, security and preferences</p>
      </div>

      {/* Success banners */}
      {profileSaved && (
        <div className="flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-4">
          <CheckCircle size={16} /> Profile updated successfully!
        </div>
      )}
      {passSaved && (
        <div className="flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-4">
          <CheckCircle size={16} /> Password changed successfully!
        </div>
      )}

      {/* Profile card */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 mb-4">
        <div className="flex items-center gap-4 mb-6">
          <div className="relative">
            <div className="w-20 h-20 bg-red-100 rounded-2xl flex items-center justify-center">
              <span className="text-red-700" style={{ fontSize: "24px", fontWeight: 800 }}>{initials}</span>
            </div>
            <button className="absolute -bottom-1 -right-1 w-7 h-7 bg-red-600 rounded-full flex items-center justify-center shadow-md hover:bg-red-700 transition-colors">
              <Camera size={13} className="text-white" />
            </button>
          </div>
          <div className="flex-1">
            <div className="flex items-center gap-2 mb-1">
              <h2 className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>{user.name}</h2>
              {user.verified && (
                <div className="flex items-center gap-1 bg-emerald-100 text-emerald-700 rounded-full px-2 py-0.5">
                  <Shield size={11} />
                  <span style={{ fontSize: "10px", fontWeight: 600 }}>Verified</span>
                </div>
              )}
            </div>
            <p className="text-slate-500" style={{ fontSize: "13px" }}>+977 {user.phone}</p>
            <p className="text-slate-500" style={{ fontSize: "12px" }}>{user.email}</p>
            <div className="flex items-center gap-1 mt-1">
              <div className="w-1.5 h-1.5 bg-emerald-500 rounded-full" />
              <span className="text-slate-400" style={{ fontSize: "11px" }}>Member since {user.memberSince || "2025"}</span>
            </div>
          </div>
          <div className="hidden sm:flex flex-col items-end gap-1">
            <div className="bg-amber-50 border border-amber-200 rounded-xl px-4 py-2 text-center">
              <div className="text-amber-700" style={{ fontSize: "11px" }}>Coin Balance</div>
              <div className="text-amber-900" style={{ fontSize: "22px", fontWeight: 800 }}>{user.coins}</div>
            </div>
            <button
              onClick={() => navigate("/web/buy-coins")}
              className="text-red-600 hover:text-red-700 transition-colors"
              style={{ fontSize: "11px", fontWeight: 600 }}
            >
              + Buy coins
            </button>
          </div>
        </div>

        {/* Stats */}
        <div className="grid grid-cols-3 gap-3 pt-4 border-t border-slate-100">
          {[
            { label: "Properties Listed", val: "2" },
            { label: "Total Views", val: "231" },
            { label: "Saved Properties", val: "7" },
          ].map((s) => (
            <div key={s.label} className="text-center">
              <div className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>{s.val}</div>
              <div className="text-slate-500" style={{ fontSize: "11px" }}>{s.label}</div>
            </div>
          ))}
        </div>
      </div>

      {/* Settings sections */}
      <div className="space-y-3">
        {/* Personal Information */}
        <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden">
          <button
            onClick={() => setActiveSection(activeSection === "profile" ? null : "profile")}
            className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
          >
            <div className="flex items-center gap-3">
              <div className="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                <User size={18} className="text-blue-600" />
              </div>
              <div className="text-left">
                <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Personal Information</div>
                <div className="text-slate-500" style={{ fontSize: "12px" }}>Update your name and email</div>
              </div>
            </div>
            <ChevronRight size={18} className={`text-slate-400 transition-transform ${activeSection === "profile" ? "rotate-90" : ""}`} />
          </button>

          {activeSection === "profile" && (
            <div className="px-5 pb-5 border-t border-slate-100">
              <div className="pt-4 space-y-4">
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Full Name</label>
                  <input
                    type="text"
                    value={editName}
                    onChange={(e) => setEditName(e.target.value)}
                    className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900"
                    style={{ fontSize: "14px" }}
                  />
                </div>
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Email Address</label>
                  <input
                    type="email"
                    value={editEmail}
                    onChange={(e) => setEditEmail(e.target.value)}
                    className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900"
                    style={{ fontSize: "14px" }}
                  />
                </div>
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Phone Number</label>
                  <div className="flex items-center gap-2">
                    <div className="flex-1 flex items-center gap-2 px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500" style={{ fontSize: "14px" }}>
                      🇳🇵 +977 {user.phone}
                    </div>
                    <button className="px-3 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-200 transition-colors" style={{ fontSize: "12px" }}>
                      Change
                    </button>
                  </div>
                  <p className="text-slate-400 mt-1" style={{ fontSize: "11px" }}>Phone change requires OTP verification</p>
                </div>
                <div className="flex gap-2">
                  <button
                    onClick={() => setActiveSection(null)}
                    className="flex-1 border border-slate-200 text-slate-600 rounded-xl py-2.5 hover:bg-slate-50 transition-colors flex items-center justify-center gap-1"
                    style={{ fontSize: "13px" }}
                  >
                    <X size={14} /> Cancel
                  </button>
                  <button
                    onClick={handleSaveProfile}
                    disabled={savingProfile}
                    className="flex-1 bg-red-600 hover:bg-red-700 text-white rounded-xl py-2.5 transition-colors flex items-center justify-center gap-1 disabled:opacity-60"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    {savingProfile ? <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> : <Save size={14} />}
                    {savingProfile ? "Saving..." : "Save Changes"}
                  </button>
                </div>
              </div>
            </div>
          )}
        </div>

        {/* Change Password */}
        <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden">
          <button
            onClick={() => setActiveSection(activeSection === "password" ? null : "password")}
            className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
          >
            <div className="flex items-center gap-3">
              <div className="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                <Lock size={18} className="text-amber-600" />
              </div>
              <div className="text-left">
                <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Change Password</div>
                <div className="text-slate-500" style={{ fontSize: "12px" }}>Update your account password</div>
              </div>
            </div>
            <ChevronRight size={18} className={`text-slate-400 transition-transform ${activeSection === "password" ? "rotate-90" : ""}`} />
          </button>

          {activeSection === "password" && (
            <div className="px-5 pb-5 border-t border-slate-100">
              <form onSubmit={handleChangePassword} className="pt-4 space-y-4">
                {[
                  { key: "current", label: "Current Password", placeholder: "Enter current password" },
                  { key: "newPass", label: "New Password", placeholder: "Minimum 8 characters" },
                  { key: "confirm", label: "Confirm New Password", placeholder: "Re-enter new password" },
                ].map((field) => (
                  <div key={field.key}>
                    <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>{field.label}</label>
                    <div className="relative">
                      <input
                        type={showPass[field.key as keyof typeof showPass] ? "text" : "password"}
                        value={passwords[field.key as keyof typeof passwords]}
                        onChange={(e) => setPasswords((prev) => ({ ...prev, [field.key]: e.target.value }))}
                        placeholder={field.placeholder}
                        className={`w-full pl-4 pr-11 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${passError ? "border-red-300" : "border-slate-200"}`}
                        style={{ fontSize: "14px" }}
                      />
                      <button
                        type="button"
                        onClick={() => setShowPass((prev) => ({ ...prev, [field.key]: !prev[field.key as keyof typeof showPass] }))}
                        className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400"
                      >
                        {showPass[field.key as keyof typeof showPass] ? <EyeOff size={16} /> : <Eye size={16} />}
                      </button>
                    </div>
                  </div>
                ))}

                {passError && (
                  <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-2" style={{ fontSize: "13px" }}>
                    {passError}
                  </div>
                )}

                <div className="flex gap-2">
                  <button type="button" onClick={() => setActiveSection(null)}
                    className="flex-1 border border-slate-200 text-slate-600 rounded-xl py-2.5 hover:bg-slate-50 transition-colors flex items-center justify-center gap-1"
                    style={{ fontSize: "13px" }}
                  >
                    <X size={14} /> Cancel
                  </button>
                  <button type="submit" disabled={savingPass}
                    className="flex-1 bg-red-600 hover:bg-red-700 text-white rounded-xl py-2.5 transition-colors flex items-center justify-center gap-1 disabled:opacity-60"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    {savingPass ? <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> : <Lock size={14} />}
                    {savingPass ? "Updating..." : "Update Password"}
                  </button>
                </div>
              </form>
            </div>
          )}
        </div>

        {/* Notification preferences */}
        <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden">
          <button
            onClick={() => setActiveSection(activeSection === "notifications" ? null : "notifications")}
            className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
          >
            <div className="flex items-center gap-3">
              <div className="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center">
                <Bell size={18} className="text-purple-600" />
              </div>
              <div className="text-left">
                <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Notifications</div>
                <div className="text-slate-500" style={{ fontSize: "12px" }}>Manage your notification preferences</div>
              </div>
            </div>
            <ChevronRight size={18} className={`text-slate-400 transition-transform ${activeSection === "notifications" ? "rotate-90" : ""}`} />
          </button>

          {activeSection === "notifications" && (
            <div className="px-5 pb-5 border-t border-slate-100">
              <div className="pt-4 space-y-3">
                {[
                  { key: "propertyApproved", label: "Property Status Updates", desc: "When your listing is approved or rejected" },
                  { key: "newViews", label: "New Property Views", desc: "When someone views your listing" },
                  { key: "coinActivity", label: "Coin Activity", desc: "Purchases, spending, and bonuses" },
                  { key: "smsAlerts", label: "SMS Alerts", desc: "Important alerts via text message" },
                  { key: "promotions", label: "Promotions & Offers", desc: "Special deals and coin bonus offers" },
                ].map((n) => (
                  <div key={n.key} className="flex items-center justify-between py-2">
                    <div>
                      <div className="text-slate-800" style={{ fontSize: "13px", fontWeight: 500 }}>{n.label}</div>
                      <div className="text-slate-500" style={{ fontSize: "11px" }}>{n.desc}</div>
                    </div>
                    <button
                      onClick={() => setNotifications((prev) => ({ ...prev, [n.key]: !prev[n.key as keyof typeof notifications] }))}
                      className={`relative w-11 h-6 rounded-full transition-colors ${notifications[n.key as keyof typeof notifications] ? "bg-red-500" : "bg-slate-200"}`}
                    >
                      <div className={`absolute top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform ${notifications[n.key as keyof typeof notifications] ? "translate-x-5" : "translate-x-0.5"}`} />
                    </button>
                  </div>
                ))}
              </div>
            </div>
          )}
        </div>

        {/* Coin Wallet quick access */}
        <button
          onClick={() => navigate("/web/buy-coins")}
          className="w-full bg-white border border-slate-200 rounded-2xl p-5 flex items-center justify-between hover:bg-slate-50 transition-colors"
        >
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
              <Coins size={18} className="text-amber-600" />
            </div>
            <div className="text-left">
              <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>Coin Wallet</div>
              <div className="text-slate-500" style={{ fontSize: "12px" }}>Balance: <strong className="text-amber-600">{user.coins} coins</strong> — Buy more</div>
            </div>
          </div>
          <ChevronRight size={18} className="text-slate-400" />
        </button>

        {/* Dashboard quick access */}
        <button
          onClick={() => navigate("/web/dashboard")}
          className="w-full bg-white border border-slate-200 rounded-2xl p-5 flex items-center justify-between hover:bg-slate-50 transition-colors"
        >
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
              <Edit3 size={18} className="text-blue-600" />
            </div>
            <div className="text-left">
              <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>My Dashboard</div>
              <div className="text-slate-500" style={{ fontSize: "12px" }}>Properties, transactions & analytics</div>
            </div>
          </div>
          <ChevronRight size={18} className="text-slate-400" />
        </button>

        {/* Sign Out */}
        {!logoutConfirm ? (
          <button
            onClick={() => setLogoutConfirm(true)}
            className="w-full bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-3 hover:bg-red-50 hover:border-red-200 transition-colors"
          >
            <div className="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center">
              <LogOut size={18} className="text-red-600" />
            </div>
            <span className="text-red-600" style={{ fontSize: "14px", fontWeight: 600 }}>Sign Out</span>
          </button>
        ) : (
          <div className="bg-red-50 border border-red-200 rounded-2xl p-5">
            <p className="text-slate-700 mb-4" style={{ fontSize: "14px" }}>
              Are you sure you want to sign out?
            </p>
            <div className="flex gap-2">
              <button onClick={() => setLogoutConfirm(false)}
                className="flex-1 border border-slate-200 bg-white text-slate-600 rounded-xl py-2.5 hover:bg-slate-50 transition-colors"
                style={{ fontSize: "13px" }}
              >Cancel</button>
              <button
                onClick={() => { logout(); navigate("/web/login"); }}
                className="flex-1 bg-red-600 text-white rounded-xl py-2.5 hover:bg-red-700 transition-colors"
                style={{ fontSize: "13px", fontWeight: 600 }}
              >Sign Out</button>
            </div>
          </div>
        )}

        {/* Delete account */}
        <div className="bg-white border border-red-200 rounded-2xl overflow-hidden">
          <button
            onClick={() => setActiveSection(activeSection === "delete" ? null : "delete")}
            className="w-full flex items-center gap-3 p-5 hover:bg-red-50 transition-colors"
          >
            <div className="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center">
              <Trash2 size={18} className="text-red-600" />
            </div>
            <div className="text-left flex-1">
              <div className="text-red-600" style={{ fontSize: "14px", fontWeight: 600 }}>Delete Account</div>
              <div className="text-slate-500" style={{ fontSize: "12px" }}>Permanently remove your account and data</div>
            </div>
            <ChevronRight size={18} className={`text-red-400 transition-transform ${activeSection === "delete" ? "rotate-90" : ""}`} />
          </button>

          {activeSection === "delete" && (
            <div className="px-5 pb-5 border-t border-red-100">
              <div className="pt-4">
                <div className="flex items-start gap-3 bg-red-50 rounded-xl p-4 mb-4">
                  <AlertTriangle size={18} className="text-red-600 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-red-800" style={{ fontSize: "13px", fontWeight: 600 }}>This action is irreversible</p>
                    <p className="text-red-600" style={{ fontSize: "12px", lineHeight: 1.5, marginTop: "4px" }}>
                      All your properties, coin balance, and transaction history will be permanently deleted.
                    </p>
                  </div>
                </div>
                <div className="mb-4">
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                    Type <strong>DELETE</strong> to confirm
                  </label>
                  <input
                    type="text"
                    value={deleteText}
                    onChange={(e) => setDeleteText(e.target.value)}
                    placeholder="DELETE"
                    className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900"
                    style={{ fontSize: "14px" }}
                  />
                </div>
                <button
                  disabled={deleteText !== "DELETE"}
                  className="w-full bg-red-600 hover:bg-red-700 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl py-3 transition-colors"
                  style={{ fontSize: "13px", fontWeight: 600 }}
                >
                  Permanently Delete Account
                </button>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
