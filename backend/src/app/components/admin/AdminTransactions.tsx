import { useState } from "react";
import { Search, CheckCircle, XCircle, Clock, CreditCard, Coins, Eye, RefreshCw, Filter } from "lucide-react";

const transactions = [
  { id: "P_67890", user: "Sita Sharma", package: "Standard", coins: 25, amount: 200, method: "esewa", status: "completed", time: "10:30 AM", date: "Mar 24" },
  { id: "P_67891", user: "Ram Prasad", package: "Premium", coins: 55, amount: 350, method: "khalti", status: "completed", time: "10:15 AM", date: "Mar 24" },
  { id: "P_67892", user: "Hari KC", package: "Starter", coins: 10, amount: 100, method: "esewa", status: "failed", time: "09:45 AM", date: "Mar 24" },
  { id: "P_67893", user: "Maya Thapa", package: "Standard", coins: 25, amount: 200, method: "khalti", status: "pending", time: "09:30 AM", date: "Mar 24" },
  { id: "P_67894", user: "Priya Sharma", package: "Enterprise", coins: 120, amount: 600, method: "esewa", status: "completed", time: "08:55 AM", date: "Mar 24" },
  { id: "P_67895", user: "Suresh Adhikari", package: "Starter", coins: 10, amount: 100, method: "esewa", status: "completed", time: "08:20 AM", date: "Mar 24" },
  { id: "P_67896", user: "Sunita Gurung", package: "Enterprise", coins: 120, amount: 600, method: "khalti", status: "completed", time: "Mar 23, 11:00 PM", date: "Mar 23" },
  { id: "P_67897", user: "Bikash Rai", package: "Standard", coins: 25, amount: 200, method: "esewa", status: "refunded", time: "Mar 23, 7:30 PM", date: "Mar 23" },
];

const statusConfig: Record<string, { label: string; color: string; icon: React.ReactNode }> = {
  completed: { label: "Completed", color: "bg-emerald-100 text-emerald-700", icon: <CheckCircle size={12} /> },
  failed: { label: "Failed", color: "bg-red-100 text-red-700", icon: <XCircle size={12} /> },
  pending: { label: "Pending", color: "bg-amber-100 text-amber-700", icon: <Clock size={12} /> },
  refunded: { label: "Refunded", color: "bg-blue-100 text-blue-700", icon: <RefreshCw size={12} /> },
};

