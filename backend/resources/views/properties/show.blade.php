@extends('layouts.app', ['title' => $property->title])

@section('content')
    @php
        $gallery = $images->pluck('image_url')->filter()->values();
        if ($gallery->isEmpty()) {
            $gallery = collect(['https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80']);
        }
        $primaryImage = $gallery->first();
        $ownerName = $property->contact_name ?: $property->owner_name ?: 'Property Owner';
        $ownerInitials = collect(explode(' ', trim($ownerName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
        $amenities = $detailUnlocked
            ? $features->filter()->values()
            : collect(['Parking Space', '24/7 Water Supply', 'Lift/Elevator', 'Power Backup', 'Security Guard', 'Garden/Park']);
        $statusClass = match ($property->status) {
            'approved' => 'bg-emerald-100 text-emerald-700',
            'rejected' => 'bg-red-100 text-red-700',
            default => 'bg-amber-100 text-amber-700',
        };
    @endphp

    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6">
        <div class="mb-4 flex flex-wrap items-center gap-2 text-[13px] text-slate-500">
            <a href="{{ route('home') }}" class="transition hover:text-slate-700">Home</a>
            <span>/</span>
            <a href="{{ route('properties.index') }}" class="transition hover:text-slate-700">Browse</a>
            <span>/</span>
            <span class="text-slate-900">{{ $property->title }}</span>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div
                    class="property-gallery relative mb-3 h-72 overflow-hidden rounded-2xl bg-slate-200 sm:h-96"
                    data-gallery
                    data-total="{{ $gallery->count() }}"
                >
                    @foreach ($gallery as $index => $image)
                        <div
                            class="property-slide absolute inset-0 h-full w-full bg-cover bg-center transition-opacity duration-200 {{ $index === 0 ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                            data-slide="{{ $index }}"
                            style="background-image:url('{{ $image }}');"
                        ></div>
                    @endforeach

                    @if ($property->is_boosted ?? false)
                        <div class="absolute left-4 top-4 flex items-center gap-1.5 rounded-lg bg-amber-400 px-3 py-1 text-[12px] font-semibold text-white">
                            <x-icon name="star" class="h-3 w-3" />
                            Featured Listing
                        </div>
                    @endif

                    <div class="absolute right-4 top-4 flex gap-2">
                        @if (session()->has('user_id') && ! $isOwner)
                            <form method="POST" action="{{ route('properties.favorite', $property->id) }}">
                                @csrf
                                <button class="flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-lg transition hover:bg-slate-50 {{ $isFavorite ? 'text-red-500' : 'text-slate-600' }}" type="submit" aria-label="Save property">
                                    <x-icon name="heart" class="h-4 w-4" />
                                </button>
                            </form>
                        @else
                            <button class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-600 shadow-lg transition hover:bg-slate-50" type="button" aria-label="Save property">
                                <x-icon name="heart" class="h-4 w-4" />
                            </button>
                        @endif
                        <button class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-600 shadow-lg transition hover:bg-slate-50" type="button" aria-label="Share property">
                            <x-icon name="share" class="h-4 w-4" />
                        </button>
                    </div>

                    @if ($gallery->count() > 1)
                        <button
                            class="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white transition hover:bg-black/60"
                            type="button"
                            data-gallery-prev
                            aria-label="Previous image"
                        >
                            <x-icon name="chevron-left" class="h-[18px] w-[18px]" />
                        </button>
                        <button
                            class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white transition hover:bg-black/60"
                            type="button"
                            data-gallery-next
                            aria-label="Next image"
                        >
                            <x-icon name="chevron-right" class="h-[18px] w-[18px]" />
                        </button>
                    @endif

                    <div class="absolute bottom-3 right-3 rounded-md bg-black/50 px-2 py-1 text-[12px] text-white">
                        <span data-gallery-current>1</span> / {{ $gallery->count() }}
                    </div>
                </div>

                <div class="mb-6 flex gap-2 overflow-x-auto pb-1">
                    @foreach ($gallery as $index => $image)
                        <button
                            class="property-thumb h-14 w-20 shrink-0 overflow-hidden rounded-lg border-2 transition-all {{ $index === 0 ? 'border-red-500' : 'border-transparent opacity-70' }}"
                            type="button"
                            data-thumb-index="{{ $index }}"
                            aria-label="Show image {{ $index + 1 }}"
                        >
                            <div class="h-full w-full bg-cover bg-center" style="background-image:url('{{ $image }}');"></div>
                        </button>
                    @endforeach
                </div>

                <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="mb-1 flex items-center gap-2">
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                    {{ ucfirst($property->property_type) }}
                                </span>
                                <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $statusClass }}">
                                    {{ ucfirst($property->status) }}
                                </span>
                                <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $isAvailable ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $availabilityStatuses[$property->availability_status ?? 'available'] ?? 'Available' }}
                                </span>
                            </div>
                            <h1 class="text-[22px] font-bold text-slate-900">{{ $property->title }}</h1>
                            <div class="mt-1 flex items-center gap-1 text-[13px] text-slate-500">
                                <x-icon name="map-pin" class="h-[13px] w-[13px] text-red-500" />
                                {{ $property->area }}, {{ $property->district }}, {{ $property->province }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-[26px] font-extrabold text-red-600">NPR {{ number_format($property->price) }}</div>
                            <div class="text-[12px] text-slate-500">{{ $property->is_negotiable ? 'Negotiable' : 'Fixed price' }}</div>
                        </div>
                    </div>

                    @if ($property->bedrooms || $property->bathrooms || $property->area_value)
                        <div class="mt-5 grid grid-cols-3 gap-4 border-t border-slate-100 pt-5">
                            <div class="text-center">
                                <div class="mx-auto mb-1 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-500">
                                    <x-icon name="bed" class="h-[18px] w-[18px]" />
                                </div>
                                <div class="text-[16px] font-bold text-slate-900">{{ $property->bedrooms ?: '-' }}</div>
                                <div class="text-[12px] text-slate-500">Bedrooms</div>
                            </div>
                            <div class="text-center">
                                <div class="mx-auto mb-1 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-500">
                                    <x-icon name="bath" class="h-[18px] w-[18px]" />
                                </div>
                                <div class="text-[16px] font-bold text-slate-900">{{ $property->bathrooms ?: '-' }}</div>
                                <div class="text-[12px] text-slate-500">Bathrooms</div>
                            </div>
                            <div class="text-center">
                                <div class="mx-auto mb-1 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-500">
                                    <x-icon name="expand" class="h-[18px] w-[18px]" />
                                </div>
                                <div class="text-[16px] font-bold text-slate-900">{{ $property->area_value ? number_format($property->area_value) : '-' }}</div>
                                <div class="text-[12px] text-slate-500">{{ $property->area_unit ?: 'sq. ft.' }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
                    <h2 class="mb-3 text-[16px] font-semibold text-slate-900">Description</h2>
                    <p class="text-[14px] leading-8 text-slate-600">
                        @if ($detailUnlocked)
                            {{ $property->description }}
                        @else
                            This {{ strtolower($property->property_type) }} is located in {{ $property->district }} and offers strong value in one of the area's most desirable locations.
                            Unlock full details to reveal the complete description, exact address, and richer property information.
                        @endif
                    </p>
                </div>

                <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
                    <h2 class="mb-3 text-[16px] font-semibold text-slate-900">Amenities & Features</h2>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach ($amenities as $feature)
                            <div class="flex items-center gap-2 text-[13px] text-slate-600">
                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-emerald-500">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                </span>
                                {{ $feature }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <h2 class="mb-3 text-[16px] font-semibold text-slate-900">Location</h2>
                    <div class="relative flex h-48 items-center justify-center overflow-hidden rounded-xl bg-slate-100">
                        <div class="absolute inset-0 bg-gradient-to-br from-slate-200 to-slate-300"></div>
                        <div class="relative text-center">
                            <x-icon name="map-pin" class="mx-auto mb-2 h-8 w-8 text-red-500" />
                            <p class="text-[14px] font-semibold text-slate-600">
                                {{ $detailUnlocked ? ($property->exact_address ?: $property->area . ', ' . $property->district) : $property->area . ', ' . $property->district }}
                            </p>
                            <p class="text-[12px] text-slate-400">
                                {{ $detailUnlocked ? 'Exact map revealed after unlock.' : 'Exact map shown after unlocking details' }}
                            </p>
                        </div>
                    </div>
                </div>

                @if (! $isAvailable)
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-5">
                        <h2 class="text-[16px] font-semibold text-amber-800">Availability Notice</h2>
                        <p class="mt-2 text-[14px] leading-7 text-amber-700">{{ $availabilityMessage }}</p>
                        @if ($property->available_from || $property->available_until)
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-xl bg-white/70 p-3 text-sm text-amber-800">
                                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-amber-600">Available From</div>
                                    <div class="mt-1">{{ $property->available_from ? \Illuminate\Support\Carbon::parse($property->available_from)->format('M d, Y h:i A') : 'Not set' }}</div>
                                </div>
                                <div class="rounded-xl bg-white/70 p-3 text-sm text-amber-800">
                                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-amber-600">Available Until</div>
                                    <div class="mt-1">{{ $property->available_until ? \Illuminate\Support\Carbon::parse($property->available_until)->format('M d, Y h:i A') : 'Not set' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 mb-4 rounded-xl border border-slate-200 bg-white p-5">
                    <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-4 text-[12px] text-slate-500">
                        <div class="flex items-center gap-1.5">
                            <x-icon name="eye" class="h-[13px] w-[13px]" />
                            {{ number_format($property->view_count ?? 0) }} views
                        </div>
                        <div class="text-slate-300">•</div>
                        <div>Posted recently</div>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-[16px] font-bold text-red-700">
                                {{ $ownerInitials ?: 'PO' }}
                            </div>
                            <div>
                                <div class="text-[14px] font-semibold text-slate-900">{{ $ownerName }}</div>
                                <div class="text-[12px] text-slate-500">Property Owner</div>
                            </div>
                        </div>

                        @if (! $contactUnlocked)
                            <div class="relative mt-3 overflow-hidden rounded-xl bg-slate-50 p-4">
                                <div class="select-none blur-sm">
                                    <div class="mb-2 flex items-center gap-2 text-[13px] text-slate-700">
                                        <x-icon name="phone" class="h-[13px] w-[13px]" />
                                        981-XXXXXXX
                                    </div>
                                    <div class="flex items-center gap-2 text-[13px] text-slate-700">
                                        <x-icon name="message-circle" class="h-[13px] w-[13px]" />
                                        WhatsApp available
                                    </div>
                                </div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="rounded-lg border border-slate-200 bg-white/95 px-3 py-2 text-center shadow-sm">
                                        <x-icon name="shield" class="mx-auto mb-1 h-4 w-4 text-amber-500" />
                                        <p class="text-[12px] font-semibold text-slate-700">{{ $costs['contact'] > 0 ? 'Costs '.$costs['contact'].' coins to reveal' : 'Free to reveal right now' }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                                <div class="mb-2 flex items-center gap-2 text-[13px] font-semibold text-emerald-800">
                                    <x-icon name="phone" class="h-[13px] w-[13px]" />
                                    {{ $property->contact_phone }}
                                </div>
                                <div class="flex items-center gap-2 text-[13px] text-emerald-800">
                                    <x-icon name="message-circle" class="h-[13px] w-[13px]" />
                                    WhatsApp available
                                </div>
                                @if ($property->contact_email)
                                    <div class="mt-2 flex items-center gap-2 text-[13px] text-emerald-800">
                                        <x-icon name="mail" class="h-[13px] w-[13px]" />
                                        {{ $property->contact_email }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        @if ($isOwner)
                            <a href="{{ route('properties.edit', $property->id) }}" class="block w-full rounded-xl bg-red-600 py-3 text-center text-sm font-semibold text-white transition hover:bg-red-700">
                                Edit Listing
                            </a>
                            <form method="POST" action="{{ route('properties.refresh', $property->id) }}">
                                @csrf
                                <button class="w-full rounded-xl bg-slate-100 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200" type="submit">
                                    Refresh for {{ $costs['refresh'] > 0 ? $costs['refresh'].' coins' : 'Free' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('properties.availability', $property->id) }}" class="space-y-2">
                                @csrf
                                <select name="availability_status" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none">
                                    @foreach ($availabilityStatuses as $value => $label)
                                        <option value="{{ $value }}" @selected(($property->availability_status ?? 'available') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="datetime-local" name="available_from" value="{{ !empty($property->available_from) ? \Illuminate\Support\Carbon::parse($property->available_from)->format('Y-m-d\TH:i') : '' }}" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-xs text-slate-700 outline-none">
                                    <input type="datetime-local" name="available_until" value="{{ !empty($property->available_until) ? \Illuminate\Support\Carbon::parse($property->available_until)->format('Y-m-d\TH:i') : '' }}" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-xs text-slate-700 outline-none">
                                </div>
                                <button class="w-full rounded-xl bg-slate-900 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">
                                    {{ ($property->availability_status ?? 'available') === 'inactive' ? 'Update / Reactivate' : 'Update Availability' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('properties.boost', $property->id) }}" class="space-y-2">
                                @csrf
                                <select name="boost_type" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none">
                                    <option value="highlight">Highlight</option>
                                    <option value="featured">Featured</option>
                                    <option value="premium">Premium</option>
                                </select>
                                <button class="w-full rounded-xl bg-amber-500 py-3 text-sm font-semibold text-white transition hover:bg-amber-600 disabled:cursor-not-allowed disabled:bg-slate-300" type="submit" @disabled(! $isAvailable)>
                                    Boost Listing
                                </button>
                            </form>
                        @else
                            @if (session()->has('user_id'))
                                @unless ($contactUnlocked)
                                    <form method="POST" action="{{ route('properties.contact-owner', $property->id) }}">
                                        @csrf
                                        <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:bg-slate-300" type="submit" @disabled(! $isAvailable)>
                                            <x-icon name="phone" class="h-4 w-4" />
                                            Contact Owner
                                            @if ($costs['contact'] > 0)
                                                <span class="flex items-center gap-1 rounded-md bg-white/20 px-1.5 py-0.5 text-[11px]">
                                                    <x-icon name="coin" class="h-3 w-3" />
                                                    {{ $costs['contact'] }}
                                                </span>
                                            @else
                                                <span class="rounded-md bg-white/20 px-1.5 py-0.5 text-[11px]">Free</span>
                                            @endif
                                        </button>
                                    </form>
                                @else
                                    <a href="tel:{{ preg_replace('/\s+/', '', (string) $property->contact_phone) }}" class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                                        <x-icon name="phone" class="h-4 w-4" />
                                        Call Owner
                                    </a>
                                    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700" type="button">
                                        <x-icon name="message-circle" class="h-4 w-4" />
                                        WhatsApp
                                    </button>
                                @endunless

                                @unless ($detailUnlocked)
                                    <form method="POST" action="{{ route('properties.unlock-details', $property->id) }}">
                                        @csrf
                                        <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400" type="submit" @disabled(! $isAvailable)>
                                            <x-icon name="info" class="h-4 w-4" />
                                            Unlock Details
                                            <span class="rounded-md bg-amber-50 px-1.5 py-0.5 text-[11px] text-amber-700">{{ $costs['details'] > 0 ? $costs['details'].' coins' : 'Free' }}</span>
                                        </button>
                                    </form>
                                @endunless
                            @else
                                <a href="{{ route('auth.login.form') }}" class="block w-full rounded-xl bg-red-600 py-3 text-center text-sm font-semibold text-white transition hover:bg-red-700">
                                    Login to Unlock
                                </a>
                            @endif

                            @if (session()->has('user_id'))
                                <form method="POST" action="{{ route('properties.favorite', $property->id) }}">
                                    @csrf
                                    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200" type="submit">
                                        <x-icon name="heart" class="h-4 w-4 {{ $isFavorite ? 'text-red-500' : '' }}" />
                                        {{ $isFavorite ? 'Saved to Favorites' : 'Save Property' }}
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <div class="mt-4 flex items-center gap-3 rounded-xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-3">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-400 text-white">
                            <x-icon name="coin" class="h-4 w-4" />
                        </div>
                        <div>
                            <div class="text-[12px] font-semibold text-amber-700">Boost this listing</div>
                            <div class="text-[11px] text-amber-600">Get 5x more visibility from 10 coins</div>
                        </div>
                    </div>

                    @if ($currentUser)
                        <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-3">
                            <div class="mb-1 flex items-center gap-2 text-[12px] font-semibold text-blue-700">
                                <x-icon name="alert-circle" class="h-[13px] w-[13px]" />
                                Your coin balance: {{ number_format($currentUser->coin_balance) }} coins
                            </div>
                            <div class="text-[11px] text-blue-600">
                                {{ $detailUnlocked || $contactUnlocked ? "You've already unlocked part of this listing." : 'Use coins only for the actions you need.' }}
                            </div>
                        </div>
                    @endif
                </div>

                @if ($similarProperties->isNotEmpty())
                    <div class="rounded-xl border border-slate-200 bg-white p-4">
                        <h3 class="mb-3 text-[14px] font-semibold text-slate-900">Similar Properties</h3>
                        <div class="space-y-3">
                            @foreach ($similarProperties as $similar)
                                <a href="{{ route('properties.show', $similar->id) }}" class="group flex gap-3">
                                    <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg bg-slate-200">
                                        <div class="h-full w-full bg-cover bg-center transition-transform duration-300 group-hover:scale-105"
                                            style="{{ $similar->thumbnail ? "background-image:url('{$similar->thumbnail}');" : '' }}">
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-[12px] font-semibold text-slate-800 transition group-hover:text-red-600">
                                            {{ $similar->title }}
                                        </div>
                                        <div class="mt-0.5 flex items-center gap-1 text-[11px] text-slate-500">
                                            <x-icon name="map-pin" class="h-[10px] w-[10px]" />
                                            {{ $similar->area }}, {{ $similar->district }}
                                        </div>
                                        <div class="mt-1 text-[13px] font-bold text-red-600">NPR {{ number_format($similar->price) }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        (() => {
            const gallery = document.querySelector('[data-gallery]');
            if (!gallery) return;

            const slides = [...gallery.querySelectorAll('[data-slide]')];
            const thumbs = [...document.querySelectorAll('[data-thumb-index]')];
            const currentLabel = gallery.querySelector('[data-gallery-current]');
            const prevButton = gallery.querySelector('[data-gallery-prev]');
            const nextButton = gallery.querySelector('[data-gallery-next]');
            let activeIndex = 0;

            const render = (index) => {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeIndex;
                    slide.classList.toggle('opacity-100', isActive);
                    slide.classList.toggle('opacity-0', !isActive);
                    slide.classList.toggle('pointer-events-none', !isActive);
                });

                thumbs.forEach((thumb, thumbIndex) => {
                    const isActive = thumbIndex === activeIndex;
                    thumb.classList.toggle('border-red-500', isActive);
                    thumb.classList.toggle('border-transparent', !isActive);
                    thumb.classList.toggle('opacity-70', !isActive);
                });

                if (currentLabel) currentLabel.textContent = String(activeIndex + 1);
            };

            thumbs.forEach((thumb) => {
                thumb.addEventListener('click', () => render(Number(thumb.dataset.thumbIndex || 0)));
            });

            prevButton?.addEventListener('click', () => render(activeIndex - 1));
            nextButton?.addEventListener('click', () => render(activeIndex + 1));
            render(0);
        })();
    </script>
@endsection
