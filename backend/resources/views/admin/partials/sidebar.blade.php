@php
    $pendingCount = DB::table('properties')->where('status', 'pending')->count();
    $navItems = [
        ['label' => 'Overview', 'route' => 'admin.dashboard', 'badge' => null],
        ['label' => 'Properties', 'route' => 'admin.properties.index', 'badge' => $pendingCount ? (string) $pendingCount : null],
        ['label' => 'Users', 'route' => 'admin.users.index', 'badge' => null],
        ['label' => 'Transactions', 'route' => 'admin.transactions.index', 'badge' => null],
        ['label' => 'Analytics', 'route' => 'admin.analytics.index', 'badge' => null],
        ['label' => 'Coin Management', 'route' => 'admin.coins.index', 'badge' => null],
        ['label' => 'Settings', 'route' => 'admin.settings.index', 'badge' => null],
    ];
@endphp

<aside class="flex h-full w-60 flex-col bg-slate-900 text-white">
    <div class="border-b border-slate-700 px-5 py-4">
        <div class="flex items-center gap-3">
            @if (!empty($appBranding['logo_url']))
                <img src="{{ $appBranding['logo_url'] }}" alt="{{ $appBranding['company_name'] }} logo" class="h-9 w-9 rounded-xl object-cover">
            @else
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-600 text-[13px] font-extrabold tracking-[0.18em] text-white">{{ strtoupper(substr($appBranding['short_name'], 0, 2)) }}</div>
            @endif
            <div>
                <div class="text-[13px] font-bold text-white">Admin Panel</div>
                <div class="text-[10px] text-slate-400">{{ $appBranding['company_name'] }}</div>
            </div>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 transition-all {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']) ? 'bg-red-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
            >
                <span class="text-[13px] {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']) ? 'font-semibold' : 'font-normal' }}">{{ $item['label'] }}</span>
                @if ($item['badge'])
                    <span class="rounded-full bg-red-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $item['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="mx-3 mb-4 rounded-xl border border-amber-700/50 bg-amber-900/40 p-3">
        <div class="mb-1 text-[11px] font-semibold text-amber-400">Action Required</div>
        <p class="text-[10px] text-amber-200">{{ $pendingCount }} properties pending approval</p>
        <a href="{{ route('admin.properties.index') }}" class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-amber-400 transition hover:text-amber-300">
            Review now <x-icon name="chevron-right" class="h-3 w-3" />
        </a>
    </div>

    <div class="border-t border-slate-700 px-3 pb-4 pt-3">
        <div class="flex items-center gap-3 px-3 py-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-700 text-[11px] font-bold text-white">SA</div>
            <div class="min-w-0 flex-1">
                <div class="text-[12px] font-semibold text-white">Super Admin</div>
                <div class="truncate text-[10px] text-slate-400">{{ $admin->email ?? $appBranding['support_email'] }}</div>
            </div>
            <form method="POST" action="{{ route('auth.logout') }}" class="inline">
                @csrf
                <button class="text-slate-400 transition hover:text-red-400" type="submit"><x-icon name="logout" class="h-4 w-4" /></button>
            </form>
        </div>
    </div>
</aside>