export function AdminTransactions() {
  const [selectedTx, setSelectedTx] = useState<typeof transactions[0] | null>(null);
  const [filterStatus, setFilterStatus] = useState("all");
  const [search, setSearch] = useState("");

  const filtered = transactions.filter((tx) => {
    const matchStatus = filterStatus === "all" || tx.status === filterStatus;
    const matchSearch = !search || tx.user.toLowerCase().includes(search.toLowerCase()) || tx.id.includes(search);
    return matchStatus && matchSearch;
  });

  const totalRevenue = transactions.filter(t => t.status === "completed").reduce((sum, t) => sum + t.amount, 0);

  return (
    <div className="p-4 sm:p-6">
      <div className="flex items-center justify-between mb-5">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>Transactions</h1>
          <p className="text-slate-500" style={{ fontSize: "13px" }}>Payment history & coin purchases</p>
        </div>
        <div className="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-2">
          <p className="text-emerald-500" style={{ fontSize: "11px", fontWeight: 600 }}>Today's Revenue</p>
          <p className="text-emerald-700" style={{ fontSize: "18px", fontWeight: 800 }}>NPR {totalRevenue.toLocaleString()}</p>
        </div>
      </div>

      {/* Summary cards */}
      <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
        {[
          { label: "Total", count: transactions.length, color: "bg-slate-50 text-slate-700 border-slate-200" },
          { label: "Completed", count: transactions.filter(t => t.status === "completed").length, color: "bg-emerald-50 text-emerald-700 border-emerald-200" },
          { label: "Failed", count: transactions.filter(t => t.status === "failed").length, color: "bg-red-50 text-red-700 border-red-200" },
          { label: "Pending", count: transactions.filter(t => t.status === "pending").length, color: "bg-amber-50 text-amber-700 border-amber-200" },
        ].map((s) => (
          <button
            key={s.label}
            onClick={() => setFilterStatus(s.label.toLowerCase() === "total" ? "all" : s.label.toLowerCase())}
            className={`border rounded-xl p-3 text-left transition-all hover:shadow-sm ${s.color}`}
          >
            <p style={{ fontSize: "22px", fontWeight: 800 }}>{s.count}</p>
            <p style={{ fontSize: "12px" }}>{s.label}</p>
          </button>
        ))}
      </div>

      {/* Filters */}
      <div className="flex gap-3 mb-4">
        <div className="flex-1 flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2.5">
          <Search size={15} className="text-slate-400" />
          <input
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search by user, ID..."
            className="flex-1 outline-none text-slate-700 bg-transparent placeholder:text-slate-400"
            style={{ fontSize: "13px" }}
          />
        </div>
        <select
          value={filterStatus}
          onChange={(e) => setFilterStatus(e.target.value)}
          className="bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none"
          style={{ fontSize: "13px" }}
        >
          <option value="all">All Status</option>
          <option value="completed">Completed</option>
          <option value="failed">Failed</option>
          <option value="pending">Pending</option>
          <option value="refunded">Refunded</option>
        </select>
        <select className="bg-white border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none" style={{ fontSize: "13px" }}>
          <option>Today</option>
          <option>This week</option>
          <option>This month</option>
        </select>
      </div>

      <div className="flex gap-5">
        {/* Table */}
        <div className={`flex-1 bg-white border border-slate-200 rounded-xl overflow-hidden ${selectedTx ? "hidden lg:block" : ""}`}>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className="border-b border-slate-100 bg-slate-50">
                  {["Transaction ID", "User", "Package", "Amount", "Method", "Status", "Time"].map((h) => (
                    <th key={h} className="text-left px-4 py-3 text-slate-500" style={{ fontSize: "11px", fontWeight: 600, textTransform: "uppercase", letterSpacing: "0.5px" }}>
                      {h}
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {filtered.map((tx) => {
                  const sc = statusConfig[tx.status];
                  return (
                    <tr
                      key={tx.id}
                      onClick={() => setSelectedTx(tx)}
                      className={`hover:bg-slate-50 cursor-pointer transition-colors ${selectedTx?.id === tx.id ? "bg-red-50" : ""}`}
                    >
                      <td className="px-4 py-3">
                        <code className="text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md" style={{ fontSize: "11px" }}>{tx.id}</code>
                      </td>
                      <td className="px-4 py-3">
                        <p className="text-slate-900" style={{ fontSize: "13px", fontWeight: 500 }}>{tx.user}</p>
                      </td>
                      <td className="px-4 py-3">
                        <div>
                          <p className="text-slate-700" style={{ fontSize: "12px", fontWeight: 500 }}>{tx.package}</p>
                          <p className="text-amber-600 flex items-center gap-0.5" style={{ fontSize: "10px" }}>
                            <Coins size={10} /> {tx.coins} coins
                          </p>
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <p className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600 }}>NPR {tx.amount}</p>
                      </td>
                      <td className="px-4 py-3">
                        <span className={`px-2 py-0.5 rounded-md capitalize ${tx.method === "esewa" ? "bg-green-100 text-green-700" : "bg-purple-100 text-purple-700"}`} style={{ fontSize: "11px", fontWeight: 600 }}>
                          {tx.method === "esewa" ? "eSewa" : "Khalti"}
                        </span>
                      </td>
                      <td className="px-4 py-3">
                        <span className={`flex items-center gap-1 px-2 py-0.5 rounded-md w-fit ${sc.color}`} style={{ fontSize: "11px", fontWeight: 600 }}>
                          {sc.icon} {sc.label}
                        </span>
                      </td>
                      <td className="px-4 py-3 text-slate-500" style={{ fontSize: "11px" }}>{tx.time}</td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>

        {/* Transaction Detail */}
        {selectedTx && (
          <div className="w-72 shrink-0 bg-white border border-slate-200 rounded-xl p-5">
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-slate-900" style={{ fontSize: "15px", fontWeight: 700 }}>Transaction Details</h3>
              <button onClick={() => setSelectedTx(null)} className="text-slate-400 hover:text-slate-600">
                <XCircle size={16} />
              </button>
            </div>

            {/* Status */}
            <div className={`flex items-center justify-center gap-2 py-3 rounded-xl mb-4 ${statusConfig[selectedTx.status].color}`} style={{ fontSize: "14px", fontWeight: 600 }}>
              {statusConfig[selectedTx.status].icon}
              {statusConfig[selectedTx.status].label}
            </div>

            <div className="space-y-3 mb-4">
              {[
                { label: "Transaction ID", val: selectedTx.id },
                { label: "User", val: selectedTx.user },
                { label: "Package", val: `${selectedTx.package} (${selectedTx.coins} coins)` },
                { label: "Amount", val: `NPR ${selectedTx.amount}` },
                { label: "Gateway", val: selectedTx.method === "esewa" ? "eSewa" : "Khalti" },
                { label: "Time", val: selectedTx.time },
                { label: "Date", val: selectedTx.date },
              ].map((s) => (
                <div key={s.label} className="flex justify-between items-center">
                  <span className="text-slate-500" style={{ fontSize: "12px" }}>{s.label}</span>
                  <span className="text-slate-900" style={{ fontSize: "12px", fontWeight: 600 }}>{s.val}</span>
                </div>
              ))}
            </div>

            {/* Actions based on status */}
            {selectedTx.status === "failed" && (
              <div className="space-y-2">
                <div className="bg-red-50 border border-red-200 rounded-xl p-3 mb-3">
                  <p className="text-red-700" style={{ fontSize: "11px", fontWeight: 600 }}>Gateway Error</p>
                  <p className="text-red-600" style={{ fontSize: "11px" }}>Insufficient balance in wallet</p>
                </div>
                <button className="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-2.5 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Mark as Completed
                </button>
                <button className="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-2.5 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Contact User
                </button>
              </div>
            )}
            {selectedTx.status === "pending" && (
              <div className="space-y-2">
                <div className="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-3">
                  <p className="text-amber-700" style={{ fontSize: "11px" }}>Awaiting payment gateway confirmation</p>
                </div>
                <button className="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-2.5 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Verify Manually
                </button>
              </div>
            )}
            {selectedTx.status === "completed" && (
              <button className="w-full bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl py-2.5 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                Issue Refund
              </button>
            )}
          </div>
        )}
      </div>
    </div>
  );
}
