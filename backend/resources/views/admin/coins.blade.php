@extends('layouts.app', ['title' => 'Coin Management'])

@section('content')
    <div class="space-y-6 px-4 py-6 sm:px-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-[12px] font-medium text-slate-500">Coins in circulation</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($summary['totalCoins']) }}</div>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-[12px] font-medium text-slate-500">Active wallets</div>
                <div class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($summary['activeWallets']) }}</div>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-[12px] font-medium text-slate-500">Coins credited</div>
                <div class="mt-2 text-3xl font-bold text-emerald-600">{{ number_format($summary['coinCredits']) }}</div>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-[12px] font-medium text-slate-500">Coins spent</div>
                <div class="mt-2 text-3xl font-bold text-red-600">{{ number_format($summary['coinDebits']) }}</div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.1fr,.9fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Coin Package Catalog</h2>
                        <p class="text-sm text-slate-500">Create and maintain every package used on the buy coins page.</p>
                    </div>
                    <div class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $packages->count() }} packages
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach ($packages as $package)
                        <a
                            href="{{ route('admin.coins.index', ['package' => $package->id, 'selected' => $selectedUser->id ?? null, 'q' => $search ?: null]) }}"
                            class="flex items-center justify-between rounded-2xl border px-4 py-4 transition {{ $selectedPackage && $selectedPackage->id === $package->id ? 'border-red-200 bg-red-50' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}"
                        >
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-500">
                                    <x-icon name="coin" class="h-5 w-5" />
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <div class="text-sm font-semibold text-slate-900">{{ $package->name }}</div>
                                        @if ($package->badge)
                                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold text-red-600">{{ $package->badge }}</span>
                                        @endif
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $package->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                        </span>
                                    </div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $package->description ?: 'No package description added yet.' }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-slate-900">{{ number_format($package->coins) }} coins</div>
                                <div class="text-xs text-slate-500">NPR {{ number_format($package->price) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Edit package</div>
                        @if ($selectedPackage)
                            <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $selectedPackage->name }}</h2>
                            <p class="text-sm text-slate-500">Update the live package details used by buyers.</p>
                        @else
                            <h2 class="mt-2 text-xl font-semibold text-slate-900">No package selected</h2>
                        @endif
                    </div>

                    @if ($selectedPackage)
                        <form method="POST" action="{{ route('admin.coin-packages.update', $selectedPackage->id) }}" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Slug</label>
                                    <input name="slug" value="{{ old('slug', $selectedPackage->slug) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Name</label>
                                    <input name="name" value="{{ old('name', $selectedPackage->name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Coins</label>
                                    <input name="coins" type="number" min="1" value="{{ old('coins', $selectedPackage->coins) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Price (NPR)</label>
                                    <input name="price" type="number" min="1" value="{{ old('price', $selectedPackage->price) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Badge</label>
                                    <input name="badge" value="{{ old('badge', $selectedPackage->badge) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100">
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Sort Order</label>
                                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $selectedPackage->sort_order) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100">
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Description</label>
                                <textarea name="description" rows="3" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100">{{ old('description', $selectedPackage->description) }}</textarea>
                            </div>

                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input name="is_active" type="checkbox" value="1" {{ old('is_active', $selectedPackage->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                Active package
                            </label>

                            <button class="rounded-2xl bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700" type="submit">
                                Save Package
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.coin-packages.status', $selectedPackage->id) }}" class="mt-3">
                            @csrf
                            <button class="rounded-2xl border border-slate-200 bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200" type="submit">
                                {{ $selectedPackage->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    @endif
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Create package</div>
                        <h2 class="mt-2 text-xl font-semibold text-slate-900">Add New Coin Package</h2>
                    </div>

                    <form method="POST" action="{{ route('admin.coin-packages.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Slug</label>
                                <input name="slug" placeholder="growth-pack" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Name</label>
                                <input name="name" placeholder="Growth Pack" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Coins</label>
                                <input name="coins" type="number" min="1" placeholder="40" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Price (NPR)</label>
                                <input name="price" type="number" min="1" placeholder="300" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" required>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Badge</label>
                                <input name="badge" placeholder="Best Seller" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Sort Order</label>
                                <input name="sort_order" type="number" min="0" value="0" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100">
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Description</label>
                            <textarea name="description" rows="3" placeholder="Who this package is best for" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"></textarea>
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input name="is_active" type="checkbox" value="1" checked class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                            Active immediately
                        </label>
                        <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">
                            Create Coin Package
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.3fr,.9fr]">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Wallet Directory</h2>
                        <p class="text-sm text-slate-500">Search users and inspect their coin balances.</p>
                    </div>
                    <form method="GET" action="{{ route('admin.coins.index') }}" class="w-full max-w-sm">
                        @if ($selectedPackage)
                            <input type="hidden" name="package" value="{{ $selectedPackage->id }}">
                        @endif
                        <input
                            name="q"
                            value="{{ $search }}"
                            placeholder="Search name, email, or phone"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                        >
                    </form>
                </div>

                <div class="space-y-3">
                    @foreach ($users as $user)
                        <a
                            href="{{ route('admin.coins.index', ['package' => $selectedPackage->id ?? null, 'selected' => $user->id, 'q' => $search ?: null]) }}"
                            class="flex items-center justify-between rounded-2xl border px-4 py-3 transition {{ $selectedUser && $selectedUser->id === $user->id ? 'border-red-200 bg-red-50' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}"
                        >
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $user->full_name }}</div>
                                <div class="text-xs text-slate-500">{{ $user->email }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold {{ $user->coin_balance > 0 ? 'text-amber-600' : 'text-slate-700' }}">
                                    {{ number_format($user->coin_balance) }} coins
                                </div>
                                <div class="text-xs text-slate-500">{{ number_format($user->coin_events) }} events</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    @if ($selectedUser)
                        <div class="mb-5">
                            <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Selected wallet</div>
                            <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $selectedUser->full_name }}</h2>
                            <p class="text-sm text-slate-500">{{ $selectedUser->email }} · {{ $selectedUser->phone }}</p>
                        </div>

                        <div class="mb-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="text-xs text-slate-500">Balance</div>
                                <div class="mt-1 text-2xl font-bold text-amber-600">{{ number_format($selectedUser->coin_balance) }}</div>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="text-xs text-slate-500">Net change</div>
                                <div class="mt-1 text-2xl font-bold {{ $selectedUser->net_coin_change >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ number_format($selectedUser->net_coin_change) }}
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.users.adjust-coins', $selectedUser->id) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Adjustment amount</label>
                                <input
                                    name="amount"
                                    type="number"
                                    placeholder="Use negative value to deduct"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    required
                                >
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Reason</label>
                                <textarea
                                    name="reason"
                                    rows="3"
                                    placeholder="Explain why this wallet is being adjusted"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    required
                                ></textarea>
                            </div>
                            <button class="w-full rounded-2xl bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700" type="submit">
                                Apply Coin Adjustment
                            </button>
                        </form>
                    @else
                        <div class="text-sm text-slate-500">Select a user to manage wallet activity.</div>
                    @endif
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Recent Coin Activity</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($recentTransactions as $tx)
                            <div class="rounded-2xl border border-slate-200 px-4 py-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-medium text-slate-900">{{ $tx->description ?: ucfirst(str_replace('_', ' ', $tx->type)) }}</div>
                                        <div class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($tx->created_at)->format('M d, Y h:i A') }}</div>
                                    </div>
                                    <div class="text-sm font-bold {{ $tx->amount >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ $tx->amount >= 0 ? '+' : '' }}{{ number_format($tx->amount) }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-slate-500">No recent wallet events.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
