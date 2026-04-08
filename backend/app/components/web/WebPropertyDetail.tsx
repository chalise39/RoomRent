import { useState } from "react";
import { useNavigate, useParams } from "react-router";
import { MapPin, Bed, Bath, Maximize2, Eye, Coins, Heart, Share2, Zap, ChevronLeft, ChevronRight, Phone, MessageCircle, Mail, Shield, AlertCircle, Star, Home } from "lucide-react";
import { PROPERTIES, PROPERTY_IMAGES } from "../../data/mockData";

export function WebPropertyDetail() {
  const { id } = useParams();
  const navigate = useNavigate();
  const property = PROPERTIES.find((p) => p.id === Number(id)) || PROPERTIES[0];
  const [activeImage, setActiveImage] = useState(0);
  const [showContactModal, setShowContactModal] = useState(false);
  const [showCoinModal, setShowCoinModal] = useState(false);
  const [isUnlocked, setIsUnlocked] = useState(false);
  const [saved, setSaved] = useState(false);

  const images = [property.image, PROPERTY_IMAGES.living, PROPERTY_IMAGES.bedroom, PROPERTY_IMAGES.villa];

  const handleContactClick = () => {
    if (!isUnlocked) {
      setShowCoinModal(true);
    } else {
      setShowContactModal(true);
    }
  };

  const handleUnlock = () => {
    setIsUnlocked(true);
    setShowCoinModal(false);
    setShowContactModal(true);
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      {/* Breadcrumb */}
      <div className="flex items-center gap-2 text-slate-500 mb-4" style={{ fontSize: "13px" }}>
        <button onClick={() => navigate("/web")} className="hover:text-slate-700">Home</button>
        <span>/</span>
        <button onClick={() => navigate("/web/browse")} className="hover:text-slate-700">Browse</button>
        <span>/</span>
        <span className="text-slate-900">{property.title}</span>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Left / Main */}
        <div className="lg:col-span-2">
          {/* Image gallery */}
          <div className="relative rounded-2xl overflow-hidden bg-slate-200 h-72 sm:h-96 mb-3">
            <img src={images[activeImage]} alt={property.title} className="w-full h-full object-cover" />
            {property.featured && (
              <div className="absolute top-4 left-4 bg-amber-400 text-white px-3 py-1 rounded-lg flex items-center gap-1.5" style={{ fontSize: "12px", fontWeight: 600 }}>
                <Star size={12} fill="white" /> Featured Listing
              </div>
            )}
            <div className="absolute top-4 right-4 flex gap-2">
              <button
                onClick={() => setSaved(!saved)}
                className={`w-9 h-9 rounded-full flex items-center justify-center shadow-lg transition-colors ${saved ? "bg-red-600 text-white" : "bg-white text-slate-600"}`}
              >
                <Heart size={16} fill={saved ? "white" : "none"} />
              </button>
              <button className="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-lg text-slate-600 hover:bg-slate-50">
                <Share2 size={16} />
              </button>
            </div>
            {/* Arrow controls */}
            <button
              onClick={() => setActiveImage((prev) => (prev - 1 + images.length) % images.length)}
              className="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-black/40 hover:bg-black/60 text-white rounded-full flex items-center justify-center"
            >
              <ChevronLeft size={18} />
            </button>
            <button
              onClick={() => setActiveImage((prev) => (prev + 1) % images.length)}
              className="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-black/40 hover:bg-black/60 text-white rounded-full flex items-center justify-center"
            >
              <ChevronRight size={18} />
            </button>
            <div className="absolute bottom-3 right-3 bg-black/50 text-white px-2 py-1 rounded-md" style={{ fontSize: "12px" }}>
              {activeImage + 1} / {images.length}
            </div>
          </div>

          {/* Thumbnails */}
          <div className="flex gap-2 mb-6">
            {images.map((img, i) => (
              <button
                key={i}
                onClick={() => setActiveImage(i)}
                className={`w-20 h-14 rounded-lg overflow-hidden border-2 transition-all ${activeImage === i ? "border-red-500" : "border-transparent opacity-70"}`}
              >
                <img src={img} alt="" className="w-full h-full object-cover" />
              </button>
            ))}
          </div>

          {/* Title & Price */}
          <div className="bg-white rounded-xl border border-slate-200 p-5 mb-4">
            <div className="flex items-start justify-between flex-wrap gap-3">
              <div>
                <div className="flex items-center gap-2 mb-1">
                  <span className="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md" style={{ fontSize: "11px", fontWeight: 600 }}>{property.type}</span>
                  <span className="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md" style={{ fontSize: "11px", fontWeight: 600 }}>Active</span>
                </div>
                <h1 className="text-slate-900" style={{ fontSize: "22px", fontWeight: 700 }}>{property.title}</h1>
                <div className="flex items-center gap-1 text-slate-500 mt-1" style={{ fontSize: "13px" }}>
                  <MapPin size={13} className="text-red-500" />
                  {property.location}
                </div>
              </div>
              <div className="text-right">
                <div className="text-red-600" style={{ fontSize: "26px", fontWeight: 800 }}>{property.priceLabel}</div>
                <div className="text-slate-500" style={{ fontSize: "12px" }}>Negotiable</div>
              </div>
            </div>

            {/* Key stats */}
            {property.bedrooms > 0 && (
              <div className="grid grid-cols-3 gap-4 mt-5 pt-5 border-t border-slate-100">
                <div className="text-center">
                  <div className="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center mx-auto mb-1">
                    <Bed size={18} className="text-slate-500" />
                  </div>
                  <div className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>{property.bedrooms}</div>
                  <div className="text-slate-500" style={{ fontSize: "12px" }}>Bedrooms</div>
                </div>
                <div className="text-center">
                  <div className="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center mx-auto mb-1">
                    <Bath size={18} className="text-slate-500" />
                  </div>
                  <div className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>{property.bathrooms}</div>
                  <div className="text-slate-500" style={{ fontSize: "12px" }}>Bathrooms</div>
                </div>
                <div className="text-center">
                  <div className="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center mx-auto mb-1">
                    <Maximize2 size={18} className="text-slate-500" />
                  </div>
                  <div className="text-slate-900" style={{ fontSize: "16px", fontWeight: 700 }}>{property.area.toLocaleString()}</div>
                  <div className="text-slate-500" style={{ fontSize: "12px" }}>sq. ft.</div>
                </div>
              </div>
            )}
          </div>

          {/* Description */}
          <div className="bg-white rounded-xl border border-slate-200 p-5 mb-4">
            <h2 className="text-slate-900 mb-3" style={{ fontSize: "16px", fontWeight: 600 }}>Description</h2>
            <p className="text-slate-600" style={{ fontSize: "14px", lineHeight: 1.8 }}>
              This stunning {property.type.toLowerCase()} is located in the heart of {property.location}. Offering exceptional value for money, this property features modern finishes, spacious rooms, and excellent connectivity to key city locations.
              <br /><br />
              The property is ideal for families looking for a comfortable home or investors seeking high-return assets in one of Kathmandu Valley's most sought-after neighborhoods.
            </p>
          </div>

          {/* Features */}
          <div className="bg-white rounded-xl border border-slate-200 p-5 mb-4">
            <h2 className="text-slate-900 mb-3" style={{ fontSize: "16px", fontWeight: 600 }}>Amenities & Features</h2>
            <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
              {["Parking Space", "24/7 Water Supply", "Lift/Elevator", "Power Backup", "Security Guard", "CCTV", "Garden/Park", "Gym"].map((f) => (
                <div key={f} className="flex items-center gap-2 text-slate-600" style={{ fontSize: "13px" }}>
                  <div className="w-4 h-4 bg-emerald-100 rounded-full flex items-center justify-center">
                    <div className="w-2 h-2 bg-emerald-500 rounded-full"></div>
                  </div>
                  {f}
                </div>
              ))}
            </div>
          </div>

          {/* Map placeholder */}
          <div className="bg-white rounded-xl border border-slate-200 p-5">
            <h2 className="text-slate-900 mb-3" style={{ fontSize: "16px", fontWeight: 600 }}>Location</h2>
            <div className="h-48 bg-slate-100 rounded-xl flex items-center justify-center relative overflow-hidden">
              <div className="absolute inset-0 bg-gradient-to-br from-slate-200 to-slate-300"></div>
              <div className="relative text-center">
                <MapPin size={32} className="text-red-500 mx-auto mb-2" />
                <p className="text-slate-600" style={{ fontSize: "14px", fontWeight: 600 }}>{property.location}</p>
                <p className="text-slate-400" style={{ fontSize: "12px" }}>Exact map shown after unlocking details</p>
              </div>
            </div>
          </div>
        </div>

        {/* Right / Sidebar */}
        <div className="lg:col-span-1">
          {/* Contact card */}
          <div className="bg-white rounded-xl border border-slate-200 p-5 mb-4 sticky top-24">
            {/* View stats */}
            <div className="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
              <div className="flex items-center gap-1.5 text-slate-500" style={{ fontSize: "12px" }}>
                <Eye size={13} /> {property.views} views
              </div>
              <div className="text-slate-300">•</div>
              <div className="text-slate-500" style={{ fontSize: "12px" }}>Posted {property.postedAgo}</div>
            </div>

            {/* Owner info (blurred until unlocked) */}
            <div className="mb-4">
              <div className="flex items-center gap-3">
                <div className="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                  <span className="text-red-700" style={{ fontSize: "16px", fontWeight: 700 }}>
                    {property.postedBy.split(" ").map((n) => n[0]).join("")}
                  </span>
                </div>
                <div>
                  <div className="text-slate-900" style={{ fontSize: "14px", fontWeight: 600 }}>{property.postedBy}</div>
                  <div className="text-slate-500" style={{ fontSize: "12px" }}>Property Owner</div>
                </div>
              </div>

              {/* Contact info - blurred */}
              {!isUnlocked ? (
                <div className="mt-3 bg-slate-50 rounded-xl p-4 relative overflow-hidden">
                  <div className="filter blur-sm select-none">
                    <div className="flex items-center gap-2 text-slate-700 mb-2" style={{ fontSize: "13px" }}>
                      <Phone size={13} /> 981-XXXXXXX
                    </div>
                    <div className="flex items-center gap-2 text-slate-700" style={{ fontSize: "13px" }}>
                      <MessageCircle size={13} /> WhatsApp available
                    </div>
                  </div>
                  <div className="absolute inset-0 flex items-center justify-center">
                    <div className="bg-white/95 backdrop-blur-sm rounded-lg px-3 py-2 text-center shadow-sm border border-slate-200">
                      <Shield size={16} className="text-amber-500 mx-auto mb-1" />
                      <p className="text-slate-700" style={{ fontSize: "12px", fontWeight: 600 }}>Costs 3 coins to reveal</p>
                    </div>
                  </div>
                </div>
              ) : (
                <div className="mt-3 bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                  <div className="flex items-center gap-2 text-emerald-800 mb-2" style={{ fontSize: "13px", fontWeight: 600 }}>
                    <Phone size={13} /> 981-234-5678
                  </div>
                  <div className="flex items-center gap-2 text-emerald-800" style={{ fontSize: "13px" }}>
                    <MessageCircle size={13} /> WhatsApp: +977-981-234-5678
                  </div>
                </div>
              )}
            </div>

            {/* Action buttons */}
            <div className="space-y-2">
              <button
                onClick={handleContactClick}
                className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-3 flex items-center justify-center gap-2 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                <Phone size={16} />
                {isUnlocked ? "Call Owner" : "Contact Owner"}
                {!isUnlocked && (
                  <span className="bg-white/20 rounded-md px-1.5 py-0.5 flex items-center gap-1" style={{ fontSize: "11px" }}>
                    <Coins size={10} /> 3
                  </span>
                )}
              </button>
              {isUnlocked && (
                <button className="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-3 flex items-center justify-center gap-2 transition-colors" style={{ fontSize: "14px", fontWeight: 600 }}>
                  <MessageCircle size={16} /> WhatsApp
                </button>
              )}
              <button className="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-3 flex items-center justify-center gap-2 transition-colors" style={{ fontSize: "14px", fontWeight: 600 }}>
                <Heart size={16} /> Save Property
              </button>
            </div>

            {/* Boost banner */}
            <div className="mt-4 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-3 flex items-center gap-3">
              <div className="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center shrink-0">
                <Zap size={16} className="text-white" />
              </div>
              <div>
                <div className="text-amber-700" style={{ fontSize: "12px", fontWeight: 600 }}>Boost this listing</div>
                <div className="text-amber-600" style={{ fontSize: "11px" }}>Get 5x more visibility from 10 coins</div>
              </div>
            </div>

            {/* Coin info */}
            <div className="mt-4 bg-blue-50 border border-blue-200 rounded-xl p-3">
              <div className="flex items-center gap-2 text-blue-700 mb-1" style={{ fontSize: "12px", fontWeight: 600 }}>
                <AlertCircle size={13} /> Your coin balance: 28 coins
              </div>
              <div className="text-blue-600" style={{ fontSize: "11px" }}>You've already viewed this property (no charge)</div>
            </div>
          </div>

          {/* Similar properties */}
          <div className="bg-white rounded-xl border border-slate-200 p-4">
            <h3 className="text-slate-900 mb-3" style={{ fontSize: "14px", fontWeight: 600 }}>Similar Properties</h3>
            <div className="space-y-3">
              {PROPERTIES.filter((p) => p.id !== property.id && p.type === property.type).slice(0, 2).map((p) => (
                <div
                  key={p.id}
                  onClick={() => navigate(`/web/property/${p.id}`)}
                  className="flex gap-3 cursor-pointer group"
                >
                  <div className="w-20 h-16 rounded-lg overflow-hidden shrink-0">
                    <img src={p.image} alt={p.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                  </div>
                  <div>
                    <div className="text-slate-800 group-hover:text-red-600 transition-colors" style={{ fontSize: "12px", fontWeight: 600 }}>{p.title}</div>
                    <div className="text-slate-500 flex items-center gap-1" style={{ fontSize: "11px" }}><MapPin size={10} />{p.location}</div>
                    <div className="text-red-600" style={{ fontSize: "13px", fontWeight: 700 }}>{p.priceLabel}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Coin Deduction Modal */}
      {showCoinModal && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl">
            <div className="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <Coins size={28} className="text-amber-500" />
            </div>
            <h3 className="text-slate-900 text-center mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>Contact Owner</h3>
            <p className="text-slate-500 text-center mb-5" style={{ fontSize: "14px" }}>
              This will deduct <strong>3 coins</strong> from your wallet. Your balance will go from <strong>28</strong> to <strong>25 coins</strong>.
            </p>
            <div className="bg-slate-50 rounded-xl p-3 mb-4">
              <div className="flex justify-between text-slate-600" style={{ fontSize: "13px" }}>
                <span>Action</span><span style={{ fontWeight: 600 }}>Contact Owner</span>
              </div>
              <div className="flex justify-between text-slate-600 mt-1" style={{ fontSize: "13px" }}>
                <span>Cost</span><span className="text-amber-600" style={{ fontWeight: 600 }}>3 coins</span>
              </div>
              <div className="flex justify-between text-slate-600 mt-1 pt-2 border-t border-slate-200" style={{ fontSize: "13px" }}>
                <span>Remaining balance</span><span style={{ fontWeight: 600 }}>25 coins</span>
              </div>
            </div>
            <div className="flex gap-2">
              <button
                onClick={() => setShowCoinModal(false)}
                className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-3 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Cancel
              </button>
              <button
                onClick={handleUnlock}
                className="flex-1 bg-red-600 hover:bg-red-700 text-white rounded-xl py-3 transition-colors"
                style={{ fontSize: "14px", fontWeight: 600 }}
              >
                Confirm (3 coins)
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Contact revealed modal */}
      {showContactModal && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl">
            <div className="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <Phone size={28} className="text-emerald-500" />
            </div>
            <h3 className="text-slate-900 text-center mb-4" style={{ fontSize: "18px", fontWeight: 700 }}>Owner Contact Details</h3>
            <div className="bg-emerald-50 rounded-xl p-4 mb-4 space-y-3">
              <div className="flex items-center gap-3">
                <div className="w-9 h-9 bg-emerald-100 rounded-full flex items-center justify-center">
                  <Phone size={16} className="text-emerald-600" />
                </div>
                <div>
                  <div className="text-slate-500" style={{ fontSize: "11px" }}>Phone</div>
                  <div className="text-slate-900" style={{ fontSize: "15px", fontWeight: 700 }}>981-234-5678</div>
                </div>
              </div>
              <div className="flex items-center gap-3">
                <div className="w-9 h-9 bg-emerald-100 rounded-full flex items-center justify-center">
                  <Mail size={16} className="text-emerald-600" />
                </div>
                <div>
                  <div className="text-slate-500" style={{ fontSize: "11px" }}>Email</div>
                  <div className="text-slate-900" style={{ fontSize: "13px" }}>sita.sharma@email.com</div>
                </div>
              </div>
            </div>
            <div className="flex gap-2 mb-3">
              <button className="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-3 flex items-center justify-center gap-2 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                <Phone size={14} /> Call Now
              </button>
              <button className="flex-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-xl py-3 flex items-center justify-center gap-2 transition-colors" style={{ fontSize: "13px", fontWeight: 600 }}>
                <MessageCircle size={14} /> WhatsApp
              </button>
            </div>
            <button
              onClick={() => setShowContactModal(false)}
              className="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl py-2 transition-colors"
              style={{ fontSize: "13px" }}
            >
              Close
            </button>
          </div>
        </div>
      )}
    </div>
  );
}
