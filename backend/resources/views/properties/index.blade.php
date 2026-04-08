@extends('layouts.app', ['title' => 'Browse Properties'])

@section('content')
    @php
        $viewMode = request('view', 'grid');
        $selectedType = request('property_type', 'All');
    @endphp

    <div class="py-6">
        <div class="mb-6">
            <h1 class="text-[24px] font-bold text-slate-900">Browse Properties</h1>
            <p class="text-[14px] text-slate-500">Showing {{ $properties->total() }} properties across Nepal</p>
        </div>

        <form method="GET" action="{{ route('properties.index') }}" class="mb-5 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 sm:flex-row">
            <div class="flex flex-1 items-center gap-2 rounded-lg bg-slate-50 px-3 py-2">
                <x-icon name="search" class="h-4 w-4 text-slate-400" />
                <input type="text" name="search" value="{{ $search }}" placeholder="Search location, property..." class="w-full bg-transparent text-[14px] text-slate-700 outline-none placeholder:text-slate-400">
            </div>
            <select name="district" class="rounded-lg border-0 bg-slate-50 px-3 py-2 text-[14px] text-slate-700 outline-none">
                <option value="">All Locations</option>
                @foreach ($districts as $district)
                    <option value="{{ $district }}" @selected(request('district') === $district)>{{ $district }}</option>
                @endforeach
            </select>
            <select class="rounded-lg border-0 bg-slate-50 px-3 py-2 text-[14px] text-slate-700 outline-none">
                <option>Any Price</option>
                <option>Under 50L</option>
                <option>50L - 1Cr</option>
                <option>1Cr - 2Cr</option>
                <option>Above 2Cr</option>
            </select>
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-slate-800" type="submit">Filters</button>
        </form>

        <div class="flex flex-col gap-5 lg:flex-row">
            <aside class="hidden w-60 shrink-0 lg:block">
                <div class="sticky top-24 rounded-xl border border-slate-200 bg-white p-4">
                    <h3 class="mb-3 text-[14px] font-semibold text-slate-900">Property Type</h3>
                    <div class="space-y-1">
                        @php $allCount = $properties->total(); @endphp
                        <a href="{{ route('properties.index', array_filter(array_merge(request()->except(['page', 'property_type']), ['view' => $viewMode]))) }}" class="block rounded-lg px-3 py-2 text-[13px] {{ !$selectedType || $selectedType === 'All' ? 'bg-red-50 font-semibold text-red-600' : 'text-slate-600 hover:bg-slate-50' }}">
                            All <span class="float-right text-[11px] text-slate-400">{{ $allCount }}</span>
                        </a>
                        @foreach ($types as $type)
                            <a href="{{ route('properties.index', array_filter(array_merge(request()->except('page'), ['property_type' => $type, 'view' => $viewMode]))) }}" class="block rounded-lg px-3 py-2 text-[13px] {{ request('property_type') === $type ? 'bg-red-50 font-semibold text-red-600' : 'text-slate-600 hover:bg-slate-50' }}">
                                {{ ucfirst($type) }}
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h3 class="mb-3 text-[14px] font-semibold text-slate-900">Price Range</h3>
                        <input type="range" class="w-full accent-red-600" min="0" max="100" value="80">
                        <div class="mt-2 flex justify-between text-[11px] text-slate-500">
                            <span>NPR 0</span>
                            <span>NPR 5Cr</span>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h3 class="mb-3 text-[14px] font-semibold text-slate-900">Features</h3>
                        <div class="space-y-2">
                            @foreach (['Parking', 'Lift', '24/7 Water', 'Garden', 'Security'] as $feature)
                                <label class="flex items-center gap-2 text-[13px] text-slate-600">
                                    <input type="checkbox" class="rounded accent-red-600">
                                    <span>{{ $feature }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex-1">
                <div class="mb-4 flex items-center justify-between">
                    <span class="text-[13px] text-slate-600"><strong>{{ $properties->total() }}</strong> properties found</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('properties.index', array_filter(array_merge(request()->except('page'), ['view' => 'grid']))) }}" class="rounded-lg p-2 {{ $viewMode === 'grid' ? 'bg-red-50 text-red-600' : 'text-slate-400 hover:bg-slate-100' }}"><x-icon name="building" class="h-4 w-4" /></a>
                        <a href="{{ route('properties.index', array_filter(array_merge(request()->except('page'), ['view' => 'list']))) }}" class="rounded-lg p-2 {{ $viewMode === 'list' ? 'bg-red-50 text-red-600' : 'text-slate-400 hover:bg-slate-100' }}"><x-icon name="home" class="h-4 w-4" /></a>
                    </div>
                </div>

                @if ($viewMode === 'list')
                    <div class="space-y-3">
                        @forelse ($properties as $property)
                            <a href="{{ route('properties.show', $property->id) }}" class="flex overflow-hidden rounded-xl border border-slate-200 bg-white transition-all hover:shadow-md">
                                <div class="w-40 shrink-0 overflow-hidden sm:w-56">
                                    <div class="h-full min-h-[170px] w-full bg-slate-200 bg-cover bg-center" style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}"></div>
                                </div>
                                <div class="flex-1 p-4">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-[15px] font-semibold text-slate-900">{{ $property->title }}</h3>
                                            <div class="mt-1 text-[12px] text-slate-500">{{ $property->area }}, {{ $property->district }}</div>
                                        </div>
                                        <span class="text-[17px] font-bold text-red-600">NPR {{ number_format($property->price) }}</span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ ($property->availability_status ?? 'available') === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                            {{ str(($property->availability_status ?? 'available'))->headline() }}
                                        </span>
                                    </div>
                                    <div class="mt-2 text-[12px] text-slate-500">
                                        @if ($property->bedrooms) {{ $property->bedrooms }} Bed @endif
                                        @if ($property->bathrooms) | {{ $property->bathrooms }} Bath @endif
                                    </div>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-[11px] text-slate-400">Preview listing</span>
                                        <span class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700"><x-icon name="coin" class="h-3 w-3" />2 coins to view</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">No properties match your filters.</div>
                        @endforelse
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @forelse ($properties as $property)
                            <a href="{{ route('properties.show', $property->id) }}" class="group cursor-pointer overflow-hidden rounded-xl border border-slate-200 bg-white transition-all hover:-translate-y-0.5 hover:shadow-lg">
                                <div class="relative h-44 overflow-hidden">
                                    <div class="h-full w-full bg-slate-200 bg-cover bg-center transition-transform duration-300 group-hover:scale-105" style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}"></div>
                                    <div class="absolute right-2 top-2 rounded-md bg-white/90 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ ucfirst($property->property_type) }}</div>
                                    <div class="absolute left-2 top-2 rounded-md px-2 py-0.5 text-[11px] font-semibold {{ ($property->availability_status ?? 'available') === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-900/85 text-white' }}">
                                        {{ str(($property->availability_status ?? 'available'))->headline() }}
                                    </div>
                                </div>
                                <div class="p-3">
                                    <h3 class="text-[14px] font-semibold text-slate-900">{{ $property->title }}</h3>
                                    <div class="mt-1 text-[12px] text-slate-500">{{ $property->area }}, {{ $property->district }}</div>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-[15px] font-bold text-red-600">NPR {{ number_format($property->price) }}</span>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2">
                                        <span class="text-[11px] text-slate-400">Preview</span>
                                        <span class="inline-flex items-center gap-1 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700"><x-icon name="coin" class="h-3 w-3" />2 coins</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500 sm:col-span-2 xl:col-span-3">No properties match your filters.</div>
                        @endforelse
                    </div>
                @endif

                <div class="mt-8">{{ $properties->links() }}</div>
            </div>
        </div>
    </div>
@endsection
