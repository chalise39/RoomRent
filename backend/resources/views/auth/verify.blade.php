@extends('layouts.app', ['title' => 'Verify OTP'])

@section('content')
    <div class="mx-auto max-w-xl py-10">
        <div class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-sm">
            <div class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[13px] font-medium text-red-600">OTP Verification</div>
            <h1 class="mt-5 text-3xl font-bold text-slate-900">Verify {{ $user->full_name }}</h1>
            <p class="mt-3 text-sm leading-7 text-slate-500">OTP expires in 10 minutes. @if ($showDebugOtp) In this local build, the latest generated OTP is shown below for testing. @endif</p>

            @if ($showDebugOtp && (session('dev_otp') || $latestOtp))
                <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    Development OTP: <strong>{{ session('dev_otp', $latestOtp?->otp_code) }}</strong>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.verify', $user->id) }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="otp" class="block text-sm font-semibold text-slate-600">OTP Code</label>
                    <input id="otp" name="otp" maxlength="6" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-center text-2xl font-bold tracking-[0.5em] text-slate-700 outline-none">
                </div>
                <button class="w-full rounded-xl bg-red-600 py-3 text-sm font-semibold text-white transition hover:bg-red-700" type="submit">Verify and activate</button>
            </form>

            <form method="POST" action="{{ route('auth.verify.resend', $user->id) }}" class="mt-4">
                @csrf
                <button class="w-full rounded-xl border border-slate-200 bg-slate-100 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200" type="submit">Generate new OTP</button>
            </form>
        </div>
    </div>
@endsection
