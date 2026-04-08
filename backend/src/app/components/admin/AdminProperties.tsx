import { useState } from "react";
import { CheckCircle, XCircle, Eye, MapPin, Clock, Search, Filter, ChevronDown, MessageSquare, User, Coins, RefreshCw } from "lucide-react";
import { PROPERTIES } from "../../data/mockData";

type Status = "pending" | "approved" | "rejected" | "all";

const pendingProperties = [
  { id: 101, title: "2BHK Apartment - Baneshwor", user: "Sita Sharma", email: "sita@email.com", location: "Baneshwor, Kathmandu", submitted: "2 hours ago", images: 8, price: "NPR 75L", type: "Apartment", image: PROPERTIES[0].image },
  { id: 102, title: "Modern Villa with Garden", user: "Ram Prasad", email: "ram@email.com", location: "Lazimpat, Kathmandu", submitted: "4 hours ago", images: 12, price: "NPR 2.5Cr", type: "Villa", image: PROPERTIES[1].image },
  { id: 103, title: "Commercial Space - New Road", user: "Hari KC", email: "hari@email.com", location: "New Road, Kathmandu", submitted: "6 hours ago", images: 5, price: "NPR 1.5Cr", type: "Commercial", image: PROPERTIES[2].image },
  { id: 104, title: "3BHK House - Patan", user: "Maya Thapa", email: "maya@email.com", location: "Patan, Lalitpur", submitted: "1 day ago", images: 9, price: "NPR 1.2Cr", type: "House", image: PROPERTIES[3].image },
  { id: 105, title: "Land Plot - 10 Aana", user: "Suresh Adhikari", email: "suresh@email.com", location: "Bhaktapur", submitted: "2 days ago", images: 4, price: "NPR 80L", type: "Land", image: PROPERTIES[4].image },
];

const rejectionReasons = [
  "Incomplete information",
  "Poor quality images",
  "Incorrect pricing",
  "Duplicate listing",
  "Suspicious/Fraud",
  "Other",
];

