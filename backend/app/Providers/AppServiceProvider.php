<?php

namespace App\Providers;

use App\Services\MarketplaceService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('auth-login', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(20)->by($request->ip()),
            ];
        });

        RateLimiter::for('auth-register', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(3)->by($request->ip()),
                Limit::perHour(10)->by($email ?: $request->ip()),
            ];
        });

        RateLimiter::for('auth-otp', function (Request $request) {
            $userKey = (string) ($request->input('user_id') ?: $request->route('user') ?: 'guest');

            return [
                Limit::perMinute(5)->by($userKey.'|'.$request->ip()),
                Limit::perHour(20)->by($request->ip()),
            ];
        });

        RateLimiter::for('payment-initiate', function (Request $request) {
            $userKey = (string) (session('user_id') ?: $request->attributes->get('api_user_id') ?: 'guest');

            return [
                Limit::perMinute(5)->by($userKey.'|'.$request->ip()),
                Limit::perHour(25)->by($userKey),
            ];
        });

        View::composer('*', function ($view): void {
            $view->with('currentUser', session()->has('user_id')
                ? DB::table('users')->find(session('user_id'))
                : null);

            $view->with('currentAdmin', session()->has('admin_user_id')
                ? DB::table('admin_users')->find(session('admin_user_id'))
                : null);

            $view->with('appBranding', app(MarketplaceService::class)->getBranding());
        });
    }
}
