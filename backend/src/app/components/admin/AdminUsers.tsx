import { useState } from "react";
import { Search, Filter, Eye, UserCheck, UserX, Coins, MoreVertical, Building2, ChevronDown, X } from "lucide-react";

const users = [
  { id: 12345, name: "Sita Sharma", email: "sita@email.com", phone: "981-234-5678", coins: 0, status: "active", listings: 2, joined: "Jan 15, 2025", totalPurchased: 50, totalSpent: 50 },
  { id: 12346, name: "Ram Prasad", email: "ram@email.com", phone: "984-567-8901", coins: 28, status: "active", listings: 5, joined: "Feb 2, 2025", totalPurchased: 120, totalSpent: 92 },
  { id: 12347, name: "Maya Thapa", email: "maya@email.com", phone: "977-456-7890", coins: 15, status: "suspended", listings: 3, joined: "Dec 10, 2024", totalPurchased: 50, totalSpent: 35 },
  { id: 12348, name: "Hari KC", email: "hari@email.com", phone: "980-123-4567", coins: 5, status: "active", listings: 1, joined: "Mar 1, 2025", totalPurchased: 10, totalSpent: 5 },
  { id: 12349, name: "Priya Sharma", email: "priya@email.com", phone: "985-678-9012", coins: 42, status: "active", listings: 8, joined: "Nov 20, 2024", totalPurchased: 200, totalSpent: 158 },
  { id: 12350, name: "Suresh Adhikari", email: "suresh@email.com", phone: "982-345-6789", coins: 0, status: "active", listings: 1, joined: "Mar 18, 2025", totalPurchased: 10, totalSpent: 10 },
  { id: 12351, name: "Sunita Gurung", email: "sunita@email.com", phone: "988-901-2345", coins: 88, status: "active", listings: 12, joined: "Oct 5, 2024", totalPurchased: 300, totalSpent: 212 },
  { id: 12352, name: "Bikash Rai", email: "bikash@email.com", phone: "986-789-0123", coins: 0, status: "blocked", listings: 0, joined: "Mar 10, 2025", totalPurchased: 0, totalSpent: 0 },
];

const statusColors: Record<string, string> = {
  active: "bg-emerald-100 text-emerald-700",
  suspended: "bg-amber-100 text-amber-700",
  blocked: "bg-red-100 text-red-700",
};

