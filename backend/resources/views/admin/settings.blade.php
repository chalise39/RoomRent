@extends('layouts.app', ['title' => 'Settings'])

@section('content')
    <div class="space-y-6 px-4 py-6 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="max-w-3xl">
                <h1 class="text-2xl font-semibold text-slate-900">Platform Settings</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Tune the coin economy, listing rules, and boost pricing from one place. These values
                    affect the live marketplace experience for users and admins.
                </p>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-4">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Platform Mode</div>
                    <div class="mt-2 text-lg font-bold text-slate-900">{{ str($monetization['platform_mode'])->headline() }}</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Free Until</div>
                    <div class="mt-2 text-lg font-bold text-slate-900">{{ $monetization['free_until'] ? \Illuminate\Support\Carbon::parse($monetization['free_until'])->format('M d, Y h:i A') : 'Not set' }}</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Always-Free Users</div>
                    <div class="mt-2 text-lg font-bold text-slate-900">{{ $monetization['free_users'] }}</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Timed Access</div>
                    <div class="mt-2 text-lg font-bold text-slate-900">{{ $monetization['timed_free_users'] }}</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
            @csrf
            @foreach ($groups as $groupName => $groupSettings)
                <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $groupName }}</h2>
                        <p class="text-sm text-slate-500">Keep these values aligned with your monetization rules.</p>
                    </div>

                    <div class="space-y-4">
                        @foreach ($groupSettings as $key => $label)
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                                @if ($key === 'platform_mode')
                                    <select
                                        name="settings[{{ $key }}]"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    >
                                        @foreach (['free_for_all' => 'Free For All', 'hybrid' => 'Hybrid', 'coin_only' => 'Coin Only'] as $value => $optionLabel)
                                            <option value="{{ $value }}" @selected(old("settings.$key", $settings[$key] ?? '') === $value)>{{ $optionLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif (str_ends_with($key, '_mode'))
                                    <select
                                        name="settings[{{ $key }}]"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    >
                                        @foreach (['free' => 'Free', 'paid' => 'Paid'] as $value => $optionLabel)
                                            <option value="{{ $value }}" @selected(old("settings.$key", $settings[$key] ?? '') === $value)>{{ $optionLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($key === 'free_until')
                                    <input
                                        type="datetime-local"
                                        name="settings[{{ $key }}]"
                                        value="{{ old("settings.$key", !empty($settings[$key]) ? \Illuminate\Support\Carbon::parse($settings[$key])->format('Y-m-d\TH:i') : '') }}"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    >
                                @elseif (str_contains($key, 'secret_key'))
                                    <input
                                        type="password"
                                        name="settings[{{ $key }}]"
                                        value=""
                                        placeholder="{{ !empty($settings[$key]) ? 'Saved. Leave blank to keep current value.' : 'Enter secret key' }}"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    >
                                @elseif ($key === 'brand_logo_path')
                                    <input
                                        type="file"
                                        name="branding_logo_upload"
                                        accept="image/*"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-red-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white"
                                    >
                                    @if (!empty($appBranding['logo_url']))
                                        <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                            <div class="mb-2 text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Current logo</div>
                                            <img src="{{ $appBranding['logo_url'] }}" alt="Current logo" class="h-14 w-auto rounded-xl object-contain">
                                        </div>
                                    @endif
                                @elseif ($key === 'brand_favicon_path')
                                    <input
                                        type="file"
                                        name="branding_favicon_upload"
                                        accept="image/*"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-red-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white"
                                    >
                                    @if (!empty($appBranding['favicon_url']))
                                        <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                            <div class="mb-2 text-xs font-semibold uppercase tracking-[0.08em] text-slate-400">Current favicon</div>
                                            <img src="{{ $appBranding['favicon_url'] }}" alt="Current favicon" class="h-10 w-10 rounded-xl object-contain">
                                        </div>
                                    @endif
                                @else
                                    <input
                                        type="text"
                                        name="settings[{{ $key }}]"
                                        value="{{ old("settings.$key", $settings[$key] ?? '') }}"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100"
                                    >
                                @endif
                                <div class="mt-1 text-xs text-slate-400">{{ $key }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="xl:col-span-3">
                <button class="rounded-2xl bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700" type="submit">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
@endsection
