<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletApiController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function show(Request $request)
    {
        $userId = (int) $request->attributes->get('api_user_id');

        return response()->json([
            'success' => true,
            'data' => [
                'balance' => (int) DB::table('users')->where('id', $userId)->value('coin_balance'),
                'transactions' => DB::table('coin_transactions')->where('user_id', $userId)->latest('id')->limit(20)->get(),
            ],
        ]);
    }

    public function packages()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'packages' => $this->marketplace->getPackages(),
                'gateways' => $this->marketplace->getGateways(),
            ],
        ]);
    }
}
