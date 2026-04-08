<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $appBranding['company_name'] }}</title>
    @if (!empty($appBranding['favicon_url']))
        <link rel="icon" type="image/png" href="{{ $appBranding['favicon_url'] }}">
    @endif
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="overflow-x-hidden bg-slate-50 text-slate-900 antialiased">
    @php
        $isAdminRoute = request()->routeIs('admin.*');
        $isFullWidthPage = request()->routeIs('home', 'auth.login.form', 'auth.admin.login.form', 'auth.register.form', 'auth.verify.form');
        $currentRoute = request()->route()?->getName();
        $adminTitle = match (true) {
            request()->routeIs('admin.properties.*') => 'Properties',
            request()->routeIs('admin.users.*') => 'Users',
            request()->routeIs('admin.transactions.*') => 'Transactions',
            request()->routeIs('admin.analytics.*') => 'Analytics',
            request()->routeIs('admin.coins.*') => 'Coin Management',
            request()->routeIs('admin.settings.*') => 'Settings',
            default => 'Overview',
        };
        $webLinks = [
            ['label' => 'Home', 'route' => 'home', 'icon' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Browse', 'route' => 'properties.index', 'icon' => 'search', 'active' => request()->routeIs('properties.index', 'properties.show')],
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard')],
            ['label' => 'Buy Coins', 'route' => 'wallet.show', 'icon' => 'coin', 'active' => request()->routeIs('wallet.show')],
        ];
    @endphp

    @if ($isAdminRoute)
        <main class="flex h-screen overflow-hidden bg-slate-100">
            @include('admin.partials.sidebar', ['admin' => $currentAdmin])

            <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
                <div class="flex shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
                    <div class="text-[15px] font-semibold text-slate-900">{{ $adminTitle }}</div>
                    <div class="ml-auto flex items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}#recent-activity" class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100" aria-label="Notifications">
                            <x-icon name="bell" class="h-[18px] w-[18px]" />
                            <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500"></span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100" aria-label="Settings">
                            <x-icon name="settings" class="h-[18px] w-[18px]" />
                        </a>
                        <details class="relative">
                            <summary class="flex list-none items-center gap-2 rounded-xl py-1 pl-1 pr-2 text-slate-700 transition hover:bg-slate-100">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-[11px] font-bold text-red-700">
                                    {{ strtoupper(substr($currentAdmin->full_name ?? 'SA', 0, 2)) }}
                                </div>
                                <div class="hidden text-left sm:block">
                                    <div class="text-[12px] font-semibold text-slate-900">{{ explode(' ', trim($currentAdmin->full_name ?? 'Admin'))[0] }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $currentAdmin->role ?? 'super_admin' }}</div>
                                </div>
                                <x-icon name="chevron-right" class="h-3 w-3 rotate-90 text-slate-400" />
                            </summary>
                            <div class="absolute right-0 top-12 z-50 w-56 rounded-xl border border-slate-200 bg-white py-2 shadow-xl">
                                <div class="border-b border-slate-100 px-4 py-3">
                                    <div class="text-[13px] font-semibold text-slate-900">{{ $currentAdmin->full_name ?? 'Super Admin' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $currentAdmin->email ?? $appBranding['support_email'] }}</div>
                                </div>
                                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-slate-700 transition hover:bg-slate-50">
                                    <x-icon name="settings" class="h-4 w-4 text-slate-500" />
                                    Profile & Settings
                                </a>
                                <a href="{{ route('admin.coins.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-slate-700 transition hover:bg-slate-50">
                                    <x-icon name="coin" class="h-4 w-4 text-slate-500" />
                                    Coin Management
                                </a>
                                <div class="mt-1 border-t border-slate-100 pt-1">
                                    <form method="POST" action="{{ route('auth.logout') }}">
                                        @csrf
                                        <button class="flex w-full items-center gap-2.5 px-4 py-2.5 text-[13px] text-red-600 transition hover:bg-red-50" type="submit">
                                            <x-icon name="logout" class="h-4 w-4" />
                                            Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto">
                    @if (session('success'))
                        <div class="mx-4 mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 sm:mx-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mx-4 mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:mx-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mx-4 mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:mx-6">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>
    @else
        <div class="min-h-screen bg-slate-50">
            <header class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
                <div class="mx-auto max-w-7xl px-4 sm:px-6">
                    <div class="flex h-16 items-center justify-between">
                        <a href="{{ route('home') }}" class="flex items-center gap-2">
                            @if (!empty($appBranding['logo_url']))
                                <img src="{{ $appBranding['logo_url'] }}" alt="{{ $appBranding['company_name'] }} logo" class="h-9 w-9 rounded-lg object-cover">
                            @else
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-600">
                                    <span class="text-[14px] font-extrabold text-white">{{ strtoupper(substr($appBranding['short_name'], 0, 2)) }}</span>
                                </div>
                            @endif
                            <div>
                                <div class="text-[15px] font-bold leading-tight text-slate-900">{{ $appBranding['company_name'] }}</div>
                                <div class="text-[10px] text-slate-400">{{ $appBranding['tagline'] }}</div>
                            </div>
                        </a>

                        <nav class="hidden items-center gap-1 md:flex">
                            @foreach ($webLinks as $link)
                                <a
                                    href="{{ route($link['route']) }}"
                                    class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm transition-colors {{ $link['active'] ? 'bg-red-50 text-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                                >
                                    <x-icon name="{{ $link['icon'] }}" class="h-[15px] w-[15px]" />
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                            @if ($currentUser)
                                <a
                                    href="{{ route('properties.create') }}"
                                    class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm transition-colors {{ request()->routeIs('properties.create') ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600 hover:bg-red-100' }}"
                                >
                                    <x-icon name="plus" class="h-[15px] w-[15px]" />
                                    List Property
                                </a>
                            @endif
                        </nav>

                        <div class="hidden items-center gap-2 md:flex">
                            @if ($currentUser)
                                <a href="{{ route('wallet.show') }}" class="flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 transition hover:bg-amber-100">
                                    <div class="flex h-5 w-5 items-center justify-center rounded-full bg-amber-400">
                                        <x-icon name="coin" class="h-3 w-3 text-white" />
                                    </div>
                                    <span class="text-[13px] font-semibold text-amber-700">{{ number_format($currentUser->coin_balance) }} coins</span>
                                </a>
                                <button class="relative flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100" type="button" aria-label="Notifications">
                                    <x-icon name="bell" class="h-[18px] w-[18px]" />
                                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
                                </button>
                                <details class="relative">
                                    <summary class="flex list-none items-center gap-2 rounded-xl py-1 pl-1 pr-2 text-slate-700 transition hover:bg-slate-100">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100 text-[12px] font-semibold text-red-700">
                                            {{ strtoupper(substr($currentUser->full_name ?? 'RS', 0, 2)) }}
                                        </div>
                                        <span class="text-[13px] font-medium">{{ explode(' ', trim($currentUser->full_name ?? 'User'))[0] }}</span>
                                        <x-icon name="chevron-right" class="h-3 w-3 rotate-90 text-slate-400" />
                                    </summary>
                                    <div class="absolute right-0 top-12 z-50 w-56 rounded-xl border border-slate-200 bg-white py-2 shadow-xl">
                                        <div class="border-b border-slate-100 px-4 py-3">
                                            <div class="text-[13px] font-semibold text-slate-900">{{ $currentUser->full_name }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $currentUser->phone }}</div>
                                        </div>
                                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-slate-700 transition hover:bg-slate-50">
                                            <x-icon name="dashboard" class="h-4 w-4 text-slate-500" />
                                            My Dashboard
                                        </a>
                                        <a href="{{ route('properties.create') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-slate-700 transition hover:bg-slate-50">
                                            <x-icon name="plus" class="h-4 w-4 text-slate-500" />
                                            List a Property
                                        </a>
                                        <a href="{{ route('wallet.show') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-slate-700 transition hover:bg-slate-50">
                                            <x-icon name="coin" class="h-4 w-4 text-slate-500" />
                                            Buy Coins
                                        </a>
                                        <div class="mt-1 border-t border-slate-100 pt-1">
                                            <form method="POST" action="{{ route('auth.logout') }}">
                                                @csrf
                                                <button class="flex w-full items-center gap-2.5 px-4 py-2.5 text-[13px] text-red-600 transition hover:bg-red-50" type="submit">
                                                    <x-icon name="logout" class="h-4 w-4" />
                                                    Sign Out
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </details>
                            @elseif ($currentAdmin)
                                <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Admin</a>
                            @else
                                <a href="{{ route('auth.admin.login.form') }}" class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <x-icon name="shield" class="h-4 w-4" />
                                    Admin Login
                                </a>
                                <a href="{{ route('auth.login.form') }}" class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <x-icon name="login" class="h-4 w-4" />
                                    Sign In
                                </a>
                                <a href="{{ route('auth.register.form') }}" class="flex items-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                    <x-icon name="user-circle" class="h-4 w-4" />
                                    Register Free
                                </a>
                            @endif
                        </div>

                        <details class="relative md:hidden">
                            <summary class="list-none rounded-lg p-2 text-slate-600 transition hover:bg-slate-100">
                                <span class="cursor-pointer"><x-icon name="menu" class="h-5 w-5" /></span>
                            </summary>
                            <div class="absolute right-0 top-12 z-50 w-64 space-y-1 border-t border-slate-200 bg-white px-4 py-3 shadow-xl">
                                @foreach ($webLinks as $link)
                                    <a href="{{ route($link['route']) }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                                        <x-icon name="{{ $link['icon'] }}" class="h-4 w-4 text-slate-500" />
                                        {{ $link['label'] }}
                                    </a>
                                @endforeach
                                @if ($currentUser)
                                    <a href="{{ route('properties.create') }}" class="flex items-center gap-2 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600">
                                        <x-icon name="plus" class="h-4 w-4" />
                                        List Property
                                    </a>
                                @endif
                                <div class="flex items-center gap-2 border-t border-slate-100 pt-2">
                                    @if ($currentUser)
                                        <div class="flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5">
                                            <span class="text-[13px] font-semibold text-amber-700">{{ number_format($currentUser->coin_balance) }} Coins</span>
                                        </div>
                                        <form method="POST" action="{{ route('auth.logout') }}" class="flex-1">
                                            @csrf
                                            <button class="flex w-full items-center justify-center rounded-lg bg-slate-900 px-3 py-1.5 text-sm text-white" type="submit">Logout</button>
                                        </form>
                                    @else
                                        <a href="{{ route('auth.admin.login.form') }}" class="flex flex-1 items-center justify-center rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-700">Admin</a>
                                        <a href="{{ route('auth.login.form') }}" class="flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-3 py-1.5 text-sm text-white">Login</a>
                                    @endif
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </header>

            <main class="{{ $isFullWidthPage ? 'w-full overflow-x-hidden' : 'mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8' }}">
                @if (session('success'))
                    <div class="{{ $isFullWidthPage ? 'mx-auto mt-4 max-w-7xl px-4 sm:px-6' : '' }}">
                        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="{{ $isFullWidthPage ? 'mx-auto mt-4 max-w-7xl px-4 sm:px-6' : '' }}">
                        <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="{{ $isFullWidthPage ? 'mx-auto mt-4 max-w-7xl px-4 sm:px-6' : '' }}">
                        <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="mt-8 bg-slate-900 py-8 text-slate-400">
                <div class="mx-auto max-w-7xl px-4 text-center text-[13px] sm:px-6">
                    <div class="mb-3 flex items-center justify-center gap-2">
                        @if (!empty($appBranding['logo_url']))
                            <img src="{{ $appBranding['logo_url'] }}" alt="{{ $appBranding['company_name'] }} logo" class="h-7 w-7 rounded-lg object-cover">
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-600 text-[10px] font-extrabold tracking-[0.18em] text-white">{{ strtoupper(substr($appBranding['short_name'], 0, 2)) }}</span>
                        @endif
                        <span class="font-semibold text-white">{{ $appBranding['company_name'] }}</span>
                    </div>
                    <p>{{ $appBranding['footer_text'] }}</p>
                    <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-[12px] text-slate-500">
                        <span>{{ $appBranding['privacy_label'] }}</span>
                        <span>{{ $appBranding['terms_label'] }}</span>
                        <span>{{ $appBranding['contact_label'] }}</span>
                    </div>
                </div>
            </footer>
        </div>
    @endif
</body>
</html>
