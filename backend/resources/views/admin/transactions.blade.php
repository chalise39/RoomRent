@extends('layouts.app', ['title' => 'Admin Transactions'])

@section('content')
    @php
        $statusStyles = [
            'completed' => 'bg-emerald-100 text-emerald-700',
            'failed' => 'bg-red-100 text-red-700',
            'pending' => 'bg-amber-100 text-amber-700',
            'refunded' => 'bg-blue-100 text-blue-700',
        ];
        $statusLabels = [
            'completed' => 'Completed',
            'failed' => 'Failed',
            'pending' => 'Pending',
            'refunded' => 'Refunded',
        ];
    @endphp

    <section class="space-y-5 p-4 sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-[20px] font-bold text-slate-900">Transactions</h1>
                <p class="text-[13px] text-slate-500">Payment history & coin purchases</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2">
                <p class="text-[11px] font-semibold text-emerald-500">Today's Revenue</p>
                <p class="text-[18px] font-extrabold text-emerald-700">NPR {{ number_format($summary['revenue']) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ([
                ['label' => 'Total', 'value' => $summary['total'], 'status' => 'all', 'classes' => 'border-slate-200 bg-slate-50 text-slate-700'],
                ['label' => 'Completed', 'value' => $summary['completed'], 'status' => 'completed', 'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
                ['label' => 'Failed', 'value' => $summary['failed'], 'status' => 'failed', 'classes' => 'border-red-200 bg-red-50 text-red-700'],
                ['label' => 'Pending', 'value' => $summary['pending'], 'status' => 'pending', 'classes' => 'border-amber-200 bg-amber-50 text-amber-700'],
            ] as $card)
                <a
                    href="{{ route('admin.transactions.index', array_filter(['status' => $card['status'], 'q' => $search, 'selected' => optional($selectedTx)->id])) }}"
                    class="rounded-2xl border p-3 text-left transition hover:shadow-sm {{ $card['classes'] }}"
                >
                    <p class="text-[22px] font-extrabold">{{ $card['value'] }}</p>
                    <p class="text-[12px]">{{ $card['label'] }}</p>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-col gap-3 lg:flex-row">
            <div class="flex flex-1 items-center gap-2 rounded-2xl border border-slate-200 bg-white px-3 py-2.5">
                <x-icon name="search" class="h-4 w-4 text-slate-400" />
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search by user, ID..."
                    class="w-full bg-transparent text-[13px] text-slate-700 outline-none placeholder:text-slate-400"
                >
            </div>
            <input type="hidden" name="selected" value="{{ optional($selectedTx)->id }}">
            <select name="status" class="rounded-2xl border border-slate-200 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none">
                <option value="all" @selected($filterStatus === 'all')>All Status</option>
                <option value="completed" @selected($filterStatus === 'completed')>Completed</option>
                <option value="failed" @selected($filterStatus === 'failed')>Failed</option>
                <option value="pending" @selected($filterStatus === 'pending')>Pending</option>
                <option value="refunded" @selected($filterStatus === 'refunded')>Refunded</option>
            </select>
            <select class="rounded-2xl border border-slate-200 bg-white px-3 py-2 text-[13px] text-slate-700 outline-none">
                <option>Today</option>
                <option>This week</option>
                <option>This month</option>
            </select>
        </form>

        <div class="flex gap-5">
            <div class="flex-1 overflow-hidden rounded-2xl border border-slate-200 bg-white {{ $selectedTx ? 'hidden lg:block' : '' }}">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50">
                                @foreach (['Transaction ID', 'User', 'Package', 'Amount', 'Method', 'Status', 'Time'] as $heading)
                                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-[0.5px] text-slate-500">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($transactions as $tx)
                                @php
                                    $isSelected = optional($selectedTx)->id === $tx->id;
                                    $detailQuery = array_filter(['status' => $filterStatus, 'q' => $search, 'selected' => $tx->id]);
                                    $statusClass = $statusStyles[$tx->status] ?? 'bg-slate-100 text-slate-700';
                                    $label = $statusLabels[$tx->status] ?? ucfirst($tx->status);
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50 {{ $isSelected ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.transactions.index', $detailQuery) }}" class="inline-block rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-700">
                                            {{ $tx->external_transaction_id ?: 'P_'.$tx->id }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-[13px] font-medium text-slate-900">{{ $tx->user_name }}</td>
                                    <td class="px-4 py-3">
                                        <p class="text-[12px] font-medium text-slate-700">{{ $tx->package_name }}</p>
                                        <p class="mt-0.5 text-[10px] text-amber-600">{{ $tx->coins_credited }} coins</p>
                                    </td>
                                    <td class="px-4 py-3 text-[13px] font-semibold text-slate-900">NPR {{ number_format($tx->amount_npr) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $tx->gateway === 'esewa' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                                            {{ $tx->gateway === 'esewa' ? 'eSewa' : 'Khalti' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $statusClass }}">{{ $label }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-[11px] text-slate-500">{{ \Illuminate\Support\Carbon::parse($tx->created_at)->format('M d, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">No transactions match your current filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($selectedTx)
                @php
                    $selectedStatusClass = $statusStyles[$selectedTx->status] ?? 'bg-slate-100 text-slate-700';
                    $selectedLabel = $statusLabels[$selectedTx->status] ?? ucfirst($selectedTx->status);
                @endphp
                <div class="w-72 shrink-0 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-[15px] font-bold text-slate-900">Transaction Details</h3>
                        <a href="{{ route('admin.transactions.index', array_filter(['status' => $filterStatus, 'q' => $search])) }}" class="text-sm text-slate-400 transition hover:text-slate-600">Close</a>
                    </div>

                    <div class="mb-4 flex items-center justify-center gap-2 rounded-2xl py-3 text-[14px] font-semibold {{ $selectedStatusClass }}">
                        {{ $selectedLabel }}
                    </div>

                    <div class="mb-4 space-y-3">
                        @foreach ([
                            'Transaction ID' => ($selectedTx->external_transaction_id ?: 'P_'.$selectedTx->id),
                            'User' => $selectedTx->user_name,
                            'Package' => $selectedTx->package_name.' ('.$selectedTx->coins_credited.' coins)',
                            'Amount' => 'NPR '.number_format($selectedTx->amount_npr),
                            'Gateway' => $selectedTx->gateway === 'esewa' ? 'eSewa' : 'Khalti',
                            'Time' => \Illuminate\Support\Carbon::parse($selectedTx->created_at)->format('h:i A'),
                            'Date' => \Illuminate\Support\Carbon::parse($selectedTx->created_at)->format('M d, Y'),
                        ] as $label => $value)
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[12px] text-slate-500">{{ $label }}</span>
                                <span class="text-right text-[12px] font-semibold text-slate-900">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if ($selectedTx->status === 'failed')
                        <div class="space-y-2">
                            <div class="mb-3 rounded-2xl border border-red-200 bg-red-50 p-3">
                                <p class="text-[11px] font-semibold text-red-700">Gateway Error</p>
                                <p class="text-[11px] text-red-600">This payment needs review before crediting coins.</p>
                            </div>
                            <button class="w-full rounded-2xl bg-emerald-600 py-2.5 text-[13px] font-semibold text-white transition hover:bg-emerald-700" type="button">Mark as Completed</button>
                            <button class="w-full rounded-2xl bg-slate-100 py-2.5 text-[13px] font-semibold text-slate-700 transition hover:bg-slate-200" type="button">Contact User</button>
                        </div>
                    @elseif ($selectedTx->status === 'pending')
                        <div class="space-y-2">
                            <div class="mb-3 rounded-2xl border border-amber-200 bg-amber-50 p-3">
                                <p class="text-[11px] text-amber-700">Awaiting payment gateway confirmation</p>
                            </div>
                            <button class="w-full rounded-2xl bg-emerald-600 py-2.5 text-[13px] font-semibold text-white transition hover:bg-emerald-700" type="button">Verify Manually</button>
                        </div>
                    @elseif ($selectedTx->status === 'completed')
                        <button class="w-full rounded-2xl border border-blue-200 bg-blue-50 py-2.5 text-[13px] font-semibold text-blue-700 transition hover:bg-blue-100" type="button">Issue Refund</button>
                    @elseif ($selectedTx->status === 'refunded')
                        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-3 text-[12px] text-blue-700">
                            Refund already issued for this transaction.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
