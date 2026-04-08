@extends('layouts.app', ['title' => 'Admin Properties'])

@section('content')
    <section class="p-4 sm:p-6">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h1 class="text-[20px] font-bold text-slate-900">Property Management</h1>
                <p class="text-[13px] text-slate-500">Review and approve property listings</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2">
                <x-icon name="info" class="h-4 w-4 text-amber-600" />
                <span class="text-[13px] font-semibold text-amber-700">{{ $counts['pending'] }} Pending</span>
            </div>
        </div>

        <div class="mb-5 flex flex-wrap items-center gap-3">
            <div class="flex gap-1 rounded-xl border border-slate-200 bg-white p-1">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                    <a href="{{ route('admin.properties.index', array_filter(['status' => $value, 'q' => $search])) }}" class="rounded-lg px-3 py-1.5 text-[12px] capitalize transition-colors {{ $statusFilter === $value ? 'bg-slate-900 font-semibold text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.properties.index') }}" class="flex max-w-xs flex-1 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <x-icon name="search" class="h-4 w-4 text-slate-400" />
                <input name="q" value="{{ $search }}" placeholder="Search properties..." class="w-full bg-transparent text-[13px] text-slate-700 outline-none placeholder:text-slate-400">
            </form>
        </div>

        <div class="flex gap-5">
            <div class="{{ $selected ? 'hidden lg:block lg:w-96 shrink-0' : 'flex-1' }}">
                <div class="space-y-3">
                    @if ($items->isEmpty())
                        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center">
                            <div class="mx-auto mb-2 flex justify-center text-slate-300"><x-icon name="info" class="h-8 w-8" /></div>
                            <p class="text-[14px] text-slate-500">No properties in this category</p>
                        </div>
                    @endif

                    @foreach ($items as $item)
                        @php $isSelected = $selected && $selected->id === $item->id; @endphp
                        <a href="{{ route('admin.properties.index', array_filter(['status' => $statusFilter, 'q' => $search, 'selected' => $item->id])) }}" class="block rounded-xl border-2 bg-white p-4 transition-all hover:shadow-md {{ $isSelected ? 'border-red-500' : 'border-slate-200' }}">
                            <div class="flex items-start gap-3">
                                <div class="h-14 w-16 shrink-0 rounded-lg bg-slate-200 bg-cover bg-center" style="{{ $item->thumbnail ? "background-image:url('{$item->thumbnail}');" : '' }}"></div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="truncate text-[13px] font-semibold text-slate-900">{{ $item->title }}</h3>
                                        <span class="{{ $item->status === 'approved' ? 'badge-approved' : ($item->status === 'rejected' ? 'badge-rejected' : 'badge-pending') }}">{{ strtoupper($item->status) }}</span>
                                    </div>
                                    <div class="mt-1">
                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ ($item->availability_status ?? 'available') === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                            {{ str(($item->availability_status ?? 'available'))->headline() }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $item->area }}, {{ $item->district }}</p>
                                    <div class="mt-1 flex items-center gap-3 text-[11px] text-slate-400">
                                        <span>{{ $item->owner_name }}</span>
                                        <span>{{ \Illuminate\Support\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($selected)
                <div class="flex-1 overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="relative h-52">
                        <div class="h-full w-full bg-slate-200 bg-cover bg-center" style="{{ $selected->thumbnail ? "background-image:url('{$selected->thumbnail}');" : '' }}"></div>
                        <div class="absolute bottom-3 right-3 rounded-lg bg-black/60 px-2 py-1 text-[11px] text-white">{{ DB::table('property_images')->where('property_id', $selected->id)->count() }} images</div>
                        <div class="absolute left-3 top-3 rounded-lg bg-white px-2 py-1 text-[11px] font-semibold text-slate-900 shadow">#{{ $selected->id }} | {{ ucfirst($selected->property_type) }}</div>
                    </div>

                    <div class="p-5">
                        <div class="mb-4">
                            <h2 class="mb-1 text-[18px] font-bold text-slate-900">{{ $selected->title }}</h2>
                            <div class="mb-2 text-[13px] text-slate-500">{{ $selected->area }}, {{ $selected->district }}, {{ $selected->province }}</div>
                            <div class="text-[20px] font-bold text-red-600">NPR {{ number_format($selected->price) }}</div>
                        </div>

                        <div class="mb-4 rounded-xl bg-slate-50 p-4">
                            <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Submitted By</p>
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-violet-100 text-[13px] font-bold text-violet-700">{{ strtoupper(substr($selected->owner_name, 0, 1)) }}</div>
                                <div>
                                    <p class="text-[14px] font-semibold text-slate-900">{{ $selected->owner_name }}</p>
                                    <p class="text-[12px] text-slate-500">{{ $selected->owner_email }}</p>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <div><p class="text-[10px] text-slate-400">Submitted</p><p class="text-[12px] font-semibold text-slate-700">{{ \Illuminate\Support\Carbon::parse($selected->created_at)->diffForHumans() }}</p></div>
                                <div><p class="text-[10px] text-slate-400">Status</p><p class="text-[12px] font-semibold text-slate-700">{{ ucfirst($selected->status) }}</p></div>
                                <div><p class="text-[10px] text-slate-400">Type</p><p class="text-[12px] font-semibold text-slate-700">{{ ucfirst($selected->property_type) }}</p></div>
                                <div><p class="text-[10px] text-slate-400">Price</p><p class="text-[12px] font-semibold text-slate-700">NPR {{ number_format($selected->price) }}</p></div>
                                <div><p class="text-[10px] text-slate-400">Availability</p><p class="text-[12px] font-semibold text-slate-700">{{ str(($selected->availability_status ?? 'available'))->headline() }}</p></div>
                                <div><p class="text-[10px] text-slate-400">Views</p><p class="text-[12px] font-semibold text-slate-700">{{ number_format($selected->view_count ?? 0) }}</p></div>
                            </div>
                        </div>

                        <div class="mb-5 rounded-xl bg-slate-50 p-3">
                            <p class="text-[12px] leading-7 text-slate-600">{{ $selected->description }}</p>
                        </div>

                        @if ($selected->status === 'pending')
                            <div class="flex gap-3">
                                <form method="POST" action="{{ route('admin.properties.reject', $selected->id) }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="approval_notes" value="Rejected from admin properties review.">
                                    <button class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 py-3 text-[14px] font-semibold text-red-600 transition hover:bg-red-100" type="submit">Reject</button>
                                </form>
                                <button class="flex-1 rounded-xl border border-slate-200 bg-slate-100 py-3 text-[14px] font-semibold text-slate-700 transition hover:bg-slate-200" type="button">Request Changes</button>
                                <form method="POST" action="{{ route('admin.properties.approve', $selected->id) }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="approval_notes" value="Approved from admin properties review.">
                                    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 py-3 text-[14px] font-semibold text-white transition hover:bg-emerald-700" type="submit">Approve</button>
                                </form>
                            </div>
                        @elseif ($selected->status === 'approved')
                            <div class="flex items-center justify-center gap-2 rounded-xl bg-emerald-50 py-3 text-[14px] font-semibold text-emerald-700">Property Approved - Notification sent to user</div>
                        @else
                            <div class="flex items-center justify-center gap-2 rounded-xl bg-red-50 py-3 text-[14px] font-semibold text-red-700">Property Rejected - Coins refunded to user</div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
