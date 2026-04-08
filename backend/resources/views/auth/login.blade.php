@extends('layouts.app', ['title' => 'Login'])

@section('content')
    @php
        $forcedAccountType = $presetAccountType ?? null;
        $accountType = old('account_type', $forcedAccountType ?: 'user');
        $stats = [
            ['value' => '4,231', 'label' => 'Active Listings'],
            ['value' => '12,543', 'label' => 'Verified Users'],
            ['value' => '< 2 hrs', 'label' => 'Avg. Response'],
        ];
    @endphp

    <div class="min-h-[calc(100vh-64px)] lg:flex">
        <div class="relative hidden overflow-hidden lg:flex lg:w-[52%]">
            <img
                src="https://images.unsplash.com/photo-1601062224947-3ca636754fb2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                alt="Kathmandu skyline"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-slate-900/75 to-red-900/60"></div>

            <div class="relative z-10 flex w-full flex-col justify-between p-12">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    @if (!empty($appBranding['logo_url']))
                        <img src="{{ $appBranding['logo_url'] }}" alt="{{ $appBranding['company_name'] }} logo" class="h-10 w-10 rounded-xl object-cover shadow-lg">
                    @else
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 shadow-lg">
                            <span class="text-[15px] font-extrabold text-white">{{ strtoupper(substr($appBranding['short_name'], 0, 2)) }}</span>
                        </div>
                    @endif
                    <div>
                        <div class="text-[18px] font-bold leading-tight text-white">{{ $appBranding['company_name'] }}</div>
                        <div class="text-[11px] text-slate-400">{{ $appBranding['tagline'] }}</div>
                    </div>
                </a>

                <div>
                    <div class="mb-8">
                        <h1 class="mb-3 text-[36px] font-extrabold leading-tight text-white">
                            Nepal's smartest<br>
                            <span class="text-red-400">real estate</span> platform
                        </h1>
                        <p class="text-[15px] leading-7 text-slate-300">
                            Browse properties, list yours, and connect with owners using a simple coin system.
                            No subscriptions, no hidden fees.
                        </p>
                    </div>

                    <div class="mb-8 grid grid-cols-3 gap-4">
                        @foreach ($stats as $stat)
                            <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                                <div class="text-[22px] font-extrabold text-white">{{ $stat['value'] }}</div>
                                <div class="text-[11px] text-slate-400">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-3 rounded-xl border border-amber-500/30 bg-amber-500/20 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-400">
                            <x-icon name="coin" class="h-5 w-5 text-white" />
                        </div>
                        <div>
                            <div class="text-[13px] font-semibold text-white">5 Free Coins on Sign Up</div>
                            <div class="text-[11px] text-amber-300">Use coins to browse, list, and contact owners</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                    <p class="mb-3 text-[13px] italic leading-7 text-slate-300">
                        "Found my dream apartment in Baneshwor in just 3 days. The coin system made it affordable and simple."
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-500 text-[11px] font-bold text-white">
                            SK
                        </div>
                        <div>
                            <div class="text-[12px] font-semibold text-white">Suman KC</div>
                            <div class="text-[10px] text-slate-400">Kathmandu, Nepal</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-1 items-center justify-center bg-white px-6 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2 lg:hidden">
                    @if (!empty($appBranding['logo_url']))
                        <img src="{{ $appBranding['logo_url'] }}" alt="{{ $appBranding['company_name'] }} logo" class="h-9 w-9 rounded-lg object-cover">
                    @else
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-600">
                            <span class="text-[13px] font-extrabold text-white">{{ strtoupper(substr($appBranding['short_name'], 0, 2)) }}</span>
                        </div>
                    @endif
                    <div class="text-[16px] font-bold text-slate-900">{{ $appBranding['company_name'] }}</div>
                </a>

                <div class="mb-8">
                    <h2 class="mb-1 text-[28px] font-extrabold text-slate-900">Welcome back</h2>
                    <p class="text-[14px] text-slate-500">Sign in to your account to continue</p>
                </div>

                <form method="POST" action="{{ route('auth.login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="mb-1.5 block text-[13px] font-semibold text-slate-700">Account Type</label>
                        @if ($forcedAccountType)
                            <input type="hidden" name="account_type" value="{{ $forcedAccountType }}">
                            <div class="rounded-2xl bg-slate-100 p-1">
                                <div class="flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-[13px] font-semibold text-red-600 shadow-sm">
                                    {{ $forcedAccountType === 'admin' ? 'Admin' : 'User' }}
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-2 gap-2 rounded-2xl bg-slate-100 p-1">
                                <label class="cursor-pointer">
                                    <input class="peer sr-only" type="radio" name="account_type" value="user" {{ $accountType === 'user' ? 'checked' : '' }}>
                                    <span class="flex items-center justify-center rounded-xl px-4 py-2.5 text-[13px] font-semibold text-slate-500 transition peer-checked:bg-white peer-checked:text-red-600 peer-checked:shadow-sm">
                                        User
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input class="peer sr-only" type="radio" name="account_type" value="admin" {{ $accountType === 'admin' ? 'checked' : '' }}>
                                    <span class="flex items-center justify-center rounded-xl px-4 py-2.5 text-[13px] font-semibold text-slate-500 transition peer-checked:bg-white peer-checked:text-red-600 peer-checked:shadow-sm">
                                        Admin
                                    </span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Email Address</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icon name="mail" class="h-[15px] w-[15px]" />
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="ram@example.com"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="password" class="text-[13px] font-semibold text-slate-700">Password</label>
                            <button type="button" class="text-[12px] font-medium text-red-600 transition hover:text-red-700">
                                Forgot password?
                            </button>
                        </div>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icon name="shield" class="h-[15px] w-[15px]" />
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="Enter your password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-11 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                                data-password-input
                            >
                            <button
                                type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                                data-password-toggle
                                aria-label="Toggle password visibility"
                            >
                                <svg data-eye-open class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-eye-off class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m3 3 18 18"></path>
                                    <path d="M10.6 10.7a3 3 0 0 0 4.2 4.2"></path>
                                    <path d="M9.9 5.1A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.7 18.7 0 0 1-4.2 5.2"></path>
                                    <path d="M6.6 6.6A18.2 18.2 0 0 0 2 12s3.5 7 10 7a9.8 9.8 0 0 0 5.4-1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3.5 text-[14px] font-semibold text-white shadow-lg shadow-red-100 transition hover:bg-red-700"
                    >
                        Sign In
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="my-6 flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-[12px] text-slate-400">or continue with</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <div class="mb-6 grid grid-cols-2 gap-3">
                    <button class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 py-3 text-[13px] font-medium text-slate-700 transition hover:bg-slate-50" type="button">
                        <svg width="18" height="18" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Google
                    </button>
                    <button class="flex items-center justify-center gap-2 rounded-xl border border-slate-200 py-3 text-[13px] font-medium text-slate-700 transition hover:bg-slate-50" type="button">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </button>
                </div>

                <p class="text-center text-[13px] text-slate-500">
                    @if ($forcedAccountType === 'admin')
                        Need the user login instead?
                        <a href="{{ route('auth.login.form') }}" class="font-semibold text-red-600 transition hover:text-red-700">Open user login</a>
                    @else
                        Don't have an account?
                        <a href="{{ route('auth.register.form') }}" class="font-semibold text-red-600 transition hover:text-red-700">Create account</a>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const input = document.querySelector('[data-password-input]');
            const toggle = document.querySelector('[data-password-toggle]');
            const eyeOpen = document.querySelector('[data-eye-open]');
            const eyeOff = document.querySelector('[data-eye-off]');
            if (!input || !toggle || !eyeOpen || !eyeOff) return;

            toggle.addEventListener('click', () => {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeOff.classList.toggle('hidden', !isPassword);
            });
        })();
    </script>
@endsection
