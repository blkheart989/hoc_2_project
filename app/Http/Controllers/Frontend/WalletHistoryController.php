<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class WalletHistoryController extends Controller
{
    public function index()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        // OPTIMIZATION: Cache wallet for 5 minutes (READ ONLY)
        $wallet = Cache::remember('user_wallet_' . $userId, 300, function() use ($userId) {
            $wallet = DB::table('user_wallets')->where('user_id', $userId)->first();
            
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
            return $wallet;
        });
        
        // OPTIMIZATION: Get daily earnings with package names in ONE query (JOIN)
        $dailyEarnings = DB::table('daily_wallet')
            ->leftJoin('user_investments', 'daily_wallet.investment_id', '=', 'user_investments.id')
            ->where('daily_wallet.user_id', $userId)
            ->select(
                'daily_wallet.*',
                DB::raw('COALESCE(user_investments.package_name, "Mining Income") as package_name')
            )
            ->orderBy('daily_wallet.created_at', 'desc')
            ->paginate(20, ['*'], 'earnings_page');
        
        // OPTIMIZATION: Get withdrawals with pagination
        $withdrawals = DB::table('withdrawals')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20, ['*'], 'withdrawals_page');
        
        // OPTIMIZATION: Get recharges with pagination
        $recharges = DB::table('recharge_requests')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20, ['*'], 'recharges_page');
        
        // OPTIMIZATION: Get commissions with referred user names in ONE JOIN query
        $commissions = DB::table('referral_commissions')
            ->leftJoin('users', 'referral_commissions.referred_id', '=', 'users.id')
            ->where('referral_commissions.referrer_id', $userId)
            ->select(
                'referral_commissions.*',
                DB::raw('COALESCE(users.name, "User") as referred_user')
            )
            ->orderBy('referral_commissions.created_at', 'desc')
            ->paginate(20, ['*'], 'commissions_page');
        
        // OPTIMIZATION: Calculate totals in SINGLE queries
        $totalEarned = DB::table('daily_wallet')
            ->where('user_id', $userId)
            ->sum('amount_credited');
        
        $totalWithdrawn = DB::table('withdrawals')
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');
        
        return view('frontend.wallet-history', compact(
            'wallet', 'dailyEarnings', 'withdrawals', 
            'recharges', 'commissions', 'totalEarned', 'totalWithdrawn'
        ));
    }
}