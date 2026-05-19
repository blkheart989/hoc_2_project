<?php

namespace App\Http\Controllers\Frontend;

use App\Traits\CappingTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MiningController extends Controller
{
    use CappingTrait;

    // OPTIMIZATION: Cache mining packages for 1 hour
    public function index()
    {
        $packages = Cache::remember('mining_packages', 3600, function() {
            return DB::table('mining_packages')
                ->where('is_active', 1)
                ->orderBy('price', 'asc')
                ->get();
        });
        
        return view('frontend.mining', compact('packages'));
    }
    
    public function invest(Request $request)
    {
        $userId = Session::get('user_id');
        
        // Security: Check if user is logged in
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        // Security: Validate request
        $request->validate([
            'package_id' => 'required|exists:mining_packages,id',
            'amount' => 'required|numeric|min:1'
        ]);
        
        // Security: Check if user is capped
        $capStatus = $this->checkAndApplyCap($userId);
        if ($capStatus['capped']) {
            return response()->json(['success' => false, 'message' => $capStatus['message']], 403);
        }
        
        DB::beginTransaction();
        
        try {
            // Security: Get package with lock (prevents race conditions)
            $package = DB::table('mining_packages')
                ->where('id', $request->package_id)
                ->lockForUpdate()
                ->first();
            
            if (!$package) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Package not found'], 404);
            }
            
            if ($package->stock <= 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Package out of stock!'], 400);
            }
            
            // Security: Check VIP level for package purchase
            $vipCheck = $this->canPurchasePackage($userId, $package->price);
            if (!$vipCheck['allowed']) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => $vipCheck['message']], 403);
            }
            
            // Security: Get user wallet with lock
            $wallet = DB::table('user_wallets')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();
            
            if (!$wallet) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
            }
            
            // Security: Check sufficient balance
            if ($wallet->recharge_wallet < $package->price) {
                DB::rollBack();
                return response()->json([
                    'success' => false, 
                    'message' => 'Insufficient balance in Recharge Wallet. Need: ₹' . number_format($package->price - $wallet->recharge_wallet)
                ], 400);
            }
            
            // Security: Check purchase limit
            $userPurchases = DB::table('user_investments')
                ->where('user_id', $userId)
                ->where('package_id', $package->id)
                ->where('status', 'active')
                ->count();
            
            if ($userPurchases >= $package->purchase_limit) {
                DB::rollBack();
                return response()->json([
                    'success' => false, 
                    'message' => 'Purchase limit reached! You can only buy this package ' . $package->purchase_limit . ' time(s).'
                ], 400);
            }
            
            // Get user details
            $user = DB::table('users')->where('id', $userId)->first();
            
            if (!$user) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'User not found'], 404);
            }
            
            // Security: Deduct from recharge wallet
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->decrement('recharge_wallet', $package->price);
            
            // Update total invested
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->increment('total_invested', $package->price);
            
            // Security: Create investment record
            $investmentId = DB::table('user_investments')->insertGetId([
                'user_id' => $userId,
                'user_name' => $user->name,
                'user_email' => $user->email ?? '',
                'package_id' => $package->id,
                'package_name' => $package->name,
                'invested_amount' => $package->price,
                'daily_earning' => $package->daily_income,
                'term_days' => $package->term_days,
                'days_completed' => 0,
                'total_earned' => 0,
                'status' => 'active',
                'start_date' => date('Y-m-d'),
                'end_date' => date('Y-m-d', strtotime("+{$package->term_days} days")),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Security: Decrease stock
            DB::table('mining_packages')
                ->where('id', $package->id)
                ->decrement('stock', 1);
            
            // Clear package cache
            Cache::forget('mining_packages');
            
            // ========== NO INVESTMENT COMMISSION - REMOVED ==========
            // Only Direct Milestone Bonuses remain (based on direct referrals count)
            
            // ========== BONUS CHECKS FOR REFERRER ==========
            if ($user && $user->referred_by) {
                $referrer = DB::table('users')->where('referral_code', $user->referred_by)->first();
                if ($referrer) {
                    // 1. Update referrer's VIP level
                    $this->updateVipLevel($referrer->id);
                    
                    // 2. Check and award Direct Referral Milestone Bonuses (3,5,10,25,50,100)
                    $this->checkAndAwardDirectMilestoneBonuses($referrer->id);
                }
            }
            
            // Update current user's VIP level
            $this->updateVipLevel($userId);
            
            DB::commit();
            
            // Log successful investment
            Log::info("User {$userId} invested ₹{$package->price} in package {$package->name}");
            
            return response()->json([
                'success' => true,
                'message' => '✅ Investment successful! You will earn ₹' . number_format($package->daily_income) . ' daily.'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Investment failed for user {$userId}: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Investment failed: ' . $e->getMessage()], 500);
        }
    }
    
    // NOTE: receiveEarning is kept but users no longer see the claim button
    // Admin processes daily earnings automatically
    public function receiveEarning($investmentId)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        DB::beginTransaction();
        
        try {
            // Security: Lock investment record
            $investment = DB::table('user_investments')
                ->where('id', $investmentId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();
            
            if (!$investment) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Investment not found'], 404);
            }
            
            if ($investment->status !== 'active') {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Investment is not active'], 400);
            }
            
            // Security: Check for duplicate claim today
            $lastClaim = DB::table('daily_wallet')
                ->where('user_id', $userId)
                ->where('investment_id', $investmentId)
                ->whereDate('credit_date', date('Y-m-d'))
                ->exists();
            
            if ($lastClaim) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Daily earning already claimed today!'], 400);
            }
            
            $dailyEarning = $investment->daily_earning;
            
            // Security: Lock wallet before updating
            $wallet = DB::table('user_wallets')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();
            
            if (!$wallet) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
            }
            
            // Add to balance wallet
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->increment('balance_wallet', $dailyEarning);
            
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->increment('total_earned', $dailyEarning);
            
            // Update investment
            DB::table('user_investments')
                ->where('id', $investmentId)
                ->increment('total_earned', $dailyEarning);
            
            DB::table('user_investments')
                ->where('id', $investmentId)
                ->increment('days_completed', 1);
            
            // Record in daily wallet
            DB::table('daily_wallet')->insert([
                'user_id' => $userId,
                'investment_id' => $investmentId,
                'amount_credited' => $dailyEarning,
                'credit_date' => date('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Check if investment is completed
            $updated = DB::table('user_investments')->where('id', $investmentId)->first();
            if ($updated->days_completed >= $updated->term_days) {
                DB::table('user_investments')
                    ->where('id', $investmentId)
                    ->update(['status' => 'completed']);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => '₹' . number_format($dailyEarning) . ' credited to your Balance Wallet!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Receive earning failed for user {$userId}, investment {$investmentId}: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to receive earning: ' . $e->getMessage()], 500);
        }
    }
    
    public function myInvestments()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        // Security: Only get user's own investments
        $investments = DB::table('user_investments')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $wallet = DB::table('user_wallets')->where('user_id', $userId)->first();
        
        return view('frontend.my-investments', compact('investments', 'wallet'));
    }
}