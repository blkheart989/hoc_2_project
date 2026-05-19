<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return view('auth.login');
        }
        
        // OPTIMIZATION: Cache user wallet for 5 minutes (READ ONLY - no lock needed)
        $wallet = Cache::remember('user_wallet_' . $userId, 300, function() use ($userId) {
            $wallet = DB::table('user_wallets')->where('user_id', $userId)->first();
            
            // If wallet doesn't exist, create one
            if (!$wallet) {
                // CRITICAL: Use lockForUpdate when creating wallet to prevent duplicates
                DB::beginTransaction();
                try {
                    $wallet = DB::table('user_wallets')
                        ->where('user_id', $userId)
                        ->lockForUpdate()
                        ->first();
                    
                    if (!$wallet) {
                        $walletId = DB::table('user_wallets')->insertGetId([
                            'user_id' => $userId,
                            'recharge_wallet' => 0,
                            'balance_wallet' => 0,
                            'total_invested' => 0,
                            'total_earned' => 0,
                            'total_commission' => 0,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        $wallet = DB::table('user_wallets')->where('id', $walletId)->first();
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
            }
            return $wallet;
        });
        
        // READ OPERATIONS - No lock needed (only SELECT queries)
        $userStats = DB::table('user_investments')
            ->where('user_id', $userId)
            ->select(
                DB::raw('COUNT(CASE WHEN status = "active" THEN 1 END) as active_investments'),
                DB::raw('COALESCE(SUM(invested_amount), 0) as total_invested'),
                DB::raw('COALESCE(SUM(total_earned), 0) as total_earned')
            )
            ->first();
        
        $referralStats = DB::table('referral_relationships')
            ->where('referrer_id', $userId)
            ->select(DB::raw('COUNT(*) as referral_count'))
            ->first();
        
        $totalCommission = DB::table('referral_commissions')
            ->where('referrer_id', $userId)
            ->sum('commission_amount');
        
        return view('frontend.index', compact(
            'wallet', 
            'userStats',
            'referralStats',
            'totalCommission'
        ));
    }
}