export function AdminProperties() {
  const [filter, setFilter] = useState<Status>("pending");
  const [selectedProperty, setSelectedProperty] = useState<typeof pendingProperties[0] | null>(null);
  const [showRejectModal, setShowRejectModal] = useState(false);
  const [selectedReason, setSelectedReason] = useState("");
  const [rejectNotes, setRejectNotes] = useState("");
  const [actionedIds, setActionedIds] = useState<Set<number>>(new Set());
  const [actionResults, setActionResults] = useState<Record<number, "approved" | "rejected">>({});

  const handleApprove = (id: number) => {
    setActionedIds((prev) => new Set([...prev, id]));
    setActionResults((prev) => ({ ...prev, [id]: "approved" }));
    setSelectedProperty(null);
  };

  const handleReject = () => {
    if (selectedProperty) {
      setActionedIds((prev) => new Set([...prev, selectedProperty.id]));
      setActionResults((prev) => ({ ...prev, [selectedProperty.id]: "rejected" }));
    }
    setShowRejectModal(false);
    setSelectedProperty(null);
  };

  const visible = pendingProperties.filter((p) => {
    if (filter === "all") return true;
    if (filter === "pending") return !actionedIds.has(p.id);
    if (filter === "approved") return actionResults[p.id] === "approved";
    if (filter === "rejected") return actionResults[p.id] === "rejected";
    return true;
  });

  return (
    <div className="p-4 sm:p-6">
      <div className="flex items-center justify-between mb-5">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: "20px", fontWeight: 700 }}>Property Management</h1>
          <p className="text-slate-500" style={{ fontSize: "13px" }}>Review and approve property listings</p>
        </div>
        <div className="flex items-center gap-2 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
          <Clock size={15} className="text-amber-600" />
          <span className="text-amber-700" style={{ fontSize: "13px", fontWeight: 600 }}>
            {pendingProperties.filter((p) => !actionedIds.has(p.id)).length} Pending
          </span>
        </div>
      </div>

      {/* Filters */}
      <div className="flex flex-wrap items-center gap-3 mb-5">
        <div className="flex bg-white border border-slate-200 rounded-xl p-1 gap-1">
          {(["all", "pending", "approved", "rejected"] as Status[]).map((s) => (
            <button
              key={s}
              onClick={() => setFilter(s)}
              className={`px-3 py-1.5 rounded-lg capitalize transition-colors ${filter === s ? "bg-slate-900 text-white" : "text-slate-500 hover:bg-slate-50"}`}
              style={{ fontSize: "12px", fontWeight: filter === s ? 600 : 400 }}
            >
              {s}
            </button>
          ))}
        </div>
        <div className="flex-1 max-w-xs flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2">
          <Search size={14} className="text-slate-400" />
          <input placeholder="Search properties..." className="flex-1 outline-none text-slate-700 bg-transparent placeholder:text-slate-400" style={{ fontSize: "13px" }} />
        </div>
      </div>

      <div className="flex gap-5">
        {/* List */}
        <div className={`${selectedProperty ? "hidden lg:block lg:w-96 shrink-0" : "flex-1"}`}>
          <div className="space-y-3">
            {visible.length === 0 && (
              <div className="bg-white border border-slate-200 rounded-xl p-8 text-center">
                <CheckCircle size={32} className="text-slate-300 mx-auto mb-2" />
                <p className="text-slate-500" style={{ fontSize: "14px" }}>No properties in this category</p>
              </div>
            )}
            {visible.map((p) => {
              const isActioned = actionedIds.has(p.id);
              const result = actionResults[p.id];
              return (
                <div
                  key={p.id}
                  onClick={() => setSelectedProperty(p)}
                  className={`bg-white border-2 rounded-xl p-4 cursor-pointer transition-all hover:shadow-md ${
                    selectedProperty?.id === p.id ? "border-red-500" : "border-slate-200"
                  }`}
                >
                  <div className="flex items-start gap-3">
                    <img src={p.image} alt={p.title} className="w-16 h-14 rounded-lg object-cover shrink-0" />
                    <div className="flex-1 min-w-0">
                      <div className="flex items-start justify-between gap-2">
                        <h3 className="text-slate-900" style={{ fontSize: "13px", fontWeight: 600, overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{p.title}</h3>
                        {isActioned ? (
                          <span className={`shrink-0 px-2 py-0.5 rounded-md ${result === "approved" ? "bg-emerald-100 text-emerald-700" : "bg-red-100 text-red-700"}`} style={{ fontSize: "10px", fontWeight: 600 }}>
                            {result === "approved" ? "APPROVED" : "REJECTED"}
                          </span>
                        ) : (
                          <span className="shrink-0 bg-amber-100 text-amber-700 px-2 py-0.5 rounded-md" style={{ fontSize: "10px", fontWeight: 600 }}>PENDING</span>
                        )}
                      </div>
                      <p className="text-slate-500 flex items-center gap-1 mt-0.5" style={{ fontSize: "11px" }}><MapPin size={10} />{p.location}</p>
                      <div className="flex items-center gap-3 mt-1 text-slate-400" style={{ fontSize: "11px" }}>
                        <span className="flex items-center gap-1"><User size={10} />{p.user}</span>
                        <span className="flex items-center gap-1"><Clock size={10} />{p.submitted}</span>
                      </div>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </div>

        {/* Detail panel */}
        {selectedProperty && (
          <div className="flex-1 bg-white border border-slate-200 rounded-xl overflow-hidden">
            {/* Images */}
            <div className="relative h-52">
              <img src={selectedProperty.image} alt={selectedProperty.title} className="w-full h-full object-cover" />
              <div className="absolute bottom-3 right-3 bg-black/60 text-white rounded-lg px-2 py-1 flex items-center gap-1" style={{ fontSize: "11px" }}>
                <Eye size={11} /> {selectedProperty.images} images
              </div>
              <div className="absolute top-3 left-3 bg-white rounded-lg px-2 py-1 flex items-center gap-1.5 shadow" style={{ fontSize: "11px", fontWeight: 600, color: "#0f172a" }}>
                #{selectedProperty.id} • {selectedProperty.type}
              </div>
            </div>

            <div className="p-5">
              {/* Property info */}
              <div className="mb-4">
                <h2 className="text-slate-900 mb-1" style={{ fontSize: "18px", fontWeight: 700 }}>{selectedProperty.title}</h2>
                <div className="flex items-center gap-1 text-slate-500 mb-2" style={{ fontSize: "13px" }}>
                  <MapPin size={13} className="text-red-500" /> {selectedProperty.location}
                </div>
                <div className="text-red-600" style={{ fontSize: "20px", fontWeight: 700 }}>{selectedProperty.price}</div>
              </div>

              {/* User info */}
              <div className="bg-slate-50 rounded-xl p-4 mb-4">
                <p className="text-slate-500 mb-2" style={{ fontSize: "11px", fontWeight: 600, textTransform: "uppercase", letterSpacing: "0.5px" }}>Submitted By</p>
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 bg-violet-100 rounded-full flex items-center justify-center">
                    <span className="text-violet-700" style={{ fontSize: "13px", fontWeight: 700 }}>
                      {selectedProperty.user.split(" ").map(n => n[0]).join("")}
                    </span>
                  </div>
                  <div>
                    <p className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{selectedProperty.user}</p>
                    <p className="text-slate-500" style={{ fontSize: "12px" }}>{selectedProperty.email}</p>
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-2 mt-3">
                  {[
                    { label: "Member Since", val: "Jan 2025" },
                    { label: "Total Listings", val: "3" },
                    { label: "Coin Balance", val: "12" },
                    { label: "Submitted", val: selectedProperty.submitted },
                  ].map((s) => (
                    <div key={s.label}>
                      <p className="text-slate-400" style={{ fontSize: "10px" }}>{s.label}</p>
                      <p className="text-slate-700" style={{ fontSize: "12px", fontWeight: 600 }}>{s.val}</p>
                    </div>
                  ))}
                </div>
              </div>

              {/* Description preview */}
              <div className="bg-slate-50 rounded-xl p-3 mb-5">
                <p className="text-slate-600" style={{ fontSize: "12px", lineHeight: 1.7 }}>
                  This property is located in the prime area of {selectedProperty.location}. Features include modern amenities, good connectivity, and ample space. All documents verified.
                </p>
              </div>

              {/* Action buttons */}
              {!actionedIds.has(selectedProperty.id) ? (
                <div className="flex gap-3">
                  <button
                    onClick={() => { setShowRejectModal(true); }}
                    className="flex-1 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-xl py-3 flex items-center justify-center gap-2 transition-colors"
                    style={{ fontSize: "14px", fontWeight: 600 }}
                  >
                    <XCircle size={16} /> Reject
                  </button>
                  <button
                    className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl py-3 flex items-center justify-center gap-2 transition-colors"
                    style={{ fontSize: "14px", fontWeight: 600 }}
                  >
                    <MessageSquare size={16} /> Request Changes
                  </button>
                  <button
                    onClick={() => handleApprove(selectedProperty.id)}
                    className="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-3 flex items-center justify-center gap-2 transition-colors"
                    style={{ fontSize: "14px", fontWeight: 600 }}
                  >
                    <CheckCircle size={16} /> Approve
                  </button>
                </div>
              ) : (
                <div className={`flex items-center justify-center gap-2 py-3 rounded-xl ${
                  actionResults[selectedProperty.id] === "approved" ? "bg-emerald-50 text-emerald-700" : "bg-red-50 text-red-700"
                }`} style={{ fontSize: "14px", fontWeight: 600 }}>
                  {actionResults[selectedProperty.id] === "approved" ? (
                    <><CheckCircle size={16} /> Property Approved — Notification sent to user</>
                  ) : (
                    <><XCircle size={16} /> Property Rejected — Coins refunded to user</>
                  )}
                </div>
              )}
            </div>
          </div>
        )}
      </div>

      {/* Reject modal */}
      {showRejectModal && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl">
            <div className="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <XCircle size={24} className="text-red-600" />
            </div>
            <h3 className="text-slate-900 text-center mb-1" style={{ fontSize: "18px", fontWeight: 700 }}>Reject Property</h3>
            <p className="text-slate-500 text-center mb-5" style={{ fontSize: "13px" }}>
              Coins will be refunded to {selectedProperty?.user}. Select a rejection reason.
            </p>

            <div className="space-y-2 mb-4">
              {rejectionReasons.map((reason) => (
                <label key={reason} className="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 cursor-pointer">
                  <input
                    type="radio"
                    name="reason"
                    value={reason}
                    checked={selectedReason === reason}
                    onChange={() => setSelectedReason(reason)}
                    className="accent-red-600"
                  />
                  <span className="text-slate-700" style={{ fontSize: "13px" }}>{reason}</span>
                </label>
              ))}
            </div>

            <div className="mb-4">
              <label className="text-slate-600 block mb-1.5" style={{ fontSize: "12px", fontWeight: 600 }}>Additional Notes</label>
              <textarea
                value={rejectNotes}
                onChange={(e) => setRejectNotes(e.target.value)}
                placeholder="Explain the issue in detail..."
                rows={3}
                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-700 outline-none resize-none"
                style={{ fontSize: "13px" }}
              />
            </div>

            <div className="flex gap-2">
              <button
                onClick={() => setShowRejectModal(false)}
                className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-3 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Cancel
              </button>
              <button
                onClick={handleReject}
                disabled={!selectedReason}
                className="flex-1 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-xl py-3 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Reject & Refund
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
