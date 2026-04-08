import { useState } from "react";
import { useNavigate } from "react-router";
import {
  Building2, Home, TreePine, Briefcase, MapPin, CheckCircle, Upload, ChevronLeft, Coins,
  Bed, Bath, Maximize, Car, Droplets, Zap, Wifi, Shield, Camera, X, AlertCircle
} from "lucide-react";
import { useAuth } from "../../context/AuthContext";

const PROPERTY_TYPES = [
  { id: "apartment", label: "Apartment", icon: Building2, desc: "Flat in a building" },
  { id: "house", label: "House", icon: Home, desc: "Independent house" },
  { id: "villa", label: "Villa", icon: Home, desc: "Luxury villa" },
  { id: "land", label: "Land / Plot", icon: TreePine, desc: "Open land or plot" },
  { id: "commercial", label: "Commercial", icon: Briefcase, desc: "Office / shop / warehouse" },
];

const LISTING_TYPES = [
  { id: "sale", label: "For Sale", color: "red" },
  { id: "rent", label: "For Rent", color: "blue" },
];

const PROVINCES = ["Bagmati", "Gandaki", "Madhesh", "Lumbini", "Karnali", "Sudurpashchim", "Province No. 1"];
const DISTRICTS: Record<string, string[]> = {
  Bagmati: ["Kathmandu", "Lalitpur", "Bhaktapur", "Kavrepalanchok", "Makwanpur", "Sindhuli"],
  Gandaki: ["Kaski", "Lamjung", "Tanahun", "Syangja", "Parbat"],
  Madhesh: ["Bara", "Rautahat", "Sarlahi", "Mahottari", "Dhanusha", "Siraha"],
  Lumbini: ["Rupandehi", "Kapilvastu", "Nawalparasi", "Palpa", "Gulmi"],
  Karnali: ["Surkhet", "Salyan", "Dolpa", "Humla", "Mugu"],
  Sudurpashchim: ["Kanchanpur", "Kailali", "Doti", "Achham", "Baitadi"],
  "Province No. 1": ["Jhapa", "Morang", "Sunsari", "Dhankuta", "Udayapur"],
};

const AMENITIES = [
  { id: "parking", label: "Parking", icon: Car },
  { id: "water", label: "24/7 Water", icon: Droplets },
  { id: "power", label: "Power Backup", icon: Zap },
  { id: "wifi", label: "Internet/WiFi", icon: Wifi },
  { id: "security", label: "Security Guard", icon: Shield },
  { id: "lift", label: "Lift/Elevator", icon: Building2 },
];

const MOCK_IMAGES = [
  "https://images.unsplash.com/photo-1680421116223-47353f49e08c?w=300&q=80",
  "https://images.unsplash.com/photo-1690629979559-898c1b23ae3d?w=300&q=80",
  "https://images.unsplash.com/photo-1638454668466-e8dbd5462f20?w=300&q=80",
];

const STEPS = ["Property Type", "Location & Price", "Specifications", "Photos & Review"];
const COIN_COST = 5;

