@extends('layouts.app', ['title' => $appBranding['company_name']])

@section('content')
    @php
        $featured = $featuredProperties->take(3);
        $latest = $featuredProperties->skip(3);
        $typeLabels = [
            'apartment' => 'Apartment',
            'villa' => 'Villa',
            'house' => 'House',
            'land' => 'Land',
            'commercial' => 'Commercial',
        ];
        $actionCosts = [
            ['List Property', 5],
            ['View Details', 2],
            ['Contact Owner', 3],
            ['Boost Listing', '10-20'],
            ['Edit Property', 2],
            ['Refresh Listing', 3],
        ];
        $statsBar = [
            [
                'label' => 'Properties Listed',
                'value' => number_format($stats['activeListings']) . '+',
                'classes' => 'bg-red-50 text-red-600',
                'icon' => 'building',
            ],
            [
                'label' => 'Active Users',
                'value' => number_format($stats['activeUsers']) . '+',
                'classes' => 'bg-blue-50 text-blue-600',
                'icon' => 'home',
            ],
            [
                'label' => 'Districts Covered',
                'value' => '77',
                'classes' => 'bg-emerald-50 text-emerald-600',
                'icon' => 'map',
            ],
            [
                'label' => 'Transactions/Day',
                'value' => number_format($stats['coinsSold']) . '+',
                'classes' => 'bg-amber-50 text-amber-600',
                'icon' => 'coin',
            ],
        ];
    @endphp

    <div class="w-full overflow-x-hidden">
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-white">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0"
                    style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;">
                </div>
            </div>
            <div class="relative px-4 py-16 sm:px-6 sm:py-24">
                <div class="mx-auto max-w-3xl text-center">
                    <div
                        class="mb-6 inline-flex items-center gap-2 rounded-full border border-red-500/30 bg-red-600/20 px-4 py-1.5 text-[13px] text-slate-200">
                        <svg class="h-4 w-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5"></path>
                        </svg>
                        <span>Nepal's First Coin-Based Property Marketplace</span>
                    </div>
                    <h1 class="mb-4 text-[clamp(28px,5vw,48px)] font-extrabold leading-tight text-white">
                        Find Your Dream Property<br>
                        <span class="text-amber-400">Pay Only For What You Use</span>
                    </h1>
                    <p class="mx-auto mb-8 max-w-xl text-base text-slate-300">
                        No monthly subscriptions. No hidden fees. Buy coins, use them for exactly what you need. Browse
                        free, pay when you're ready.
                    </p>

                    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-2 shadow-2xl">
                        <form method="GET" action="{{ route('properties.index') }}"
                            class="flex flex-col gap-2 sm:flex-row">
                            <div class="flex flex-1 items-center gap-2 rounded-xl bg-slate-50 px-4 py-2.5">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-3.5-3.5"></path>
                                </svg>
                                <input type="text" name="search" placeholder="Search by location, property type..."
                                    class="w-full bg-transparent text-sm text-slate-700 outline-none placeholder:text-slate-400">
                            </div>
                            <select name="property_type"
                                class="rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none">
                                <option value="">All Types</option>
                                @foreach ($typeLabels as $value => $label)
                                    <option value="{{ $label }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <button
                                class="rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700"
                                type="submit">
                                Search
                            </button>
                        </form>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                        @foreach (['Kathmandu', 'Lalitpur', 'Bhaktapur', 'Pokhara', 'Biratnagar'] as $city)
                            <a href="{{ route('properties.index', ['district' => $city]) }}"
                                class="rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs text-white transition hover:bg-white/20">
                                {{ $city }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-2 gap-4 py-4 sm:grid-cols-4">
                @foreach ($statsBar as $stat)
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['classes'] }}">
                            @if ($stat['icon'] === 'building')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V7l8-4v18"></path>
                                    <path d="M19 21V11l-6-4"></path>
                                    <path d="M9 9h.01"></path>
                                    <path d="M9 13h.01"></path>
                                    <path d="M9 17h.01"></path>
                                </svg>
                            @elseif ($stat['icon'] === 'home')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M3 10.5 12 3l9 7.5"></path>
                                    <path d="M5 9.5V21h14V9.5"></path>
                                </svg>
                            @elseif ($stat['icon'] === 'map')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 21s6-5.5 6-11a6 6 0 1 0-12 0c0 5.5 6 11 6 11Z"></path>
                                    <circle cx="12" cy="10" r="2.5"></circle>
                                </svg>
                            @else
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5"></path>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <div class="text-[18px] font-bold text-slate-900">{{ $stat['value'] }}</div>
                            <div class="text-xs text-slate-500">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        </section>

        <section class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8">

            <div class="py-10">
                <section class="mb-10">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h2 class="text-[22px] font-bold text-slate-900">Featured Properties</h2>
                            <p class="text-[13px] text-slate-500">Boosted listings with maximum visibility</p>
                        </div>
                        <a href="{{ route('properties.index') }}"
                            class="text-[13px] font-semibold text-red-600 transition hover:text-red-700">View all -></a>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($featured as $property)
                            <a href="{{ route('properties.show', $property->id) }}"
                                class="group cursor-pointer overflow-hidden rounded-xl border border-slate-200 bg-white transition-all hover:-translate-y-0.5 hover:shadow-lg">
                                <div class="relative h-44 overflow-hidden">
                                    <div class="h-full w-full bg-slate-200 bg-cover bg-center transition-transform duration-300 group-hover:scale-105"
                                        style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}">
                                    </div>
                                    <div
                                        class="absolute left-2 top-2 rounded-md bg-amber-400 px-2 py-0.5 text-[11px] font-semibold text-white">
                                        Featured</div>
                                    <div
                                        class="absolute right-2 top-2 rounded-md bg-white/90 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                        {{ ucfirst($property->property_type) }}</div>
                                </div>
                                <div class="p-3">
                                    <h3 class="text-[14px] font-semibold leading-[1.3] text-slate-900">
                                        {{ $property->title }}</h3>
                                    <div class="mt-1 text-[12px] text-slate-500">{{ $property->area }},
                                        {{ $property->district }}</div>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-[15px] font-bold text-red-600">NPR
                                            {{ number_format($property->price) }}</span>
                                        <div class="text-[11px] text-slate-400">Preview</div>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2">
                                        <div class="text-[11px] text-slate-500">
                                            @if ($property->bedrooms)
                                                {{ $property->bedrooms }} Bed
                                            @endif
                                            @if ($property->bathrooms)
                                                @if ($property->bedrooms)
                                                    |
                                                @endif {{ $property->bathrooms }} Bath
                                            @endif
                                        </div>
                                        <div
                                            class="flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <circle cx="12" cy="12" r="9"></circle>
                                                <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5">
                                                </path>
                                            </svg>
                                            2 coins to view
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="mb-12">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h2 class="text-[22px] font-bold text-slate-900">Latest Listings</h2>
                            <p class="text-[13px] text-slate-500">Fresh properties added recently</p>
                        </div>
                        <a href="{{ route('properties.index') }}"
                            class="text-[13px] font-semibold text-red-600 transition hover:text-red-700">View all -></a>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($latest as $property)
                            <a href="{{ route('properties.show', $property->id) }}"
                                class="group cursor-pointer overflow-hidden rounded-xl border border-slate-200 bg-white transition-all hover:-translate-y-0.5 hover:shadow-lg">
                                <div class="relative h-44 overflow-hidden">
                                    <div class="h-full w-full bg-slate-200 bg-cover bg-center transition-transform duration-300 group-hover:scale-105"
                                        style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}">
                                    </div>
                                    <div
                                        class="absolute right-2 top-2 rounded-md bg-white/90 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                        {{ ucfirst($property->property_type) }}</div>
                                </div>
                                <div class="p-3">
                                    <h3 class="text-[14px] font-semibold leading-[1.3] text-slate-900">
                                        {{ $property->title }}</h3>
                                    <div class="mt-1 text-[12px] text-slate-500">{{ $property->area }},
                                        {{ $property->district }}</div>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-[15px] font-bold text-red-600">NPR
                                            {{ number_format($property->price) }}</span>
                                        <div class="text-[11px] text-slate-400">New</div>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2">
                                        <div class="text-[11px] text-slate-400">Recently added</div>
                                        <div
                                            class="flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="9"></circle>
                                                <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5">
                                                </path>
                                            </svg>
                                            2 coins to view
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="mb-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-8 text-white">
                    <div class="mb-8 text-center">
                        <h2 class="text-[24px] font-bold text-white">How It Works</h2>
                        <p class="text-[14px] text-slate-400">Simple, transparent, pay-as-you-go</p>
                    </div>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        @foreach ([['01', 'Register & Get Free Coins', 'Sign up for free and instantly receive 5 welcome coins to get started.', 'text-emerald-400', 'check'], ['02', 'Browse or List Properties', 'Browse for free. Use coins to view full details, contact owners, or list your own property.', 'text-blue-400', 'search'], ['03', 'Buy More Coins Anytime', 'Need more coins? Top up instantly via eSewa or Khalti. No expiry, no lock-in.', 'text-amber-400', 'coin']] as $item)
                            <div class="text-center">
                                <div
                                    class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 {{ $item[3] }}">
                                    @if ($item[4] === 'check')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="m5 13 4 4L19 7"></path>
                                        </svg>
                                    @elseif ($item[4] === 'search')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="11" cy="11" r="7"></circle>
                                            <path d="m20 20-3.5-3.5"></path>
                                        </svg>
                                    @else
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5">
                                            </path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="mb-1 text-[12px] font-semibold text-slate-500">STEP {{ $item[0] }}</div>
                                <h3 class="text-[15px] font-semibold text-white">{{ $item[1] }}</h3>
                                <p class="mt-2 text-[13px] text-slate-400">{{ $item[2] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mb-12">
                    <div class="mb-6 text-center">
                        <h2 class="text-[22px] font-bold text-slate-900">What Each Action Costs</h2>
                        <p class="text-[13px] text-slate-500">Transparent pricing - no surprises</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                        @foreach ($actionCosts as [$label, $cost])
                            <div
                                class="rounded-xl border border-slate-200 bg-white p-4 text-center transition-shadow hover:shadow-md">
                                <div
                                    class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5"></path>
                                    </svg>
                                </div>
                                <div class="text-[20px] font-extrabold text-amber-600">{{ $cost }}</div>
                                <div class="text-[10px] font-semibold text-amber-400">COINS</div>
                                <div class="mt-1 text-[11px] text-slate-600">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mb-12">
                    <div class="mb-6 text-center">
                        <h2 class="text-[22px] font-bold text-slate-900">Coin Packages</h2>
                        <p class="text-[13px] text-slate-500">Top up your coin wallet - more coins, more savings</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($packages as $index => $package)
                            @php $isPopular = $index === 'standard'; @endphp
                            <a href="{{ route('wallet.show', ['package' => $index]) }}"
                                class="relative cursor-pointer rounded-xl border-2 p-5 text-center transition-all hover:shadow-lg {{ $isPopular ? 'border-red-500 bg-white shadow-md shadow-red-100' : 'border-slate-200 bg-white' }}">
                                @if ($isPopular)
                                    <div
                                        class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-red-600 px-3 py-0.5 text-[10px] font-bold text-white">
                                        MOST POPULAR</div>
                                @endif
                                <div
                                    class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-500">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M15 9.5a3.5 3.5 0 0 0-3-1.5 3.5 3.5 0 0 0 0 7 3.5 3.5 0 0 0 3-1.5"></path>
                                    </svg>
                                </div>
                                <div class="text-[22px] font-extrabold text-slate-900">{{ $package['coins'] }}</div>
                                <div class="text-[12px] text-slate-500">{{ $package['name'] }} Pack</div>
                                <div class="mt-2 text-[18px] font-bold text-slate-900">NPR {{ $package['price'] }}</div>
                                <div
                                    class="mt-3 rounded-lg px-4 py-2 text-sm {{ $isPopular ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                    Buy Now</div>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-2xl bg-red-600 p-8 text-center text-white">
                    <h2 class="mb-2 text-[24px] font-bold text-white">Ready to Get Started?</h2>
                    <p class="mb-6 text-[14px] text-red-100">Join 12,500+ users already using {{ $appBranding['company_name'] }}. Get 5 free
                        coins on signup!</p>
                    <div class="flex flex-col justify-center gap-3 sm:flex-row">
                        <a href="{{ route('auth.register.form') }}"
                            class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-red-600 transition hover:bg-red-50">Sign
                            Up Free</a>
                        <a href="{{ route('properties.index') }}"
                            class="rounded-xl border border-red-500 bg-red-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-800">Browse
                            Properties</a>
                    </div>
                </section>
            </div>
        </section>
    </div>
@endsection
