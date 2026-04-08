@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
        <section class="space-y-6 p-4 sm:p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="admin-label">Admin Workspace</div>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Overview</h1>
                    <p class="mt-2 text-sm text-slate-500">Admin dashboard for moderation, payment tracking, and growth signals.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.dashboard') }}#recent-activity" class="admin-chip">Notifications</a>
                    <a href="{{ route('admin.settings.index') }}" class="admin-chip">Settings</a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="stat-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-violet-50 text-violet-600"><x-icon name="home" class="h-5 w-5" /></div>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-bold text-emerald-600">+ live</span>
                    </div>
                    <div class="mt-5 text-[30px] font-semibold tracking-tight text-slate-900">{{ number_format(DB::table('users')->count()) }}</div>
                    <div class="mt-1 text-sm font-medium text-slate-700">Total users</div>
                    <div class="mt-2 text-xs text-slate-500">Registered accounts on platform</div>
                </div>
                <div class="stat-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-blue-50 text-blue-600"><x-icon name="building" class="h-5 w-5" /></div>
                        <span class="rounded-full bg-blue-50 px-2 py-1 text-[11px] font-bold text-blue-600">+ active</span>
                    </div>
                    <div class="mt-5 text-[30px] font-semibold tracking-tight text-slate-900">{{ number_format($metrics['approvedListings']) }}</div>
                    <div class="mt-1 text-sm font-medium text-slate-700">Active properties</div>
                    <div class="mt-2 text-xs text-slate-500">Approved public inventory</div>
                </div>
                <div class="stat-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="coin" class="h-5 w-5" /></div>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-bold text-emerald-600">today</span>
                    </div>
                    <div class="mt-5 text-[30px] font-semibold tracking-tight text-slate-900">NPR {{ number_format($metrics['revenue']) }}</div>
                    <div class="mt-1 text-sm font-medium text-slate-700">Revenue</div>
                    <div class="mt-2 text-xs text-slate-500">Completed payment volume</div>
                </div>
                <div class="stat-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-amber-600"><x-icon name="coin" class="h-5 w-5" /></div>
                        <span class="rounded-full bg-amber-50 px-2 py-1 text-[11px] font-bold text-amber-600">coins</span>
                    </div>
                    <div class="mt-5 text-[30px] font-semibold tracking-tight text-slate-900">{{ number_format(DB::table('payment_transactions')->sum('coins_credited')) }}</div>
                    <div class="mt-1 text-sm font-medium text-slate-700">Coin transactions</div>
                    <div class="mt-2 text-xs text-slate-500">Coins sold through purchases</div>
                </div>
            </div>

            <div class="section-card">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Pending Actions</h2>
                    </div>
                    <span class="rounded-full bg-red-100 px-3 py-1 text-[11px] font-extrabold text-red-600">
                        {{ $pendingActions->sum('count') }} total
                    </span>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($pendingActions as $action)
                        <a href="{{ $action['path'] }}" class="rounded-[24px] border p-5 transition hover:-translate-y-0.5 hover:shadow-md {{ $action['tone'] === 'warning' ? 'border-amber-200 bg-amber-50' : ($action['tone'] === 'danger' ? 'border-red-200 bg-red-50' : ($action['tone'] === 'info' ? 'border-blue-200 bg-blue-50' : 'border-slate-200 bg-slate-50')) }}">
                            <div class="flex items-start justify-between gap-3">
                                @php
                                    $toneStyles = [
                                        'warning' => ['bg' => '#fef3c7', 'fg' => '#d97706'],
                                        'danger' => ['bg' => '#fee2e2', 'fg' => '#dc2626'],
                                        'info' => ['bg' => '#dbeafe', 'fg' => '#2563eb'],
                                        'neutral' => ['bg' => '#e2e8f0', 'fg' => '#475569'],
                                    ][$action['tone']];
                                @endphp
                                <span style="width:38px; height:38px; border-radius:14px; background:{{ $toneStyles['bg'] }}; color:{{ $toneStyles['fg'] }}; display:grid; place-items:center; font-weight:800;">{{ $loop->iteration }}</span>
                                <span style="color:{{ $toneStyles['fg'] }};">&rarr;</span>
                            </div>
                            <div class="mt-4 text-[30px] font-semibold tracking-tight" style="color:{{ $toneStyles['fg'] }};">{{ $action['count'] }}</div>
                            <div class="mt-1 text-sm text-slate-600">{{ $action['label'] }}</div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-5 xl:grid-cols-[1.3fr,.9fr]">
                <div class="section-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Revenue (Last 7 Days)</h2>
                            <p class="mt-1 text-xs text-slate-500">NPR {{ number_format($revenueSeries->sum('revenue')) }} total</p>
                        </div>
                        <span class="admin-chip">Last 7 days</span>
                    </div>
                    <div class="mt-6 flex h-[220px] items-end gap-4">
                        @php $maxRevenue = max(1, (float) $revenueSeries->max('revenue')); @endphp
                        @foreach ($revenueSeries as $point)
                            <div class="flex flex-1 flex-col items-center justify-end gap-2">
                                <div class="w-full max-w-[54px] rounded-t-2xl rounded-b-md bg-gradient-to-b from-red-300 to-red-600" style="height:{{ max(12, (int) round(($point['revenue'] / $maxRevenue) * 150)) }}px;"></div>
                                <div class="text-[11px] text-slate-400">{{ $point['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="section-card">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Today's Activity</h2>
                        <p class="mt-1 text-xs text-slate-500">Listings, views, and purchases</p>
                    </div>
                    <div class="mt-5 grid gap-3">
                        @foreach ($activitySeries as $point)
                            <div class="grid grid-cols-[44px,1fr] items-center gap-3">
                                <div class="text-xs text-slate-400">{{ $point['label'] }}</div>
                                <div class="grid gap-1.5">
                                    <div style="height:8px; border-radius:999px; background:#fee2e2; width:{{ max(6, ($point['listings'] / $point['max']) * 100) }}%;"></div>
                                    <div style="height:8px; border-radius:999px; background:#fef3c7; width:{{ max(6, ($point['views'] / $point['max']) * 100) }}%;"></div>
                                    <div style="height:8px; border-radius:999px; background:#dcfce7; width:{{ max(6, ($point['purchases'] / $point['max']) * 100) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                        <div class="mt-3 flex flex-wrap gap-4 text-xs text-slate-500">
                            <span><span class="mr-1.5 inline-block h-2.5 w-2.5 rounded-full bg-red-500"></span>Listings</span>
                            <span><span class="mr-1.5 inline-block h-2.5 w-2.5 rounded-full bg-amber-500"></span>Views</span>
                            <span><span class="mr-1.5 inline-block h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Purchases</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card" id="recent-activity">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Recent Activity</h2>
                    </div>
                    <span class="admin-chip">View all</span>
                </div>
                <div class="mt-4 grid gap-2">
                    @foreach ($recentActivity as $activity)
                        @php
                            $activityTone = [
                                'info' => ['bg' => '#dbeafe', 'fg' => '#2563eb'],
                                'success' => ['bg' => '#dcfce7', 'fg' => '#059669'],
                                'violet' => ['bg' => '#f3e8ff', 'fg' => '#7c3aed'],
                            ][$activity['tone']];
                        @endphp
                        <div class="flex items-center gap-3 border-b border-slate-100 py-3 last:border-b-0">
                            <div style="width:34px; height:34px; border-radius:12px; background:{{ $activityTone['bg'] }}; color:{{ $activityTone['fg'] }}; display:grid; place-items:center; font-weight:800;">
                                {{ strtoupper(substr($activity['type'], 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm text-slate-700">{{ $activity['message'] }}</div>
                            </div>
                            <div class="text-xs text-slate-400">{{ $activity['time'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2" id="moderation-queue">
                <div class="section-card">
                    <div class="admin-label">Moderation Queue</div>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Pending property approvals</h2>
                    <div class="mt-6 grid gap-4">
                        @forelse ($pendingProperties as $property)
                            <div class="soft-panel bg-white">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-900">{{ $property->title }}</h3>
                                        <p class="mt-2 text-sm text-slate-500">{{ $property->owner_name }} | {{ $property->area }}, {{ $property->district }}</p>
                                    </div>
                                    <span class="badge-pending">{{ $property->status }}</span>
                                </div>
                                <div class="mt-4 grid gap-3">
                                    <form method="POST" action="{{ route('admin.properties.approve', $property->id) }}" class="grid gap-2">
                                        @csrf
                                        <input class="field-input" name="approval_notes" placeholder="Optional approval note">
                                        <button class="app-button-primary w-full" type="submit">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.properties.reject', $property->id) }}" class="grid gap-2">
                                        @csrf
                                        <textarea class="field-input min-h-[110px]" name="approval_notes" placeholder="Reason for rejection" required></textarea>
                                        <button class="inline-flex min-h-11 w-full items-center justify-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Reject</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="soft-panel bg-white">No pending listings right now.</div>
                        @endforelse
                    </div>
                </div>

                <div class="section-card">
                    <div class="admin-label">Payment Controls</div>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Gateway configuration</h2>
                    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 grid gap-4">
                        @csrf
                        <div>
                            <label class="field-label">eSewa environment</label>
                            <input class="field-input mt-2" name="settings[payment_esewa_environment]" value="{{ $paymentSettings['esewa_environment'] }}">
                        </div>
                        <div>
                            <label class="field-label">eSewa product code</label>
                            <input class="field-input mt-2" name="settings[payment_esewa_product_code]" value="{{ $paymentSettings['esewa_product_code'] }}">
                        </div>
                        <div>
                            <label class="field-label">Khalti environment</label>
                            <input class="field-input mt-2" name="settings[payment_khalti_environment]" value="{{ $paymentSettings['khalti_environment'] }}">
                        </div>
                        <div>
                            <label class="field-label">Khalti website URL</label>
                            <input class="field-input mt-2" name="settings[payment_khalti_website_url]" value="{{ $paymentSettings['khalti_website_url'] }}">
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                            Khalti secret key:
                            <span class="ml-2 font-semibold {{ $paymentSettings['khalti_secret_configured'] ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $paymentSettings['khalti_secret_configured'] ? 'Configured' : 'Missing' }}
                            </span>
                        </div>
                        <div><button class="app-button-primary" type="submit">Save settings</button></div>
                    </form>
                    <a href="{{ route('admin.settings.index') }}" class="mt-4 inline-flex text-sm font-semibold text-red-600 transition hover:text-red-700">Open full settings &rarr;</a>
                </div>
            </div>

            <div class="section-card">
                <div class="admin-label">Monetization Controls</div>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Rollout mode</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Platform mode</div>
                        <div class="mt-2 text-lg font-bold text-slate-900">{{ str($monetizationSettings['platform_mode'])->headline() }}</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Free until</div>
                        <div class="mt-2 text-sm font-bold text-slate-900">{{ $monetizationSettings['free_until'] ? \Illuminate\Support\Carbon::parse($monetizationSettings['free_until'])->format('M d, Y h:i A') : 'Not set' }}</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Paid features</div>
                        <div class="mt-2 text-lg font-bold text-slate-900">{{ $monetizationSettings['paid_features'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Free users</div>
                        <div class="mt-2 text-lg font-bold text-slate-900">{{ $monetizationSettings['free_users'] }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @csrf
                    <div>
                        <label class="field-label">Platform mode</label>
                        <select class="field-input mt-2" name="settings[platform_mode]">
                            @foreach (['free_for_all' => 'Free For All', 'hybrid' => 'Hybrid', 'coin_only' => 'Coin Only'] as $value => $label)
                                <option value="{{ $value }}" @selected($monetizationSettings['platform_mode'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Free until</label>
                        <input class="field-input mt-2" type="datetime-local" name="settings[free_until]" value="{{ $monetizationSettings['free_until'] ? \Illuminate\Support\Carbon::parse($monetizationSettings['free_until'])->format('Y-m-d\TH:i') : '' }}">
                    </div>
                    @foreach (['list_property_mode' => 'List property', 'view_details_mode' => 'View details', 'contact_owner_mode' => 'Contact owner', 'boost_mode' => 'Boost listing'] as $key => $label)
                        <div>
                            <label class="field-label">{{ $label }}</label>
                            <select class="field-input mt-2" name="settings[{{ $key }}]">
                                @php $current = $settings->firstWhere('setting_key', $key)?->setting_value ?? 'free'; @endphp
                                <option value="free" @selected($current === 'free')>Free</option>
                                <option value="paid" @selected($current === 'paid')>Paid</option>
                            </select>
                        </div>
                    @endforeach
                    <div class="md:col-span-2 xl:col-span-4"><button class="app-button-primary" type="submit">Update rollout</button></div>
                </form>
            </div>

            <div class="section-card">
                <div class="admin-label">Pricing Controls</div>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Core coin economy</h2>
                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @csrf
                    @foreach ($settings->whereIn('setting_key', ['signup_bonus_coins', 'list_property_cost', 'view_property_cost', 'contact_owner_cost', 'edit_property_cost', 'refresh_listing_cost']) as $setting)
                        <div>
                            <label class="field-label">{{ str_replace('_', ' ', $setting->setting_key) }}</label>
                            <input class="field-input mt-2" name="settings[{{ $setting->setting_key }}]" value="{{ $setting->setting_value }}">
                        </div>
                    @endforeach
                    <div class="md:col-span-2 xl:col-span-3"><button class="app-button-primary" type="submit">Update pricing</button></div>
                </form>
            </div>

            <div class="section-card">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="admin-label">Payment Feed</div>
                        <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Recent transactions</h2>
                    </div>
                    <span class="admin-chip">Today's revenue</span>
                </div>
                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead>
                            <tr class="text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                                <th class="pb-4 pr-4">User</th>
                                <th class="pb-4 pr-4">Package</th>
                                <th class="pb-4 pr-4">Gateway</th>
                                <th class="pb-4 pr-4">Amount</th>
                                <th class="pb-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentPayments as $payment)
                                <tr>
                                    <td class="py-4 pr-4 text-slate-700">{{ $payment->user_name }}</td>
                                    <td class="py-4 pr-4 text-slate-700">{{ $payment->package_name }} <div class="mt-1 text-xs text-slate-400">{{ $payment->coins_credited }} coins</div></td>
                                    <td class="py-4 pr-4 text-slate-700">{{ ucfirst($payment->gateway) }}</td>
                                    <td class="py-4 pr-4 font-medium text-slate-900">NPR {{ number_format($payment->amount_npr) }}</td>
                                    <td class="py-4">
                                        <span class="{{ $payment->status === 'completed' ? 'badge-completed' : ($payment->status === 'failed' ? 'badge-rejected' : 'badge-pending') }}">
                                            {{ $payment->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-slate-500">No payment data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-card">
                <div class="admin-label">User Wallet Control</div>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Adjust coins manually</h2>
                <div class="mt-6 grid gap-4 xl:grid-cols-2">
                    @foreach ($users as $user)
                        <div class="soft-panel bg-white">
                            <h3 class="text-lg font-semibold text-slate-900">{{ $user->full_name }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $user->email }} | {{ $user->coin_balance }} coins</p>
                            <form method="POST" action="{{ route('admin.users.adjust-coins', $user->id) }}" class="mt-4 grid gap-3">
                                @csrf
                                <input class="field-input" type="number" name="amount" placeholder="Use negative value to deduct" required>
                                <input class="field-input" name="reason" placeholder="Reason" required>
                                <button class="app-button-secondary" type="submit">Adjust wallet</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
@endsection
