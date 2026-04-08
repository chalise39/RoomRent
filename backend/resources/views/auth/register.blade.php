@extends('layouts.app', ['title' => 'Register'])

@section('content')
    @php
        $benefits = [
            ['icon' => 'home', 'text' => 'List properties instantly'],
            ['icon' => 'search', 'text' => 'Browse all listings for free'],
            ['icon' => 'coin', 'text' => 'Get 5 free coins on sign up'],
            ['icon' => 'phone', 'text' => 'Contact verified owners directly'],
        ];
    @endphp

    <div class="min-h-[calc(100vh-64px)] lg:flex">
        <div class="hidden bg-gradient-to-br from-slate-900 to-red-950 lg:flex lg:w-[45%] lg:flex-col lg:justify-between lg:p-12">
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
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/20 px-4 py-1.5">
                    <x-icon name="coin" class="h-[14px] w-[14px] text-amber-400" />
                    <span class="text-[12px] font-semibold text-amber-300">5 FREE coins on sign up</span>
                </div>

                <h2 class="mb-4 text-[34px] font-extrabold leading-tight text-white">
                    Join Nepal's largest<br>
                    <span class="text-red-400">property network</span>
                </h2>
                <p class="mb-8 text-[14px] leading-7 text-slate-400">
                    Whether you're buying, selling, or renting, {{ $appBranding['company_name'] }} gives you the tools
                    to do it with a simple pay-per-use coin system.
                </p>

                <div class="space-y-4">
                    @foreach ($benefits as $benefit)
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-slate-200">
                                <x-icon name="{{ $benefit['icon'] }}" class="h-4 w-4" />
                            </div>
                            <span class="text-[13px] text-slate-300">{{ $benefit['text'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">
                    Coin packages starting from
                </p>
                <div class="flex items-baseline gap-2">
                    <span class="text-[32px] font-extrabold text-white">NPR 100</span>
                    <span class="text-[14px] text-slate-400">for 10 coins</span>
                </div>
                <p class="mt-1 text-[12px] text-slate-500">Pay only for what you need. No monthly fees.</p>
            </div>
        </div>

        <div class="flex flex-1 items-center justify-center overflow-y-auto bg-white px-6 py-10 sm:px-10">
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

                <div class="mb-8 flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-600 text-[12px] font-bold text-white">1</div>
                        <span class="text-[12px] font-semibold text-slate-900">Personal Info</span>
                        <div class="h-px w-8 bg-slate-200"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-[12px] font-bold text-slate-400">2</div>
                        <span class="text-[12px] text-slate-400">Security</span>
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="mb-1 text-[26px] font-extrabold text-slate-900">Create your account</h2>
                    <p class="text-[14px] text-slate-500">Enter your details to get started</p>
                </div>

                <form method="POST" action="{{ route('auth.register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="full_name" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Full Name</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icon name="home" class="h-[15px] w-[15px]" />
                            </span>
                            <input
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                required
                                placeholder="Ram Bahadur Sharma"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Phone Number</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute left-3 top-1/2 flex -translate-y-1/2 items-center gap-1.5">
                                <span class="text-[13px] text-slate-500">+977</span>
                                <div class="h-4 w-px bg-slate-200"></div>
                            </div>
                            <input
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                placeholder="98XXXXXXXX"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-[68px] pr-4 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                            >
                        </div>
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
                        <label for="password" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icon name="shield" class="h-[15px] w-[15px]" />
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="Minimum 6 characters"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-11 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                                data-register-password
                            >
                            <button
                                type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                                data-register-toggle="password"
                                aria-label="Toggle password visibility"
                            >
                                <svg data-password-eye-open class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-password-eye-off class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m3 3 18 18"></path>
                                    <path d="M10.6 10.7a3 3 0 0 0 4.2 4.2"></path>
                                    <path d="M9.9 5.1A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.7 18.7 0 0 1-4.2 5.2"></path>
                                    <path d="M6.6 6.6A18.2 18.2 0 0 0 2 12s3.5 7 10 7a9.8 9.8 0 0 0 5.4-1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-[13px] font-semibold text-slate-700">Confirm Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <x-icon name="shield" class="h-[15px] w-[15px]" />
                            </span>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                placeholder="Re-enter your password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-11 text-[14px] text-slate-900 outline-none transition focus:border-transparent focus:ring-2 focus:ring-red-500"
                                data-register-confirm
                            >
                            <button
                                type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                                data-register-toggle="confirm"
                                aria-label="Toggle password confirmation visibility"
                            >
                                <svg data-confirm-eye-open class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-confirm-eye-off class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m3 3 18 18"></path>
                                    <path d="M10.6 10.7a3 3 0 0 0 4.2 4.2"></path>
                                    <path d="M9.9 5.1A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.7 18.7 0 0 1-4.2 5.2"></path>
                                    <path d="M6.6 6.6A18.2 18.2 0 0 0 2 12s3.5 7 10 7a9.8 9.8 0 0 0 5.4-1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-start gap-3">
                        <input type="checkbox" checked class="mt-1 h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <span class="text-[13px] leading-6 text-slate-600">
                            I agree to the <button type="button" class="font-medium text-red-600">Terms of Service</button>
                            and <button type="button" class="font-medium text-red-600">Privacy Policy</button>
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3.5 text-[14px] font-semibold text-white shadow-lg shadow-red-100 transition hover:bg-red-700"
                    >
                        Create Account
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </button>
                </form>

                <p class="mt-6 text-center text-[13px] text-slate-500">
                    Already have an account?
                    <a href="{{ route('auth.login.form') }}" class="font-semibold text-red-600 transition hover:text-red-700">Sign in</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const fields = [
                {
                    input: document.querySelector('[data-register-password]'),
                    toggle: document.querySelector('[data-register-toggle="password"]'),
                    open: document.querySelector('[data-password-eye-open]'),
                    off: document.querySelector('[data-password-eye-off]')
                },
                {
                    input: document.querySelector('[data-register-confirm]'),
                    toggle: document.querySelector('[data-register-toggle="confirm"]'),
                    open: document.querySelector('[data-confirm-eye-open]'),
                    off: document.querySelector('[data-confirm-eye-off]')
                }
            ];

            fields.forEach((field) => {
                if (!field.input || !field.toggle || !field.open || !field.off) return;
                field.toggle.addEventListener('click', () => {
                    const isPassword = field.input.getAttribute('type') === 'password';
                    field.input.setAttribute('type', isPassword ? 'text' : 'password');
                    field.open.classList.toggle('hidden', isPassword);
                    field.off.classList.toggle('hidden', !isPassword);
                });
            });
        })();
    </script>
@endsection