export function WebListProperty() {
  const navigate = useNavigate();
  const { user, isLoggedIn, updateCoins } = useAuth();

  const [step, setStep] = useState(0);
  const [submitted, setSubmitted] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [errors, setErrors] = useState<Record<string, string>>({});

  const [form, setForm] = useState({
    propertyType: "",
    listingType: "sale",
    title: "",
    description: "",
    province: "",
    district: "",
    locality: "",
    address: "",
    price: "",
    negotiable: false,
    bedrooms: "2",
    bathrooms: "1",
    area: "",
    floors: "1",
    amenities: [] as string[],
    contactName: user?.name || "",
    contactPhone: user?.phone || "",
    contactEmail: user?.email || "",
    images: MOCK_IMAGES.slice(0, 2),
  });

  const update = (field: string, val: string | boolean | string[]) =>
    setForm((prev) => ({ ...prev, [field]: val }));

  const toggleAmenity = (id: string) => {
    setForm((prev) => ({
      ...prev,
      amenities: prev.amenities.includes(id)
        ? prev.amenities.filter((a) => a !== id)
        : [...prev.amenities, id],
    }));
  };

  const validateStep = (s: number) => {
    const errs: Record<string, string> = {};
    if (s === 0) {
      if (!form.propertyType) errs.propertyType = "Select a property type";
    }
    if (s === 1) {
      if (!form.title.trim()) errs.title = "Title is required";
      if (!form.province) errs.province = "Select a province";
      if (!form.district) errs.district = "Select a district";
      if (!form.locality.trim()) errs.locality = "Locality/area is required";
      if (!form.price || isNaN(Number(form.price))) errs.price = "Enter a valid price";
    }
    if (s === 2) {
      if (!form.area || isNaN(Number(form.area))) errs.area = "Enter a valid area";
    }
    setErrors(errs);
    return Object.keys(errs).length === 0;
  };

  const handleNext = () => {
    if (validateStep(step)) setStep((s) => s + 1);
  };

  const handleSubmit = () => {
    if (!isLoggedIn) { navigate("/web/login"); return; }
    if ((user?.coins || 0) < COIN_COST) { navigate("/web/buy-coins"); return; }
    setSubmitting(true);
    setTimeout(() => {
      updateCoins((user?.coins || 0) - COIN_COST);
      setSubmitting(false);
      setSubmitted(true);
    }, 1600);
  };

  const priceNum = Number(form.price);
  const priceLabel = priceNum >= 10000000
    ? `NPR ${(priceNum / 10000000).toFixed(1)} Cr`
    : priceNum >= 100000
    ? `NPR ${(priceNum / 100000).toFixed(0)} Lakh`
    : priceNum > 0
    ? `NPR ${priceNum.toLocaleString()}`
    : "";

  if (submitted) {
    return (
      <div className="max-w-md mx-auto px-4 py-16 text-center">
        <div className="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5">
          <CheckCircle size={42} className="text-emerald-500" />
        </div>
        <h1 className="text-slate-900 mb-2" style={{ fontSize: "26px", fontWeight: 800 }}>Property Submitted!</h1>
        <p className="text-slate-500 mb-5" style={{ fontSize: "14px", lineHeight: 1.7 }}>
          Your listing has been submitted for review. Our team will approve it within <strong>24–48 hours</strong>.
        </p>
        <div className="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 text-left">
          <div className="flex items-center gap-3 mb-3">
            <div className="w-10 h-10 bg-amber-400 rounded-full flex items-center justify-center">
              <Coins size={20} className="text-white" />
            </div>
            <div>
              <div className="text-amber-700" style={{ fontSize: "12px" }}>Coins deducted</div>
              <div className="text-amber-900" style={{ fontSize: "18px", fontWeight: 800 }}>−{COIN_COST} coins</div>
            </div>
          </div>
          <div className="text-amber-600" style={{ fontSize: "12px" }}>
            Remaining balance: <strong>{(user?.coins || 0)} coins</strong>
          </div>
        </div>
        <div className="space-y-3">
          <button
            onClick={() => navigate("/web/dashboard")}
            className="w-full bg-red-600 hover:bg-red-700 text-white rounded-xl py-3 transition-colors"
            style={{ fontSize: "14px", fontWeight: 600 }}
          >
            Go to My Dashboard
          </button>
          <button
            onClick={() => { setSubmitted(false); setStep(0); setForm((prev) => ({ ...prev, propertyType: "", title: "", price: "", area: "" })); }}
            className="w-full border border-slate-200 text-slate-600 rounded-xl py-3 hover:bg-slate-50 transition-colors"
            style={{ fontSize: "14px" }}
          >
            List Another Property
          </button>
        </div>
      </div>
    );
  }

  return (
    <div className="max-w-3xl mx-auto px-4 sm:px-6 py-8">
      {/* Header */}
      <div className="flex items-center gap-3 mb-6">
        <button onClick={() => step > 0 ? setStep((s) => s - 1) : navigate("/web/dashboard")}
          className="flex items-center gap-1 text-slate-500 hover:text-slate-700 transition-colors"
          style={{ fontSize: "13px" }}
        >
          <ChevronLeft size={18} /> {step > 0 ? "Back" : "Dashboard"}
        </button>
      </div>

      <div className="mb-8">
        <div className="flex items-center justify-between mb-2">
          <h1 className="text-slate-900" style={{ fontSize: "24px", fontWeight: 800 }}>List a Property</h1>
          <div className="flex items-center gap-1.5 bg-amber-50 border border-amber-200 rounded-lg px-3 py-1.5">
            <Coins size={14} className="text-amber-600" />
            <span className="text-amber-700" style={{ fontSize: "12px", fontWeight: 600 }}>{COIN_COST} coins required</span>
          </div>
        </div>
        {!isLoggedIn && (
          <div className="flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-xl px-4 py-3 mb-4">
            <AlertCircle size={16} />
            <span style={{ fontSize: "13px" }}>
              <button onClick={() => navigate("/web/login")} className="font-semibold underline">Sign in</button> to list a property
            </span>
          </div>
        )}
      </div>

      {/* Step indicator */}
      <div className="flex items-center mb-8 overflow-x-auto">
        {STEPS.map((s, i) => (
          <div key={s} className="flex items-center">
            <div className={`flex items-center gap-2 shrink-0 ${i <= step ? "opacity-100" : "opacity-40"}`}>
              <div className={`w-8 h-8 rounded-full flex items-center justify-center border-2 transition-all ${
                i < step ? "bg-emerald-500 border-emerald-500"
                : i === step ? "border-red-500 bg-red-50"
                : "border-slate-300 bg-white"
              }`}>
                {i < step ? (
                  <CheckCircle size={16} className="text-white" />
                ) : (
                  <span className={i === step ? "text-red-600" : "text-slate-400"} style={{ fontSize: "12px", fontWeight: 700 }}>{i + 1}</span>
                )}
              </div>
              <span className={i === step ? "text-slate-900" : "text-slate-500"} style={{ fontSize: "12px", fontWeight: i === step ? 600 : 400, whiteSpace: "nowrap" }}>{s}</span>
            </div>
            {i < STEPS.length - 1 && <div className={`w-8 h-px mx-3 shrink-0 ${i < step ? "bg-emerald-400" : "bg-slate-200"}`} />}
          </div>
        ))}
      </div>

      <div className="bg-white border border-slate-200 rounded-2xl p-6">
        {/* Step 0: Property Type */}
        {step === 0 && (
          <div>
            <h2 className="text-slate-900 mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>What are you listing?</h2>
            <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>Select your property type and listing category</p>

            <div className="mb-6">
              <label className="block text-slate-700 mb-3" style={{ fontSize: "13px", fontWeight: 600 }}>Listing Type</label>
              <div className="flex gap-3">
                {LISTING_TYPES.map((lt) => (
                  <button
                    key={lt.id}
                    onClick={() => update("listingType", lt.id)}
                    className={`flex-1 py-3 rounded-xl border-2 transition-all ${
                      form.listingType === lt.id
                        ? lt.color === "red" ? "border-red-500 bg-red-50 text-red-700" : "border-blue-500 bg-blue-50 text-blue-700"
                        : "border-slate-200 text-slate-600 hover:border-slate-300"
                    }`}
                    style={{ fontSize: "14px", fontWeight: 600 }}
                  >
                    {lt.label}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="block text-slate-700 mb-3" style={{ fontSize: "13px", fontWeight: 600 }}>Property Type</label>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                {PROPERTY_TYPES.map((pt) => (
                  <button
                    key={pt.id}
                    onClick={() => update("propertyType", pt.id)}
                    className={`flex items-center gap-3 p-4 rounded-xl border-2 transition-all text-left ${
                      form.propertyType === pt.id ? "border-red-500 bg-red-50" : "border-slate-200 hover:border-slate-300"
                    }`}
                  >
                    <div className={`w-10 h-10 rounded-xl flex items-center justify-center ${form.propertyType === pt.id ? "bg-red-100" : "bg-slate-100"}`}>
                      <pt.icon size={20} className={form.propertyType === pt.id ? "text-red-600" : "text-slate-500"} />
                    </div>
                    <div>
                      <div className={`${form.propertyType === pt.id ? "text-red-700" : "text-slate-800"}`} style={{ fontSize: "14px", fontWeight: 600 }}>{pt.label}</div>
                      <div className="text-slate-500" style={{ fontSize: "12px" }}>{pt.desc}</div>
                    </div>
                    {form.propertyType === pt.id && <CheckCircle size={16} className="text-red-500 ml-auto" />}
                  </button>
                ))}
              </div>
              {errors.propertyType && <p className="text-red-500 mt-2" style={{ fontSize: "12px" }}>{errors.propertyType}</p>}
            </div>
          </div>
        )}

        {/* Step 1: Location & Price */}
        {step === 1 && (
          <div>
            <h2 className="text-slate-900 mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>Location & Pricing</h2>
            <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>Add property details and set your price</p>

            <div className="space-y-4">
              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Property Title</label>
                <input
                  type="text"
                  value={form.title}
                  onChange={(e) => update("title", e.target.value)}
                  placeholder="e.g., 2BHK Apartment in Baneshwor"
                  className={`w-full px-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${errors.title ? "border-red-300" : "border-slate-200"}`}
                  style={{ fontSize: "14px" }}
                />
                {errors.title && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.title}</p>}
              </div>

              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Description</label>
                <textarea
                  value={form.description}
                  onChange={(e) => update("description", e.target.value)}
                  placeholder="Describe your property..."
                  rows={3}
                  className="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 resize-none"
                  style={{ fontSize: "14px" }}
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>Province</label>
                  <select
                    value={form.province}
                    onChange={(e) => { update("province", e.target.value); update("district", ""); }}
                    className={`w-full px-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${errors.province ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  >
                    <option value="">Select province</option>
                    {PROVINCES.map((p) => <option key={p} value={p}>{p}</option>)}
                  </select>
                  {errors.province && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.province}</p>}
                </div>
                <div>
                  <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>District</label>
                  <select
                    value={form.district}
                    onChange={(e) => update("district", e.target.value)}
                    disabled={!form.province}
                    className={`w-full px-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 disabled:opacity-50 ${errors.district ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  >
                    <option value="">Select district</option>
                    {(DISTRICTS[form.province] || []).map((d) => <option key={d} value={d}>{d}</option>)}
                  </select>
                  {errors.district && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.district}</p>}
                </div>
              </div>

              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Locality / Tole <span className="text-slate-400" style={{ fontSize: "11px" }}>(exact area)</span>
                </label>
                <div className="relative">
                  <MapPin size={15} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    type="text"
                    value={form.locality}
                    onChange={(e) => update("locality", e.target.value)}
                    placeholder="e.g., Baneshwor, Patan, Thamel"
                    className={`w-full pl-10 pr-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${errors.locality ? "border-red-300" : "border-slate-200"}`}
                    style={{ fontSize: "14px" }}
                  />
                </div>
                {errors.locality && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.locality}</p>}
              </div>

              <div>
                <label className="block text-slate-700 mb-1.5" style={{ fontSize: "13px", fontWeight: 600 }}>
                  Price (NPR){" "}
                  {priceLabel && <span className="text-red-600 ml-2" style={{ fontSize: "12px" }}>≈ {priceLabel}</span>}
                </label>
                <input
                  type="number"
                  value={form.price}
                  onChange={(e) => update("price", e.target.value)}
                  placeholder="e.g., 7500000"
                  className={`w-full px-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${errors.price ? "border-red-300" : "border-slate-200"}`}
                  style={{ fontSize: "14px" }}
                />
                {errors.price && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.price}</p>}
                <label className="flex items-center gap-2 mt-2 cursor-pointer">
                  <div
                    onClick={() => update("negotiable", !form.negotiable)}
                    className={`w-5 h-5 rounded border-2 flex items-center justify-center transition-colors ${form.negotiable ? "bg-red-600 border-red-600" : "border-slate-300"}`}
                  >
                    {form.negotiable && <svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4l3 3 5-6" stroke="white" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"/></svg>}
                  </div>
                  <span className="text-slate-600" style={{ fontSize: "13px" }}>Price is negotiable</span>
                </label>
              </div>
            </div>
          </div>
        )}

        {/* Step 2: Specifications */}
        {step === 2 && (
          <div>
            <h2 className="text-slate-900 mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>Property Specifications</h2>
            <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>Add details and amenities</p>

            <div className="space-y-5">
              {form.propertyType !== "land" && (
                <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
                  {[
                    { key: "bedrooms", label: "Bedrooms", icon: Bed, options: ["0", "1", "2", "3", "4", "5+"] },
                    { key: "bathrooms", label: "Bathrooms", icon: Bath, options: ["1", "2", "3", "4+"] },
                    { key: "floors", label: "Floors", icon: Building2, options: ["1", "2", "3", "4", "5+"] },
                  ].map((f) => (
                    <div key={f.key}>
                      <label className="block text-slate-700 mb-1.5 flex items-center gap-1" style={{ fontSize: "13px", fontWeight: 600 }}>
                        <f.icon size={13} className="text-slate-400" /> {f.label}
                      </label>
                      <select
                        value={form[f.key as keyof typeof form] as string}
                        onChange={(e) => update(f.key, e.target.value)}
                        className="w-full px-3 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900"
                        style={{ fontSize: "14px" }}
                      >
                        {f.options.map((o) => <option key={o} value={o}>{o}</option>)}
                      </select>
                    </div>
                  ))}
                </div>
              )}

              <div>
                <label className="block text-slate-700 mb-1.5 flex items-center gap-1" style={{ fontSize: "13px", fontWeight: 600 }}>
                  <Maximize size={13} className="text-slate-400" />
                  {" "}Area (sq.ft.)
                </label>
                <input
                  type="number"
                  value={form.area}
                  onChange={(e) => update("area", e.target.value)}
                  placeholder="e.g., 1200"
                  className={`w-full px-4 py-3 bg-slate-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 text-slate-900 ${errors.area ? "border-red-300" : "border-slate-200"}`}
                  style={{ fontSize: "14px" }}
                />
                {errors.area && <p className="text-red-500 mt-1" style={{ fontSize: "11px" }}>{errors.area}</p>}
              </div>

              <div>
                <label className="block text-slate-700 mb-3" style={{ fontSize: "13px", fontWeight: 600 }}>Amenities</label>
                <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
                  {AMENITIES.map((a) => (
                    <button
                      key={a.id}
                      type="button"
                      onClick={() => toggleAmenity(a.id)}
                      className={`flex items-center gap-2 px-3 py-2.5 rounded-xl border-2 transition-all text-left ${
                        form.amenities.includes(a.id) ? "border-red-500 bg-red-50 text-red-700" : "border-slate-200 text-slate-600 hover:border-slate-300"
                      }`}
                    >
                      <a.icon size={14} />
                      <span style={{ fontSize: "12px", fontWeight: 500 }}>{a.label}</span>
                      {form.amenities.includes(a.id) && <CheckCircle size={12} className="ml-auto text-red-500" />}
                    </button>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Step 3: Photos & Review */}
        {step === 3 && (
          <div>
            <h2 className="text-slate-900 mb-2" style={{ fontSize: "18px", fontWeight: 700 }}>Photos & Final Review</h2>
            <p className="text-slate-500 mb-6" style={{ fontSize: "14px" }}>Add photos and confirm your listing details</p>

            {/* Photo upload */}
            <div className="mb-6">
              <label className="block text-slate-700 mb-3" style={{ fontSize: "13px", fontWeight: 600 }}>
                Property Photos <span className="text-slate-400" style={{ fontWeight: 400 }}>({form.images.length}/10)</span>
              </label>
              <div className="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-3">
                {form.images.map((img, i) => (
                  <div key={i} className="relative aspect-square rounded-xl overflow-hidden bg-slate-100">
                    <img src={img} alt="" className="w-full h-full object-cover" />
                    <button
                      onClick={() => update("images", form.images.filter((_, idx) => idx !== i))}
                      className="absolute top-1 right-1 w-6 h-6 bg-black/60 rounded-full flex items-center justify-center"
                    >
                      <X size={12} className="text-white" />
                    </button>
                    {i === 0 && (
                      <div className="absolute bottom-1 left-1 bg-red-500 text-white rounded px-1 py-0.5" style={{ fontSize: "8px", fontWeight: 700 }}>COVER</div>
                    )}
                  </div>
                ))}
                <button
                  onClick={() => {
                    const newImg = MOCK_IMAGES[form.images.length % MOCK_IMAGES.length];
                    update("images", [...form.images, newImg]);
                  }}
                  className="aspect-square rounded-xl border-2 border-dashed border-slate-300 flex flex-col items-center justify-center hover:border-red-400 hover:bg-red-50 transition-colors"
                >
                  <Camera size={20} className="text-slate-400 mb-1" />
                  <span className="text-slate-400" style={{ fontSize: "10px" }}>Add Photo</span>
                </button>
              </div>
              <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center gap-3">
                <Upload size={16} className="text-slate-400 shrink-0" />
                <p className="text-slate-500" style={{ fontSize: "12px" }}>
                  Add at least 3 photos for better visibility. Cover photo is used as the main image.
                </p>
              </div>
            </div>

            {/* Summary */}
            <div className="bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6">
              <h3 className="text-slate-900 mb-4" style={{ fontSize: "14px", fontWeight: 700 }}>Listing Summary</h3>
              <div className="space-y-2">
                {[
                  { label: "Type", value: `${PROPERTY_TYPES.find(p => p.id === form.propertyType)?.label} — ${form.listingType === "sale" ? "For Sale" : "For Rent"}` },
                  { label: "Title", value: form.title || "—" },
                  { label: "Location", value: [form.locality, form.district, form.province].filter(Boolean).join(", ") || "—" },
                  { label: "Price", value: priceLabel || "—" },
                  ...(form.propertyType !== "land" ? [
                    { label: "Bedrooms / Bathrooms", value: `${form.bedrooms} Bed · ${form.bathrooms} Bath` },
                  ] : []),
                  { label: "Area", value: form.area ? `${form.area} sq.ft.` : "—" },
                  { label: "Amenities", value: form.amenities.length > 0 ? form.amenities.map(a => AMENITIES.find(am => am.id === a)?.label).join(", ") : "None" },
                  { label: "Photos", value: `${form.images.length} photo${form.images.length !== 1 ? "s" : ""}` },
                ].map((row) => (
                  <div key={row.label} className="flex items-start gap-3">
                    <span className="text-slate-500 w-32 shrink-0" style={{ fontSize: "12px" }}>{row.label}</span>
                    <span className="text-slate-800" style={{ fontSize: "12px", fontWeight: 500 }}>{row.value}</span>
                  </div>
                ))}
              </div>
            </div>

            {/* Coin confirmation */}
            <div className={`rounded-xl p-4 mb-4 border ${(user?.coins || 0) >= COIN_COST ? "bg-amber-50 border-amber-200" : "bg-red-50 border-red-200"}`}>
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <Coins size={18} className={(user?.coins || 0) >= COIN_COST ? "text-amber-600" : "text-red-600"} />
                  <div>
                    <div className={(user?.coins || 0) >= COIN_COST ? "text-amber-800" : "text-red-800"} style={{ fontSize: "13px", fontWeight: 600 }}>
                      {(user?.coins || 0) >= COIN_COST ? "5 coins will be deducted" : "Insufficient coins"}
                    </div>
                    <div className={(user?.coins || 0) >= COIN_COST ? "text-amber-600" : "text-red-600"} style={{ fontSize: "11px" }}>
                      {isLoggedIn ? `Balance: ${user?.coins} coins → ${(user?.coins || 0) - COIN_COST} after listing` : "Sign in to continue"}
                    </div>
                  </div>
                </div>
                {!isLoggedIn || (user?.coins || 0) < COIN_COST ? (
                  <button
                    onClick={() => navigate(isLoggedIn ? "/web/buy-coins" : "/web/login")}
                    className="bg-red-600 text-white rounded-lg px-3 py-1.5 hover:bg-red-700 transition-colors"
                    style={{ fontSize: "12px", fontWeight: 600 }}
                  >
                    {isLoggedIn ? "Buy Coins" : "Sign In"}
                  </button>
                ) : null}
              </div>
            </div>
          </div>
        )}

        {/* Navigation buttons */}
        <div className="flex gap-3 mt-6 pt-5 border-t border-slate-100">
          {step > 0 && (
            <button
              onClick={() => setStep((s) => s - 1)}
              className="flex-1 border border-slate-200 text-slate-600 rounded-xl py-3 hover:bg-slate-50 transition-colors"
              style={{ fontSize: "14px" }}
            >
              Back
            </button>
          )}
          {step < STEPS.length - 1 ? (
            <button
              onClick={handleNext}
              className="flex-1 bg-red-600 hover:bg-red-700 text-white rounded-xl py-3 transition-colors shadow-lg shadow-red-100"
              style={{ fontSize: "14px", fontWeight: 600 }}
            >
              Continue
            </button>
          ) : (
            <button
              onClick={handleSubmit}
              disabled={submitting || !isLoggedIn || (user?.coins || 0) < COIN_COST}
              className="flex-1 bg-red-600 hover:bg-red-700 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl py-3 transition-colors shadow-lg shadow-red-100 flex items-center justify-center gap-2"
              style={{ fontSize: "14px", fontWeight: 600 }}
            >
              {submitting ? (
                <><div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" /> Submitting...</>
              ) : (
                <>Submit Listing (5 coins) <Coins size={16} /></>
              )}
            </button>
          )}
        </div>
      </div>
    </div>
  );
}