export function AdminUsers() {
  const [search, setSearch] = useState("");
  const [selectedUser, setSelectedUser] = useState<typeof users[0] | null>(null);
  const [showCoinModal, setShowCoinModal] = useState(false);
  const [coinAction, setCoinAction] = useState<"add" | "deduct">("add");
  const [coinAmount, setCoinAmount] = useState("10");
  const [userStatuses, setUserStatuses] = useState<Record<number, string>>({});

  const filtered = users.filter((u) =>
    !search || u.name.toLowerCase().includes(search.toLowerCase()) || u.email.includes(search)
  );

  const getStatus = (user: typeof users[0]) => userStatuses[user.id] ?? user.status;

  const handleStatusChange = (userId: number, newStatus: string) => {
    setUserStatuses((prev) => ({ ...prev, [userId]: newStatus }));
  };

  return (
    <div className="p-4 sm:p-6">
      <div className="flex items-center justify-between mb-5">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>User Management</h1>
          <p className="text-slate-500" style={{ fontSize: "13px" }}>{users.length} total users</p>
        </div>
        <div className="flex items-center gap-2">
          <div className="bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-1.5 text-emerald-700" style={{ fontSize: "12px", fontWeight: 600 }}>
            {users.filter(u => u.status === "active").length} Active
          </div>
          <div className="bg-amber-50 border border-amber-200 rounded-lg px-3 py-1.5 text-amber-700" style={{ fontSize: "12px", fontWeight: 600 }}>
            {users.filter(u => u.status === "suspended").length} Suspended
          </div>
          <div className="bg-red-50 border border-red-200 rounded-lg px-3 py-1.5 text-red-700" style={{ fontSize: "12px", fontWeight: 600 }}>
            {users.filter(u => u.status === "blocked").length} Blocked
          </div>
        </div>
      </div>

      {/* Search */}
      <div className="flex gap-3 mb-5">
        <div className="flex-1 flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2.5">
          <Search size={15} className="text-slate-400" />
          <input
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search by name, email..."
            className="flex-1 outline-none text-slate-700 bg-transparent placeholder:text-slate-400"
            style={{ fontSize: "13px" }}
          />
        </div>
        <select className="bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none" style={{ fontSize: "13px" }}>
          <option>All Status</option>
          <option>Active</option>
          <option>Suspended</option>
          <option>Blocked</option>
        </select>
        <select className="bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none" style={{ fontSize: "13px" }}>
          <option>Sort: Newest</option>
          <option>Sort: Most Listings</option>
          <option>Sort: Most Coins Spent</option>
        </select>
      </div>

      <div className="flex gap-5">
        {/* Table */}
        <div className={`flex-1 bg-white border border-slate-200 rounded-xl overflow-hidden ${selectedUser ? "hidden lg:block" : ""}`}>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className="border-b border-slate-100 bg-slate-50">
                  {["User", "Coins", "Listings", "Status", "Joined", "Actions"].map((h) => (
                    <th key={h} className="text-left px-4 py-3 text-slate-500" style={{ fontSize: "11px", fontWeight: 600, textTransform: "uppercase", letterSpacing: "0.5px" }}>
                      {h}
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {filtered.map((user) => {
                  const status = getStatus(user);
                  return (
                    <tr
                      key={user.id}
                      onClick={() => setSelectedUser(user)}
                      className={`hover:bg-slate-50 cursor-pointer transition-colors ${selectedUser?.id === user.id ? "bg-red-50" : ""}`}
                    >
                      <td className="px-4 py-3">
                        <div className="flex items-center gap-3">
                          <div className="w-8 h-8 bg-violet-100 rounded-full flex items-center justify-center shrink-0">
                            <span className="text-violet-700" style={{ fontSize: "10px", fontWeight: 700 }}>
                              {user.name.split(" ").map((n) => n[0]).join("")}
                            </span>
                          </div>
                          <div>
                            <p className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>{user.name}</p>
                            <p className="text-slate-400" style={{ fontSize: "11px" }}>{user.email}</p>
                          </div>
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <div className="flex items-center gap-1 text-amber-600" style={{ fontSize: "13px", fontWeight: 600 }}>
                          <Coins size={13} className="text-amber-500" /> {user.coins}
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <div className="flex items-center gap-1 text-slate-600" style={{ fontSize: "13px" }}>
                          <Building2 size={13} className="text-slate-400" /> {user.listings}
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <span className={`px-2 py-0.5 rounded-md ${statusColors[status]}`} style={{ fontSize: "10px", fontWeight: 700 }}>
                          {status.toUpperCase()}
                        </span>
                      </td>
                      <td className="px-4 py-3 text-slate-500" style={{ fontSize: "12px" }}>{user.joined}</td>
                      <td className="px-4 py-3">
                        <div className="flex items-center gap-1">
                          <button
                            onClick={(e) => { e.stopPropagation(); setSelectedUser(user); }}
                            className="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-500"
                          >
                            <Eye size={13} />
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>

        {/* User Detail Panel */}
        {selectedUser && (
          <div className="w-80 shrink-0 bg-white border border-slate-200 rounded-xl overflow-hidden">
            {/* Header */}
            <div className="bg-gradient-to-br from-slate-800 to-slate-900 p-5 text-white relative">
              <button onClick={() => setSelectedUser(null)} className="absolute top-3 right-3 text-slate-400 hover:text-white">
                <X size={16} />
              </button>
              <div className="w-14 h-14 bg-violet-600 rounded-2xl flex items-center justify-center mb-3">
                <span className="text-white" style={{ fontSize: "20px", fontWeight: 700 }}>
                  {selectedUser.name.split(" ").map((n) => n[0]).join("")}
                </span>
              </div>
              <p className="text-white" style={{ fontSize: "16px", fontWeight: 700 }}>{selectedUser.name}</p>
              <p className="text-slate-300" style={{ fontSize: "12px" }}>{selectedUser.email}</p>
              <p className="text-slate-300" style={{ fontSize: "12px" }}>{selectedUser.phone}</p>
              <div className="mt-2">
                <span className={`px-2 py-0.5 rounded-md ${statusColors[getStatus(selectedUser)]}`} style={{ fontSize: "10px", fontWeight: 700 }}>
                  {getStatus(selectedUser).toUpperCase()}
                </span>
              </div>
            </div>

            <div className="p-4 space-y-4 overflow-y-auto" style={{ maxHeight: "calc(100vh - 300px)" }}>
              {/* Stats */}
              <div className="grid grid-cols-2 gap-2">
                {[
                  { label: "Coin Balance", val: selectedUser.coins, icon: Coins, color: "text-amber-600" },
                  { label: "Total Listings", val: selectedUser.listings, icon: Building2, color: "text-blue-600" },
                  { label: "Total Purchased", val: selectedUser.totalPurchased, icon: Coins, color: "text-emerald-600" },
                  { label: "Total Spent", val: selectedUser.totalSpent, icon: Coins, color: "text-red-500" },
                ].map((s) => (
                  <div key={s.label} className="bg-slate-50 rounded-xl p-3">
                    <s.icon size={14} className={s.color} />
                    <p className="text-slate-900 mt-1" style={{ fontSize: "16px", fontWeight: 700 }}>{s.val}</p>
                    <p className="text-slate-500" style={{ fontSize: "10px" }}>{s.label}</p>
                  </div>
                ))}
              </div>

              {/* Actions */}
              <div className="space-y-2">
                <p className="text-slate-600" style={{ fontSize: "11px", fontWeight: 600, textTransform: "uppercase", letterSpacing: "0.5px" }}>Admin Actions</p>

                <button
                  onClick={() => { setShowCoinModal(true); }}
                  className="w-full flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-xl px-4 py-2.5 transition-colors"
                  style={{ fontSize: "13px", fontWeight: 600 }}
                >
                  <Coins size={15} /> Adjust Coins
                </button>

                {getStatus(selectedUser) === "active" ? (
                  <button
                    onClick={() => handleStatusChange(selectedUser.id, "suspended")}
                    className="w-full flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-xl px-4 py-2.5 transition-colors"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    <UserX size={15} /> Suspend Account
                  </button>
                ) : (
                  <button
                    onClick={() => handleStatusChange(selectedUser.id, "active")}
                    className="w-full flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl px-4 py-2.5 transition-colors"
                    style={{ fontSize: "13px", fontWeight: 600 }}
                  >
                    <UserCheck size={15} /> Activate Account
                  </button>
                )}

                <button
                  className="w-full flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-xl px-4 py-2.5 transition-colors"
                  style={{ fontSize: "13px", fontWeight: 600 }}
                >
                  <UserX size={15} /> Block Account
                </button>
              </div>

              {/* Member since */}
              <div className="bg-slate-50 rounded-xl p-3">
                <p className="text-slate-500" style={{ fontSize: "11px" }}>Member since {selectedUser.joined}</p>
              </div>
            </div>
          </div>
        )}
      </div>

      {/* Coin Adjust Modal */}
      {showCoinModal && selectedUser && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl">
            <div className="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <Coins size={24} className="text-amber-500" />
            </div>
            <h3 className="text-slate-900 text-center mb-1" style={{ fontSize: "18px", fontWeight: 700 }}>Adjust Coins</h3>
            <p className="text-slate-500 text-center mb-5" style={{ fontSize: "13px" }}>
              For <strong>{selectedUser.name}</strong> — Current: <strong>{selectedUser.coins} coins</strong>
            </p>

            <div className="flex gap-2 mb-4">
              <button
                onClick={() => setCoinAction("add")}
                className={`flex-1 py-2.5 rounded-xl border-2 transition-colors ${coinAction === "add" ? "border-emerald-500 bg-emerald-50 text-emerald-700" : "border-slate-200 text-slate-600"}`}
                style={{ fontSize: "13px", fontWeight: 600 }}
              >
                + Add Coins
              </button>
              <button
                onClick={() => setCoinAction("deduct")}
                className={`flex-1 py-2.5 rounded-xl border-2 transition-colors ${coinAction === "deduct" ? "border-red-500 bg-red-50 text-red-700" : "border-slate-200 text-slate-600"}`}
                style={{ fontSize: "13px", fontWeight: 600 }}
              >
                − Deduct Coins
              </button>
            </div>

            <div className="mb-4">
              <label className="text-slate-600 block mb-1" style={{ fontSize: "12px", fontWeight: 600 }}>Amount</label>
              <input
                type="number"
                value={coinAmount}
                onChange={(e) => setCoinAmount(e.target.value)}
                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none"
                style={{ fontSize: "20px", fontWeight: 700 }}
              />
            </div>

            <div className="mb-4">
              <label className="text-slate-600 block mb-1" style={{ fontSize: "12px", fontWeight: 600 }}>Reason</label>
              <select className="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 outline-none" style={{ fontSize: "13px" }}>
                <option>Compensation for bug</option>
                <option>Promotional bonus</option>
                <option>Refund for technical issue</option>
                <option>Penalty</option>
                <option>Other</option>
              </select>
            </div>

            <div className="flex gap-2">
              <button onClick={() => setShowCoinModal(false)} className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-3 transition-colors" style={{ fontSize: "14px", fontWeight: 600 }}>
                Cancel
              </button>
              <button
                onClick={() => setShowCoinModal(false)}
                className={`flex-1 text-white rounded-xl py-3 transition-colors ${coinAction === "add" ? "bg-emerald-600 hover:bg-emerald-700" : "bg-red-600 hover:bg-red-700"}`}
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Confirm
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
