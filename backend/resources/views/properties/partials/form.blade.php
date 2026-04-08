@php
    $isEdit = isset($property) && $property;
    $propertyType = old('property_type', $property->property_type ?? '');
    $featureList = collect(preg_split('/[\r\n,]+/', old('features', $features ?? '')) ?: [])
        ->map(fn ($item) => trim($item))
        ->filter()
        ->values();
    $existingImages = $existingImages ?? [];
    $typeOptions = [
        ['id' => 'apartment', 'label' => 'Apartment', 'desc' => 'Flat in a building'],
        ['id' => 'house', 'label' => 'House', 'desc' => 'Independent house'],
        ['id' => 'villa', 'label' => 'Villa', 'desc' => 'Luxury villa'],
        ['id' => 'land', 'label' => 'Land / Plot', 'desc' => 'Open land or plot'],
        ['id' => 'commercial', 'label' => 'Commercial', 'desc' => 'Office, shop, or warehouse'],
    ];
    $stepLabels = ['Property Type', 'Location & Price', 'Specifications', 'Photos & Review'];
    $availabilityStatuses = $availabilityStatuses ?? app(\App\Services\MarketplaceService::class)->availabilityStatuses();
@endphp

<div class="mx-auto max-w-5xl px-4 py-6 sm:px-6">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-1 text-[13px] text-slate-500 transition hover:text-slate-700">
            <x-icon name="chevron-left" class="h-4 w-4" />
            Dashboard
        </a>
    </div>

    <div class="mb-8">
        <div class="mb-2 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-[24px] font-extrabold text-slate-900">{{ $titleText }}</h1>
            <div class="flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5">
                <x-icon name="coin" class="h-[14px] w-[14px] text-amber-600" />
                <span class="text-[12px] font-semibold text-amber-700">{{ $costLabel }}</span>
            </div>
        </div>
        <p class="text-[14px] text-slate-500">Complete the steps below and review everything before submitting.</p>
    </div>

    <div class="mb-8 flex items-center overflow-x-auto" data-step-indicator>
        @foreach ($stepLabels as $index => $label)
            <div class="flex items-center">
                <div class="flex items-center gap-2 shrink-0 opacity-100" data-step-label="{{ $index }}">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-300 bg-white transition-all" data-step-badge="{{ $index }}">
                        <span class="text-[12px] font-bold text-slate-400">{{ $index + 1 }}</span>
                    </div>
                    <span class="whitespace-nowrap text-[12px] text-slate-500" data-step-text="{{ $index }}">{{ $label }}</span>
                </div>
                @if ($index < count($stepLabels) - 1)
                    <div class="mx-3 h-px w-8 shrink-0 bg-slate-200" data-step-line></div>
                @endif
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" data-property-wizard>
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <section data-step-panel="0" class="space-y-6">
            <div>
                <h2 class="text-[18px] font-bold text-slate-900">What are you listing?</h2>
                <p class="mt-1 text-[14px] text-slate-500">Choose the property type that best matches your listing.</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($typeOptions as $option)
                    <label class="cursor-pointer">
                        <input type="radio" name="property_type" value="{{ $option['id'] }}" class="peer sr-only" {{ $propertyType === $option['id'] ? 'checked' : '' }}>
                        <span class="flex items-center gap-3 rounded-xl border-2 border-slate-200 p-4 transition-all peer-checked:border-red-500 peer-checked:bg-red-50">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500 peer-checked:bg-red-100 peer-checked:text-red-600">
                                <x-icon name="{{ in_array($option['id'], ['house', 'villa'], true) ? 'home' : ($option['id'] === 'commercial' ? 'building' : ($option['id'] === 'land' ? 'map-pin' : 'building')) }}" class="h-5 w-5" />
                            </span>
                            <span class="block">
                                <span class="block text-[14px] font-semibold text-slate-800">{{ $option['label'] }}</span>
                                <span class="block text-[12px] text-slate-500">{{ $option['desc'] }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </section>

        <section data-step-panel="1" class="hidden space-y-5">
            <div>
                <h2 class="text-[18px] font-bold text-slate-900">Location & Pricing</h2>
                <p class="mt-1 text-[14px] text-slate-500">Add the core information buyers will see first.</p>
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Property Title</label>
                <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="title" value="{{ old('title', $property->title ?? '') }}" placeholder="e.g. 2BHK Apartment in Baneshwor" required>
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Description</label>
                <textarea class="min-h-[120px] w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="description" placeholder="Describe your property..." required>{{ old('description', $property->description ?? '') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Province</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="province" value="{{ old('province', $property->province ?? '') }}" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">District</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="district" value="{{ old('district', $property->district ?? '') }}" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Area / Locality</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="area" value="{{ old('area', $property->area ?? '') }}" placeholder="e.g. Baneshwor" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Exact Address</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="exact_address" value="{{ old('exact_address', $property->exact_address ?? '') }}" placeholder="Street or landmark">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Price (NPR)</label>
                <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="price" type="number" step="0.01" value="{{ old('price', $property->price ?? '') }}" placeholder="e.g. 7500000" required>
                <label class="mt-3 flex items-center gap-2 text-[13px] text-slate-600">
                    <input type="checkbox" id="is_negotiable" name="is_negotiable" value="1" {{ old('is_negotiable', $property->is_negotiable ?? false) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-red-600">
                    Price is negotiable
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Availability Status</label>
                    <select class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="availability_status" required>
                        @foreach ($availabilityStatuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('availability_status', $property->availability_status ?? 'available') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Available From</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="available_from" type="datetime-local" value="{{ old('available_from', !empty($property->available_from) ? \Illuminate\Support\Carbon::parse($property->available_from)->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Available Until</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="available_until" type="datetime-local" value="{{ old('available_until', !empty($property->available_until) ? \Illuminate\Support\Carbon::parse($property->available_until)->format('Y-m-d\TH:i') : '') }}">
                </div>
            </div>
        </section>

        <section data-step-panel="2" class="hidden space-y-5">
            <div>
                <h2 class="text-[18px] font-bold text-slate-900">Property Specifications</h2>
                <p class="mt-1 text-[14px] text-slate-500">Add the details that help buyers compare listings quickly.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Bedrooms</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="bedrooms" type="number" value="{{ old('bedrooms', $property->bedrooms ?? '') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Bathrooms</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="bathrooms" type="number" value="{{ old('bathrooms', $property->bathrooms ?? '') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Area Value</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="area_value" type="number" step="0.01" value="{{ old('area_value', $property->area_value ?? '') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Area Unit</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="area_unit" value="{{ old('area_unit', $property->area_unit ?? 'sqft') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Contact Name</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="contact_name" value="{{ old('contact_name', $property->contact_name ?? '') }}" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Contact Phone</label>
                    <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="contact_phone" value="{{ old('contact_phone', $property->contact_phone ?? '') }}" required>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Contact Email</label>
                <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="contact_email" type="email" value="{{ old('contact_email', $property->contact_email ?? '') }}">
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Features</label>
                <textarea class="min-h-[120px] w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="features" placeholder="Parking, Lift, Garden, CCTV">{{ old('features', $features) }}</textarea>
            </div>
        </section>

        <section data-step-panel="3" class="hidden space-y-5">
            <div>
                <h2 class="text-[18px] font-bold text-slate-900">Photos & Final Review</h2>
                <p class="mt-1 text-[14px] text-slate-500">Upload images, keep existing ones if needed, and review the listing before submission.</p>
            </div>

            @if (!empty($existingImages))
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <label class="mb-3 block text-[13px] font-semibold text-slate-700">Keep Existing Images</label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($existingImages as $existingImage)
                            <label class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-3 text-sm text-slate-700">
                                <input type="checkbox" name="keep_existing_images[]" value="{{ $existingImage }}" checked class="mt-1 h-4 w-4 rounded border-slate-300 text-red-600">
                                <span class="truncate">{{ $existingImage }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Image URLs</label>
                <textarea class="min-h-[100px] w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[14px] text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" name="image_urls" placeholder="One URL per line or comma separated">{{ old('image_urls', $images) }}</textarea>
            </div>

            <div>
                <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Upload Image Files</label>
                <input class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-red-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white" name="image_files[]" type="file" accept="image/*" multiple>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <h3 class="mb-4 text-[14px] font-bold text-slate-900">Listing Summary</h3>
                <div class="space-y-2 text-[13px]">
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Type</span>
                        <span class="font-medium text-slate-800">{{ old('property_type', $property->property_type ?? 'Not set') }}</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Title</span>
                        <span class="font-medium text-slate-800">{{ old('title', $property->title ?? 'Not set') }}</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Location</span>
                        <span class="font-medium text-slate-800">{{ collect([old('area', $property->area ?? ''), old('district', $property->district ?? ''), old('province', $property->province ?? '')])->filter()->implode(', ') ?: 'Not set' }}</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Price</span>
                        <span class="font-medium text-slate-800">{{ old('price', $property->price ?? '') ? 'NPR '.number_format((float) old('price', $property->price ?? 0)) : 'Not set' }}</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Availability</span>
                        <span class="font-medium text-slate-800">{{ $availabilityStatuses[old('availability_status', $property->availability_status ?? 'available')] ?? 'Available' }}</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="w-28 shrink-0 text-slate-500">Features</span>
                        <span class="font-medium text-slate-800">{{ $featureList->isNotEmpty() ? $featureList->implode(', ') : 'None added' }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-6 flex gap-3 border-t border-slate-100 pt-5">
            <button type="button" class="hidden flex-1 rounded-xl border border-slate-200 py-3 text-[14px] text-slate-600 transition hover:bg-slate-50" data-step-back>
                Back
            </button>
            <button type="button" class="flex-1 rounded-xl bg-red-600 py-3 text-[14px] font-semibold text-white transition hover:bg-red-700" data-step-next>
                Continue
            </button>
            <button type="submit" class="hidden flex-1 rounded-xl bg-red-600 py-3 text-[14px] font-semibold text-white transition hover:bg-red-700" data-step-submit>
                {{ $submitText }}
            </button>
        </div>
    </form>
</div>

<script>
    (() => {
        const wizard = document.querySelector('[data-property-wizard]');
        if (!wizard) return;

        const panels = [...wizard.querySelectorAll('[data-step-panel]')];
        const badges = [...document.querySelectorAll('[data-step-badge]')];
        const texts = [...document.querySelectorAll('[data-step-text]')];
        const lines = [...document.querySelectorAll('[data-step-line]')];
        const backButton = wizard.querySelector('[data-step-back]');
        const nextButton = wizard.querySelector('[data-step-next]');
        const submitButton = wizard.querySelector('[data-step-submit]');
        let current = 0;

        const render = () => {
            panels.forEach((panel, index) => panel.classList.toggle('hidden', index !== current));
            badges.forEach((badge, index) => {
                const span = badge.querySelector('span');
                badge.className = 'flex h-8 w-8 items-center justify-center rounded-full border-2 transition-all';
                if (index < current) {
                    badge.classList.add('border-emerald-500', 'bg-emerald-500');
                    if (span) { span.textContent = '✓'; span.className = 'text-[12px] font-bold text-white'; }
                } else if (index === current) {
                    badge.classList.add('border-red-500', 'bg-red-50');
                    if (span) { span.textContent = String(index + 1); span.className = 'text-[12px] font-bold text-red-600'; }
                } else {
                    badge.classList.add('border-slate-300', 'bg-white');
                    if (span) { span.textContent = String(index + 1); span.className = 'text-[12px] font-bold text-slate-400'; }
                }
            });
            texts.forEach((text, index) => {
                text.className = `whitespace-nowrap text-[12px] ${index === current ? 'font-semibold text-slate-900' : 'text-slate-500'}`;
            });
            lines.forEach((line, index) => {
                line.className = `mx-3 h-px w-8 shrink-0 ${index < current ? 'bg-emerald-400' : 'bg-slate-200'}`;
            });
            backButton.classList.toggle('hidden', current === 0);
            nextButton.classList.toggle('hidden', current === panels.length - 1);
            submitButton.classList.toggle('hidden', current !== panels.length - 1);
        };

        backButton?.addEventListener('click', () => {
            current = Math.max(0, current - 1);
            render();
        });

        nextButton?.addEventListener('click', () => {
            current = Math.min(panels.length - 1, current + 1);
            render();
        });

        render();
    })();
</script>
