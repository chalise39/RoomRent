@extends('layouts.app', ['title' => 'User Dashboard'])

@section('content')
    @php
        $activeTab = request('tab', 'Overview');
        $tabs = ['Overview', 'My Properties', 'Coin Wallet', 'Favorites', 'Notifications'];
        $overviewStats = [
            ['label' => 'Active Listings', 'value' => $myProperties->where('status', 'approved')->count(), 'classes' => 'bg-red-50 text-red-600', 'note' => '+1 this week', 'icon' => 'building'],
            ['label' => 'Coin Balance', 'value' => $walletSummary['coinBalance'], 'classes' => 'bg-amber-50 text-amber-600', 'note' => $walletSummary['totalSpent'].' spent', 'icon' => 'coin'],
            ['label' => 'Total Views', 'value' => $totalPropertyViews, 'classes' => 'bg-blue-50 text-blue-600', 'note' => 'Across your listings', 'icon' => 'search'],
            ['label' => 'Saved Properties', 'value' => $walletSummary['savedProperties'], 'classes' => 'bg-pink-50 text-pink-600', 'note' => 'Favorite matches', 'icon' => 'heart'],
        ];
    @endphp

    <div class="py-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-[24px] font-bold text-slate-900">My Dashboard</h1>
                <p class="text-[14px] text-slate-500">Welcome back, <strong>{{ $user?->full_name ?? 'User' }}</strong></p>
            </div>
            <a href="{{ route('wallet.show') }}" class="flex items-center gap-2 rounded-xl bg-amber-400 px-4 py-2.5 text-[14px] font-semibold text-white transition hover:bg-amber-500">
                <x-icon name="coin" class="h-4 w-4" />
                {{ number_format($walletSummary['coinBalance']) }} Coins - Top Up
            </a>
        </div>

        <div class="mb-6 flex gap-1 overflow-x-auto rounded-xl bg-slate-100 p-1">
            @foreach ($tabs as $tab)
                <a href="{{ route('dashboard', ['tab' => $tab]) }}" class="shrink-0 rounded-lg px-4 py-2 text-[13px] transition-colors {{ $activeTab === $tab ? 'bg-white font-semibold text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    {{ $tab }}
                    @if ($tab === 'Notifications' && $notifications->count())
                        <span class="ml-1.5 rounded-full bg-red-500 px-1.5 py-0.5 text-[10px] text-white">{{ $notifications->count() }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        @if ($activeTab === 'Overview')
            <div>
                <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($overviewStats as $stat)
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['classes'] }}">
                                <x-icon :name="$stat['icon']" class="h-5 w-5" />
                            </div>
                            <div class="text-[24px] font-bold text-slate-900">{{ $stat['value'] }}</div>
                            <div class="text-[13px] text-slate-600">{{ $stat['label'] }}</div>
                            <div class="mt-1 text-[11px] text-slate-400">{{ $stat['note'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-[16px] font-semibold text-slate-900">My Properties</h2>
                            <a href="{{ route('dashboard', ['tab' => 'My Properties']) }}" class="text-[12px] font-semibold text-red-600">View all</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($myProperties->take(3) as $property)
                                <div class="flex items-center gap-3 rounded-xl p-3 transition-colors hover:bg-slate-50">
                                    <div class="h-12 w-14 rounded-lg bg-slate-200 bg-cover bg-center" style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}"></div>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[13px] font-semibold text-slate-800">{{ $property->title }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $property->area }}, {{ $property->district }}</div>
                                    </div>
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $property->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($property->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                        {{ strtoupper($property->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('properties.create') }}" class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-200 py-3 text-[13px] text-slate-400 transition hover:border-red-300 hover:text-red-500">
                            <x-icon name="plus" class="h-4 w-4" /> Add New Property ({{ $costs['list'] > 0 ? $costs['list'].' coins' : 'Free' }})
                        </a>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-[16px] font-semibold text-slate-900">Recent Coin Activity</h2>
                            <a href="{{ route('dashboard', ['tab' => 'Coin Wallet']) }}" class="text-[12px] font-semibold text-red-600">View all</a>
                        </div>
                        <div class="space-y-2">
                            @foreach ($recentTransactions->take(5) as $tx)
                                <div class="flex items-center justify-between py-2">
                                    <div class="flex items-center gap-2">
                                        <div class="rounded-md px-1.5 py-0.5 text-[10px] font-bold {{ $tx->amount > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $tx->amount > 0 ? '+' : '' }}{{ $tx->amount }}
                                        </div>
                                        <div>
                                            <div class="text-[12px] text-slate-700">{{ $tx->description ?: ucfirst($tx->type) }}</div>
                                            <div class="text-[11px] text-slate-400">{{ \Illuminate\Support\Carbon::parse($tx->created_at)->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($activeTab === 'My Properties')
            <div>
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-[18px] font-semibold text-slate-900">My Listings ({{ $myProperties->count() }})</h2>
                    <a href="{{ route('properties.create') }}" class="rounded-xl bg-red-600 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-red-700">Add Property</a>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($myProperties as $property)
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white transition-shadow hover:shadow-md">
                            <div class="relative h-40 overflow-hidden">
                                <div class="h-full w-full bg-slate-200 bg-cover bg-center" style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}"></div>
                                <div class="absolute left-2 top-2 rounded-md px-2 py-0.5 text-[10px] font-bold text-white {{ $property->status === 'approved' ? 'bg-emerald-500' : ($property->status === 'pending' ? 'bg-amber-500' : 'bg-red-500') }}">
                                    {{ strtoupper($property->status) }}
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-[14px] font-semibold text-slate-900">{{ $property->title }}</h3>
                                <p class="text-[12px] text-slate-500">{{ $property->area }}, {{ $property->district }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-[15px] font-bold text-red-600">NPR {{ number_format($property->price) }}</span>
                                    <span class="text-[11px] text-slate-400">{{ number_format($property->view_count ?? 0) }} views</span>
                                </div>
                                <div class="mt-2">
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ ($property->availability_status ?? 'available') === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ str(($property->availability_status ?? 'available'))->headline() }}
                                    </span>
                                </div>
                                @if ($property->status === 'approved')
                                    <div class="mt-3 flex gap-2">
                                        <a href="{{ route('properties.edit', $property->id) }}" class="flex-1 rounded-lg bg-slate-100 py-2 text-center text-[12px] text-slate-700 transition hover:bg-slate-200">Edit</a>
                                        @if (($property->availability_status ?? 'available') === 'inactive')
                                            <form method="POST" action="{{ route('properties.availability', $property->id) }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="availability_status" value="available">
                                                <input type="hidden" name="available_from" value="{{ $property->available_from }}">
                                                <input type="hidden" name="available_until" value="{{ $property->available_until }}">
                                                <button class="w-full rounded-lg bg-emerald-50 py-2 text-[12px] text-emerald-700 transition hover:bg-emerald-100" type="submit">
                                                    Reactivate
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('properties.boost', $property->id) }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="boost_type" value="featured">
                                                <button class="w-full rounded-lg bg-amber-50 py-2 text-[12px] text-amber-700 transition hover:bg-amber-100" type="submit">Boost</button>
                                            </form>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('properties.availability', $property->id) }}" class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-[1fr,1fr,auto]">
                                        @csrf
                                        <select name="availability_status" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-[12px] text-slate-700 outline-none">
                                            @foreach (app(\App\Services\MarketplaceService::class)->availabilityStatuses() as $value => $label)
                                                <option value="{{ $value }}" @selected(($property->availability_status ?? 'available') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <input type="datetime-local" name="available_until" value="{{ !empty($property->available_until) ? \Illuminate\Support\Carbon::parse($property->available_until)->format('Y-m-d\TH:i') : '' }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-[12px] text-slate-700 outline-none">
                                        <button class="rounded-lg bg-slate-900 px-3 py-2 text-[12px] font-semibold text-white" type="submit">Save</button>
                                    </form>
                                @elseif ($property->status === 'rejected')
                                    <div class="mt-2 rounded-lg bg-red-50 px-3 py-2 text-[11px] text-red-600">Rejected by admin review.</div>
                                @else
                                    <div class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-[11px] text-amber-700">Under review (24-48 hours)</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @elseif ($activeTab === 'Coin Wallet')
            <div>
                <div class="mb-6 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="mb-1 text-[13px] text-amber-100">Current Balance</p>
                            <div class="flex items-baseline gap-2">
                                <span class="text-[48px] font-extrabold">{{ number_format($walletSummary['coinBalance']) }}</span>
                                <span class="text-[18px] text-amber-200">coins</span>
                            </div>
                            <p class="mt-1 text-[12px] text-amber-100">Use coins for viewing, contacting, listing, editing, and boosts.</p>
                        </div>
                        <div class="text-right">
                            <div class="mb-2 rounded-xl bg-white/20 p-3">
                                <div class="text-[11px] text-amber-100">Total Purchased</div>
                                <div class="text-[18px] font-bold text-white">{{ number_format($walletSummary['totalPurchased']) }} coins</div>
                            </div>
                            <div class="rounded-xl bg-white/20 p-3">
                                <div class="text-[11px] text-amber-100">Total Spent</div>
                                <div class="text-[18px] font-bold text-white">{{ number_format($walletSummary['totalSpent']) }} coins</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('wallet.show') }}" class="mt-4 inline-block rounded-xl bg-white px-5 py-2.5 text-[13px] font-bold text-amber-600 transition hover:bg-amber-50">+ Buy More Coins</a>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="border-b border-slate-100 p-4">
                        <h2 class="text-[16px] font-semibold text-slate-900">Transaction History</h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentTransactions as $tx)
                            <div class="flex items-center justify-between px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full {{ $tx->amount > 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                                        {{ $tx->amount > 0 ? '+' : '-' }}
                                    </div>
                                    <div>
                                        <div class="text-[13px] font-medium text-slate-800">{{ $tx->description ?: ucfirst($tx->type) }}</div>
                                        <div class="text-[11px] text-slate-400">{{ \Illuminate\Support\Carbon::parse($tx->created_at)->format('M d, Y') }}</div>
                                    </div>
                                </div>
                                <span class="rounded-lg px-2 py-1 text-[13px] font-bold {{ $tx->amount > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $tx->amount > 0 ? '+' : '' }}{{ $tx->amount }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif ($activeTab === 'Favorites')
            <div>
                <h2 class="mb-4 text-[18px] font-semibold text-slate-900">Saved Properties ({{ $favorites->count() }})</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($favorites as $property)
                        <a href="{{ route('properties.show', $property->id) }}" class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition-shadow hover:shadow-md">
                            <div class="relative h-40 overflow-hidden">
                                <div class="h-full w-full bg-slate-200 bg-cover bg-center transition-transform duration-300 group-hover:scale-105" style="{{ $property->thumbnail ? "background-image:url('{$property->thumbnail}');" : '' }}"></div>
                                <div class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-red-500 text-white">
                                    <x-icon name="heart" class="h-4 w-4" />
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-[14px] font-semibold text-slate-900">{{ $property->title }}</h3>
                                <p class="text-[12px] text-slate-500">{{ $property->area }}, {{ $property->district }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-[15px] font-bold text-red-600">NPR {{ number_format($property->price) }}</span>
                                    <span class="rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-[11px] font-semibold text-amber-700">2 coins</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-white p-8 text-sm text-slate-500">No saved properties yet.</div>
                    @endforelse
                </div>
            </div>
        @else
            <div class="max-w-2xl">
                <h2 class="mb-4 text-[18px] font-semibold text-slate-900">Notifications</h2>
                <div class="space-y-3">
                    @forelse ($notifications as $note)
                        <div class="flex gap-3 rounded-xl border {{ str_contains(strtolower($note->title), 'approved') ? 'border-emerald-200' : (str_contains(strtolower($note->title), 'rejected') ? 'border-red-200' : 'border-slate-200') }} bg-white p-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ str_contains(strtolower($note->title), 'approved') ? 'bg-emerald-100 text-emerald-600' : (str_contains(strtolower($note->title), 'rejected') ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600') }}">
                                <x-icon name="info" class="h-4 w-4" />
                            </div>
                            <div class="flex-1">
                                <p class="text-[13px] text-slate-700">{{ $note->body }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ \Illuminate\Support\Carbon::parse($note->created_at)->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-500">No notifications yet.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
@endsection
