<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function showLogin()
    {
        return view('auth.login', ['presetAccountType' => 'user']);
    }

    public function showAdminLogin()
    {
        return view('auth.login', ['presetAccountType' => 'admin']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'account_type' => ['required', Rule::in(['user', 'admin'])],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($credentials['account_type'] === 'admin') {
            $admin = DB::table('admin_users')->where('email', $credentials['email'])->first();

            if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
                return back()->withInput()->with('error', 'Invalid admin credentials.');
            }

            $request->session()->forget('user_id');
            $request->session()->put('admin_user_id', $admin->id);

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, admin.');
        }

        $user = DB::table('users')->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withInput()->with('error', 'Invalid user credentials.');
        }

        if (! $user->email_verified_at || ! $user->phone_verified_at) {
            return redirect()->route('auth.verify.form', ['user' => $user->id])
                ->with('error', 'Please verify OTP before logging in.');
        }

        $request->session()->forget('admin_user_id');
        $request->session()->put('user_id', $user->id);

        return redirect()->route('dashboard')->with('success', 'Welcome back.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $userId = DB::table('users')->insertGetId([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
            'coin_balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otp = $this->marketplace->createOtp($userId);

        $redirect = redirect()->route('auth.verify.form', ['user' => $userId])
            ->with('success', 'Account created. Verify OTP to activate your account.');

        if ($this->marketplace->shouldExposeOtpForDebug()) {
            $redirect->with('dev_otp', $otp);
        }

        return $redirect;
    }

    public function showVerify(int $user)
    {
        $record = DB::table('users')->find($user);
        abort_if(! $record, 404);

        if ($record->email_verified_at && $record->phone_verified_at) {
            return redirect()->route('auth.login.form')->with('success', 'This account is already verified. Please log in.');
        }

        return view('auth.verify', [
            'user' => $record,
            'latestOtp' => $this->marketplace->shouldExposeOtpForDebug()
                ? $this->marketplace->latestOtp($user)
                : null,
            'showDebugOtp' => $this->marketplace->shouldExposeOtpForDebug(),
        ]);
    }

    public function verify(Request $request, int $user)
    {
        $data = $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        try {
            $result = $this->marketplace->completeOtpVerification($user, $data['otp']);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $request->session()->put('user_id', $user);

        $message = $result['bonus_awarded']
            ? "OTP verified successfully. {$result['bonus']} welcome coins were added to your wallet."
            : 'OTP verified successfully.';

        return redirect()->route('dashboard')->with('success', $message);
    }

    public function resendOtp(int $user)
    {
        $record = DB::table('users')->find($user);
        abort_if(! $record, 404);

        if ($record->email_verified_at && $record->phone_verified_at) {
            return back()->with('error', 'This account is already verified.');
        }

        $otp = $this->marketplace->createOtp($user);

        $redirect = back()->with('success', 'A new OTP has been generated.');

        if ($this->marketplace->shouldExposeOtpForDebug()) {
            $redirect->with('dev_otp', $otp);
        }

        return $redirect;
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'admin_user_id']);

        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
