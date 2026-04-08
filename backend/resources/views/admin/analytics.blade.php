@extends('layouts.app', ['title' => 'Admin Analytics'])

@section('content')
    @php
        $kpiCards = [
            ['label' => 'Monthly Revenue', 'value' => 'NPR '.number_format($kpis['monthlyRevenue']), 'change' => '+19.4%', 'up' => true, 'icon' => 'coin', 'classes' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'New Users', 'value' => number_format($kpis['newUsers']), 'change' => '+26.5%', 'up' => true, 'icon' => 'home', 'classes' => 'bg-blue-50 text-blue-600'],
            ['label' => 'Active Listings', 'value' => number_format($kpis['activeListings']), 'change' => '+8.2%', 'up' => true, 'icon' => 'building', 'classes' => 'bg-violet-50 text-violet-600'],
            ['label' => 'Coin Transactions', 'value' => number_format($kpis['coinTransactions']), 'change' => '+31.2%', 'up' => true, 'icon' => 'coin', 'classes' => 'bg-amber-50 text-amber-600'],
            ['label' => 'Approval Rate', 'value' => $kpis['approvalRate'].'%', 'change' => '+1.2%', 'up' => true, 'icon' => 'info', 'classes' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Churn Rate', 'value' => $kpis['churnRate'].'%', 'change' => '-0.5%', 'up' => false, 'icon' => 'heart', 'classes' => 'bg-red-50 text-red-600'],
        ];
        $maxRevenue = max(1, (float) $monthlyRevenue->max(fn ($point) => $point['coin_sales'] + $point['boosts']));
        $maxActiveUsers = max(1, (int) $userGrowth->max('active'));
        $totalProperties = max(1, (int) $typeDistribution->sum('total'));
        $maxPackageSales = max(1, (int) $packagePerformance->max('sales'));
        $maxLocationListings = max(1, (int) $locationStats->max('listings'));
        $packageColors = ['#94a3b8', '#dc2626', '#f59e0b', '#16a34a', '#7c3aed'];
        $locationColors = ['bg-red-500', 'bg-blue-500', 'bg-emerald-500', 'bg-amber-500', 'bg-purple-500'];
    @endphp

    <section class="space-y-6 p-4 sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-[20px] font-bold text-slate-900">Analytics & Reports</h1>
                <p class="text-[13px] text-slate-500">Platform performance - {{ now()->format('F Y') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <select class="rounded-2xl border border-slate-200 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none">
                    <option>Last 6 months</option>
                    <option>Last 30 days</option>
                    <option>This year</option>
                </select>
                <button class="rounded-2xl bg-red-600 px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-red-700" type="button">Export CSV</button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($kpiCards as $card)
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-2xl {{ $card['classes'] }}"><x-icon :name="$card['icon']" class="h-4 w-4" /></div>
                    <p class="text-[18px] font-bold text-slate-900">{{ $card['value'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $card['label'] }}</p>
                    <div class="mt-1 text-[11px] font-semibold {{ $card['up'] ? 'text-emerald-600' : 'text-red-500' }}">{{ $card['change'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="mb-4 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-[16px] font-semibold text-slate-900">Revenue Breakdown</h2>
                    <p class="text-[12px] text-slate-500">Coin sales vs. boost revenue</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-red-500"></span>Coin Sales</span>
                    <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-amber-400"></span>Boosts</span>
                </div>
            </div>
            <div class="flex h-[240px] items-end gap-4 overflow-x-auto">
                @foreach ($monthlyRevenue as $point)
                    <div class="flex min-w-[72px] flex-1 flex-col items-center justify-end gap-3">
                        <div class="flex w-full max-w-[56px] flex-col justify-end gap-1.5">
                            <div class="rounded-b-md rounded-t-lg bg-amber-400" style="height: {{ max(10, (int) round(($point['boosts'] / $maxRevenue) * 150)) }}px;"></div>
                            <div class="rounded-b-md rounded-t-lg bg-red-600" style="height: {{ max(10, (int) round(($point['coin_sales'] / $maxRevenue) * 150)) }}px;"></div>
                        </div>
                        <div class="text-[12px] text-slate-400">{{ $point['month'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-1 text-[16px] font-semibold text-slate-900">User Growth</h2>
                <p class="mb-4 text-[12px] text-slate-500">New vs. active users per month</p>
                <div class="space-y-4">
                    @foreach ($userGrowth as $point)
                        <div class="grid grid-cols-[44px,1fr] items-center gap-3">
                            <div class="text-[11px] text-slate-400">{{ $point['month'] }}</div>
                            <div class="space-y-1.5">
                                <div class="h-2 rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-blue-600" style="width: {{ max(8, ($point['active'] / $maxActiveUsers) * 100) }}%;"></div>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ max(8, ($point['new'] / $maxActiveUsers) * 100) }}%;"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 flex gap-4 text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>Active Users</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>New Users</span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-1 text-[16px] font-semibold text-slate-900">Property Type Distribution</h2>
                <p class="mb-4 text-[12px] text-slate-500">Breakdown of all active listings</p>
                <div class="space-y-3">
                    @foreach ($typeDistribution as $index => $type)
                        @php
                            $percent = round(($type->total / $totalProperties) * 100);
                            $barColor = $packageColors[$index % count($packageColors)];
                        @endphp
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex min-w-0 flex-1 items-center gap-2">
                                <span class="h-3 w-3 rounded-sm" style="background: {{ $barColor }}"></span>
                                <span class="text-[12px] text-slate-700">{{ ucfirst($type->property_type) }}</span>
                            </div>
                            <span class="text-[12px] font-semibold text-slate-900">{{ $percent }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-4 text-[16px] font-semibold text-slate-900">Coin Package Performance</h2>
                <div class="space-y-3">
                    @foreach ($packagePerformance as $index => $package)
                        <div>
                            <div class="mb-1 flex items-center justify-between gap-3">
                                <span class="text-[13px] font-medium text-slate-700">{{ $package->package_name }} Pack</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-[11px] text-slate-500">{{ $package->sales }} sales</span>
                                    <span class="text-[13px] font-semibold text-slate-900">NPR {{ number_format($package->revenue) }}</span>
                                </div>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full" style="width: {{ ($package->sales / $maxPackageSales) * 100 }}%; background: {{ $packageColors[$index % count($packageColors)] }};"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-4 text-[16px] font-semibold text-slate-900">Top Locations by Listings</h2>
                <div class="space-y-3">
                    @foreach ($locationStats as $index => $location)
                        <div class="flex items-center gap-3">
                            <div class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-500">{{ $index + 1 }}</div>
                            <div class="flex-1">
                                <div class="mb-1 flex items-center justify-between gap-3">
                                    <span class="text-[13px] font-medium text-slate-700">{{ $location->district }}</span>
                                    <span class="text-[11px] text-slate-500">{{ $location->listings }} listings</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $locationColors[$index % count($locationColors)] }}" style="width: {{ ($location->listings / $maxLocationListings) * 100 }}%;"></div>
                                </div>
                            </div>
                            <span class="shrink-0 text-[12px] font-semibold text-slate-900">{{ number_format($location->listings) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
