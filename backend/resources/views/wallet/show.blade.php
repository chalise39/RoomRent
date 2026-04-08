@extends('layouts.app', ['title' => 'Buy Coins'])

@section('content')
    @php
        $selectedPackage = request('package', 'standard');
        if (!array_key_exists($selectedPackage, $packages)) {
            $selectedPackage = array_key_first($packages);
        }
        $selectedGateway = request('gateway', 'esewa');
        if (!array_key_exists($selectedGateway, $gateways)) {
            $selectedGateway = array_key_first($gateways);
        }
        $package = $packages[$selectedPackage];
        $totalCoins = (int) $package['coins'];
        $actionCosts = [
            ['List Property', app(\App\Services\MarketplaceService::class)->monetizationLabel('list_property', 5, $user)],
            ['View Details', app(\App\Services\MarketplaceService::class)->monetizationLabel('view_details', 2, $user)],
            ['Contact Owner', app(\App\Services\MarketplaceService::class)->monetizationLabel('contact_owner', 3, $user)],
            ['Boost Listing', app(\App\Services\MarketplaceService::class)->shouldChargeFeature('boost_listing', $user) ? '10-20 coins' : 'Free'],
            ['Edit Property', app(\App\Services\MarketplaceService::class)->monetizationLabel('edit_property', 2, $user)],
            ['Refresh Listing', app(\App\Services\MarketplaceService::class)->monetizationLabel('refresh_listing', 3, $user)],
        ];
        $gatewayMeta = [
            'esewa' => ['name' => 'eSewa', 'desc' => "Nepal's most popular digital wallet", 'classes' => 'bg-green-50 border-green-300'],
            'khalti' => ['name' => 'Khalti', 'desc' => 'Fast & secure mobile payments', 'classes' => 'bg-purple-50 border-purple-300'],
        ];
    @endphp

    <div class="mx-auto max-w-5xl py-8">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-500"><x-icon name="coin" class="h-7 w-7" /></div>
            <h1 class="mb-2 text-[28px] font-bold text-slate-900">Buy Coins</h1>
            <p class="text-[14px] text-slate-500">
                Use coins for all platform actions. No expiry, no lock-in.<br>
                Current balance: <strong class="text-amber-600">{{ number_format($user->coin_balance) }} coins</strong>
            </p>
        </div>

        <div class="mb-8 rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h2 class="mb-4 text-center text-[16px] font-semibold text-slate-900">What Can You Do With Coins?</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($actionCosts as [$label, $cost])
                    <div class="rounded-xl border border-slate-200 bg-white p-3 text-center">
                        <div class="text-[20px] font-extrabold text-amber-500">{{ str_contains((string) $cost, ' ') ? explode(' ', (string) $cost)[0] : $cost }}</div>
                        <div class="text-[9px] font-semibold text-amber-400">{{ str_contains(strtolower((string) $cost), 'free') ? 'NOW' : 'ACCESS' }}</div>
                        <div class="mt-1 text-[11px] text-slate-600">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <h2 class="mb-4 text-[20px] font-bold text-slate-900">Choose a Package</h2>
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($packages as $key => $item)
                @php
                    $isSelected = $selectedPackage === $key;
                    $total = (int) $item['coins'];
                    $badgeClasses = match ($key) {
                        'starter' => 'bg-slate-100 text-slate-600',
                        'standard' => 'bg-red-100 text-red-600',
                        'premium' => 'bg-amber-100 text-amber-700',
                        default => 'bg-emerald-100 text-emerald-700',
                    };
                @endphp
                <a href="{{ route('wallet.show', ['package' => $key, 'gateway' => $selectedGateway]) }}" class="relative rounded-2xl border-2 p-5 transition-all hover:shadow-md {{ $isSelected ? 'border-red-500 bg-red-50 shadow-md shadow-red-100' : 'border-slate-200 bg-white' }}">
                    @if (! empty($item['badge']))
                        <div class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-red-600 px-3 py-0.5 text-[10px] font-bold text-white">
                            {{ strtoupper($item['badge']) }}
                        </div>
                    @endif
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 {{ $isSelected ? 'border-red-500 bg-red-500' : 'border-slate-300' }}">
                            @if ($isSelected)
                                <div class="h-2 w-2 rounded-full bg-white"></div>
                            @endif
                        </div>
                        <div class="rounded-md px-2 py-0.5 text-[10px] font-bold {{ $badgeClasses }}">{{ strtoupper($item['name']) }}</div>
                    </div>
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-500">
                        <x-icon name="coin" class="h-6 w-6" />
                    </div>
                    <div class="text-[28px] font-extrabold text-slate-900">{{ $total }}</div>
                    <div class="text-[12px] text-slate-500">coins</div>
                    <div class="mt-3 border-t border-slate-200 pt-3">
                        <div class="text-[22px] font-bold text-slate-900">NPR {{ $item['price'] }}</div>
                        <div class="text-[11px] text-slate-400">Approx NPR {{ max(1, round($item['price'] / max(1, $total))) }} per coin</div>
                    </div>
                    @if (! empty($item['description']))
                        <div class="mt-2 rounded-lg bg-emerald-50 px-2 py-1 text-[11px] text-emerald-700">{{ $item['description'] }}</div>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="mb-4 text-[18px] font-semibold text-slate-900">Payment Method</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($gateways as $key => $label)
                    @php $meta = $gatewayMeta[$key] ?? ['name' => $label, 'desc' => '', 'classes' => 'border-slate-200 bg-white', 'dot' => 'G']; @endphp
                    <a href="{{ route('wallet.show', ['package' => $selectedPackage, 'gateway' => $key]) }}" class="flex items-center gap-3 rounded-xl border-2 p-4 transition-all {{ $selectedGateway === $key ? $meta['classes'] : 'border-slate-200 bg-white' }}">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $selectedGateway === $key ? '' : 'bg-slate-100' }}">
                            <x-icon name="coin" class="h-5 w-5 {{ $key === 'esewa' ? 'text-green-600' : 'text-purple-600' }}" />
                        </div>
                        <div class="flex-1">
                            <div class="text-[14px] font-semibold text-slate-900">{{ $meta['name'] }}</div>
                            <div class="text-[12px] text-slate-500">{{ $meta['desc'] }}</div>
                        </div>
                        <div class="flex h-5 w-5 items-center justify-center rounded-full border-2 {{ $selectedGateway === $key ? 'border-red-500 bg-red-500' : 'border-slate-300' }}">
                            @if ($selectedGateway === $key)
                                <div class="h-2 w-2 rounded-full bg-white"></div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="mb-4 text-[18px] font-semibold text-slate-900">Order Summary</h2>
            <div class="mb-4 space-y-2">
                <div class="flex justify-between text-[14px] text-slate-600">
                    <span>{{ $package['name'] }} Pack ({{ $package['coins'] }} coins)</span>
                    <span>NPR {{ $package['price'] }}</span>
                </div>
                <div class="border-t border-slate-100 pt-2 flex justify-between text-[16px] font-bold text-slate-900">
                    <span>Total</span>
                    <span>NPR {{ $package['price'] }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-slate-50 p-3 text-[12px] text-slate-500">
                <x-icon name="shield" class="h-4 w-4 text-emerald-500" />
                Your payment is secured and processed by {{ $gatewayMeta[$selectedGateway]['name'] ?? ucfirst($selectedGateway) }}. Coins are credited after verified success.
            </div>
        </div>

        <form method="POST" action="{{ route('wallet.purchase') }}">
            @csrf
            <input type="hidden" name="package" value="{{ $selectedPackage }}">
            <input type="hidden" name="gateway" value="{{ $selectedGateway }}">
            <button class="flex w-full items-center justify-center gap-3 rounded-xl bg-red-600 py-4 text-[16px] font-bold text-white shadow-lg shadow-red-200 transition hover:bg-red-700" type="submit">
                <x-icon name="coin" class="h-5 w-5" />
                Pay NPR {{ $package['price'] }} via {{ $gatewayMeta[$selectedGateway]['name'] ?? ucfirst($selectedGateway) }}
            </button>
        </form>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr,.9fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-[18px] font-semibold text-slate-900">Recent Payments</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($payments as $payment)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $payment->package_name }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ ucfirst($payment->gateway) }} | {{ $payment->coins_credited }} coins</div>
                            </div>
                            <span class="{{ $payment->status === 'completed' ? 'badge-completed' : ($payment->status === 'failed' ? 'badge-rejected' : 'badge-pending') }}">{{ $payment->status }}</span>
                        </div>
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">No payments yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-[18px] font-semibold text-slate-900">Wallet Activity</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($transactions->take(6) as $transaction)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ ucfirst($transaction->type) }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $transaction->description }}</div>
                            </div>
                            <span class="text-sm font-bold {{ $transaction->amount > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $transaction->amount > 0 ? '+' : '' }}{{ $transaction->amount }}</span>
                        </div>
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">No ledger entries yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
