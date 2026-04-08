@extends('layouts.app', ['title' => 'Admin Users'])

@section('content')
    <section class="p-4 sm:p-6">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h1 class="text-[20px] font-bold text-slate-900">User Management</h1>
                <p class="text-[13px] text-slate-500">{{ $users->count() }} total users</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[12px] font-semibold text-emerald-700">{{ $summary['active'] }} Active</div>
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-[12px] font-semibold text-amber-700">{{ $summary['suspended'] }} Suspended</div>
                <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-[12px] font-semibold text-red-700">{{ $summary['blocked'] }} Blocked</div>
            </div>
        </div>

        <div class="mb-5 flex gap-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                <x-icon name="search" class="h-4 w-4 text-slate-400" />
                <input name="q" value="{{ $search }}" placeholder="Search by name, email..." class="w-full bg-transparent text-[13px] text-slate-700 outline-none placeholder:text-slate-400">
            </form>
            <select class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none">
                <option>All Status</option>
                <option>Active</option>
                <option>Suspended</option>
                <option>Blocked</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none">
                <option>Sort: Newest</option>
                <option>Sort: Most Listings</option>
                <option>Sort: Most Coins Spent</option>
            </select>
        </div>

        <div class="flex gap-5">
            <div class="{{ $selectedUser ? 'hidden lg:block flex-1' : 'flex-1' }} overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50">
                                @foreach (['User', 'Coins', 'Listings', 'Status', 'Joined', 'Actions'] as $heading)
                                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.05em] text-slate-500">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $user)
                                @php $statusClass = $user->status === 'active' ? 'badge-approved' : ($user->status === 'blocked' ? 'badge-rejected' : 'badge-pending'); @endphp
                                <tr class="transition-colors hover:bg-slate-50 {{ $selectedUser && $selectedUser->id === $user->id ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.users.index', array_filter(['q' => $search, 'selected' => $user->id])) }}" class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-100 text-[10px] font-bold text-violet-700">
                                                {{ collect(explode(' ', $user->full_name))->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('') }}
                                            </div>
                                            <div>
                                                <p class="text-[13px] font-semibold text-slate-900">{{ $user->full_name }}</p>
                                                <p class="text-[11px] text-slate-400">{{ $user->email }}</p>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3"><div class="text-[13px] font-semibold text-amber-600">{{ $user->coin_balance }}</div></td>
                                    <td class="px-4 py-3"><div class="text-[13px] text-slate-600">{{ $user->listings_count }}</div></td>
                                    <td class="px-4 py-3"><span class="{{ $statusClass }}">{{ strtoupper($user->status) }}</span></td>
                                    <td class="px-4 py-3 text-[12px] text-slate-500">{{ \Illuminate\Support\Carbon::parse($user->created_at)->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.users.index', array_filter(['q' => $search, 'selected' => $user->id])) }}" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"><x-icon name="info" class="h-4 w-4" /></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($selectedUser)
                <div class="w-80 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="relative bg-gradient-to-br from-slate-800 to-slate-900 p-5 text-white">
                        <a href="{{ route('admin.users.index', array_filter(['q' => $search])) }}" class="absolute right-3 top-3 text-slate-400 transition hover:text-white"><x-icon name="chevron-right" class="h-4 w-4 rotate-180" /></a>
                        <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-600 text-[20px] font-bold text-white">
                            {{ collect(explode(' ', $selectedUser->full_name))->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('') }}
                        </div>
                        <p class="text-[16px] font-bold text-white">{{ $selectedUser->full_name }}</p>
                        <p class="text-[12px] text-slate-300">{{ $selectedUser->email }}</p>
                        <p class="text-[12px] text-slate-300">{{ $selectedUser->phone }}</p>
                        <div class="mt-2">
                            <span class="{{ $selectedUser->status === 'active' ? 'badge-approved' : ($selectedUser->status === 'blocked' ? 'badge-rejected' : 'badge-pending') }}">{{ strtoupper($selectedUser->status) }}</span>
                        </div>
                    </div>

                    <div class="space-y-4 p-4">
                        <div class="grid grid-cols-2 gap-2">
                            <div class="rounded-xl bg-slate-50 p-3"><p class="mt-1 text-[16px] font-bold text-slate-900">{{ $selectedUser->coin_balance }}</p><p class="text-[10px] text-slate-500">Coin Balance</p></div>
                            <div class="rounded-xl bg-slate-50 p-3"><p class="mt-1 text-[16px] font-bold text-slate-900">{{ $selectedUser->listings_count }}</p><p class="text-[10px] text-slate-500">Total Listings</p></div>
                            <div class="rounded-xl bg-slate-50 p-3"><p class="mt-1 text-[16px] font-bold text-slate-900">{{ $selectedUser->total_purchased }}</p><p class="text-[10px] text-slate-500">Total Purchased</p></div>
                            <div class="rounded-xl bg-slate-50 p-3"><p class="mt-1 text-[16px] font-bold text-slate-900">{{ $selectedUser->total_spent }}</p><p class="text-[10px] text-slate-500">Total Spent</p></div>
                        </div>

                        <form method="POST" action="{{ route('admin.users.update-access', $selectedUser->id) }}" class="space-y-2 rounded-xl border border-blue-200 bg-blue-50 p-3">
                            @csrf
                            <div class="flex items-center justify-between">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.05em] text-blue-700">Access Override</p>
                                <span class="rounded-full bg-white px-2 py-1 text-[10px] font-semibold text-blue-700">
                                    {{ strtoupper($selectedUser->wallet_mode ?? 'platform') }}
                                </span>
                            </div>
                            <select name="wallet_mode" class="w-full rounded-xl border border-blue-200 bg-white px-3 py-2.5 text-[13px] text-slate-700 outline-none">
                                <option value="platform" @selected(($selectedUser->wallet_mode ?? 'platform') === 'platform')>Follow platform mode</option>
                                <option value="free" @selected(($selectedUser->wallet_mode ?? 'platform') === 'free')>Always free</option>
                                <option value="paid" @selected(($selectedUser->wallet_mode ?? 'platform') === 'paid')>Always paid</option>
                            </select>
                            <input
                                type="datetime-local"
                                name="free_access_until"
                                value="{{ !empty($selectedUser->free_access_until) ? \Illuminate\Support\Carbon::parse($selectedUser->free_access_until)->format('Y-m-d\TH:i') : '' }}"
                                class="w-full rounded-xl border border-blue-200 bg-white px-3 py-2.5 text-[13px] text-slate-700 outline-none"
                            >
                            <p class="text-[11px] text-blue-700">Set a grace period for testers, early adopters, or VIP users.</p>
                            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-[13px] font-semibold text-white transition hover:bg-blue-700" type="submit">Save Access Rules</button>
                        </form>

                        <div class="space-y-2">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.05em] text-slate-600">Admin Actions</p>

                            <form method="POST" action="{{ route('admin.users.adjust-coins', $selectedUser->id) }}" class="space-y-2 rounded-xl border border-amber-200 bg-amber-50 p-3">
                                @csrf
                                <input class="w-full rounded-xl border border-amber-200 bg-white px-3 py-2.5 text-[13px] text-slate-700 outline-none" type="number" name="amount" placeholder="Use negative to deduct" required>
                                <input class="w-full rounded-xl border border-amber-200 bg-white px-3 py-2.5 text-[13px] text-slate-700 outline-none" name="reason" placeholder="Reason" required>
                                <button class="w-full rounded-xl bg-amber-500 py-2.5 text-[13px] font-semibold text-white transition hover:bg-amber-600" type="submit">Adjust Coins</button>
                            </form>

                            @if ($selectedUser->status === 'active')
                                <button class="flex w-full items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-[13px] font-semibold text-amber-700 transition hover:bg-amber-100" type="button">Suspend Account</button>
                            @else
                                <button class="flex w-full items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-[13px] font-semibold text-emerald-700 transition hover:bg-emerald-100" type="button">Activate Account</button>
                            @endif

                            <button class="flex w-full items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-[13px] font-semibold text-red-600 transition hover:bg-red-100" type="button">Block Account</button>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[11px] text-slate-500">Member since {{ \Illuminate\Support\Carbon::parse($selectedUser->created_at)->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
