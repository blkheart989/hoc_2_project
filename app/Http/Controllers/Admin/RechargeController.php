<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RechargeController extends Controller
{
    public function index()
    {
        $requests = DB::table('recharge_requests')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.recharge-requests', compact('requests'));
    }
    
    public function approve($id)
    {
        DB::beginTransaction();
        
        try {
            // Get recharge request with lock
            $request = DB::table('recharge_requests')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();
            
            if (!$request || $request->status != 'pending') {
                DB::rollBack();
                return back()->with('error', 'Request already processed');
            }
            
            $userId = $request->user_id;
            $amount = $request->amount;
            
            // Update request status
            DB::table('recharge_requests')
                ->where('id', $id)
                ->update([
                    'status' => 'approved',
                    'approved_at' => now(),
                    'updated_at' => now()
                ]);
            
            // ========== 1. ADD TO USER'S RECHARGE WALLET ==========
            $wallet = DB::table('user_wallets')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();
            
            if ($wallet) {
                DB::table('user_wallets')
                    ->where('user_id', $userId)
                    ->increment('recharge_wallet', $amount);
            } else {
                DB::table('user_wallets')->insert([
                    'user_id' => $userId,
                    'recharge_wallet' => $amount,
                    'balance_wallet' => 0,
                    'total_invested' => 0,
                    'total_earned' => 0,
                    'total_commission' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            // ========== 2. GIVE 3% JOINING BONUS TO THE USER HIMSELF ==========
            $selfBonus = ($amount * 3) / 100;
            if ($selfBonus > 0) {
                $userWallet = DB::table('user_wallets')
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();
                
                if ($userWallet) {
                    DB::table('user_wallets')
                        ->where('user_id', $userId)
                        ->increment('balance_wallet', $selfBonus);
                    
                    DB::table('user_wallets')
                        ->where('user_id', $userId)
                        ->increment('total_commission', $selfBonus);
                } else {
                    DB::table('user_wallets')->insert([
                        'user_id' => $userId,
                        'balance_wallet' => $selfBonus,
                        'total_commission' => $selfBonus,
                        'recharge_wallet' => 0,
                        'total_invested' => 0,
                        'total_earned' => 0,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
                
                DB::table('referral_commissions')->insert([
                    'referrer_id' => $userId,
                    'referred_id' => $userId,
                    'level' => 0,
                    'type' => 'self_joining_bonus',
                    'investment_amount' => $amount,
                    'commission_percentage' => 3,
                    'commission_amount' => $selfBonus,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                Log::info("Self joining bonus of ₹{$selfBonus} credited to user {$userId}");
            }
            
            // ========== 3. GIVE COMMISSION TO UPLINE REFERRERS (4%,3%,2%,1%) ==========
            $percentages = [
                1 => 4,  // Level 1: 4%
                2 => 3,  // Level 2: 3%
                3 => 2,  // Level 3: 2%
                4 => 1   // Level 4: 1%
            ];
            
            $currentUserId = $userId;
            
            for ($level = 1; $level <= 4; $level++) {
                // Get the user's referrer
                $user = DB::table('users')->where('id', $currentUserId)->first();
                
                if (!$user || !$user->referred_by) break;
                
                $referrer = DB::table('users')
                    ->where('referral_code', $user->referred_by)
                    ->first();
                
                if (!$referrer) break;
                
                $percentage = $percentages[$level];
                $commissionAmount = ($amount * $percentage) / 100;
                
                if ($commissionAmount > 0) {
                    // Lock referrer wallet
                    $referrerWallet = DB::table('user_wallets')
                        ->where('user_id', $referrer->id)
                        ->lockForUpdate()
                        ->first();
                    
                    if ($referrerWallet) {
                        DB::table('user_wallets')
                            ->where('user_id', $referrer->id)
                            ->increment('balance_wallet', $commissionAmount);
                        
                        DB::table('user_wallets')
                            ->where('user_id', $referrer->id)
                            ->increment('total_commission', $commissionAmount);
                    } else {
                        DB::table('user_wallets')->insert([
                            'user_id' => $referrer->id,
                            'balance_wallet' => $commissionAmount,
                            'total_commission' => $commissionAmount,
                            'recharge_wallet' => 0,
                            'total_invested' => 0,
                            'total_earned' => 0,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                    
                    // Record commission
                    DB::table('referral_commissions')->insert([
                        'referrer_id' => $referrer->id,
                        'referred_id' => $userId,
                        'level' => $level,
                        'type' => 'recharge_commission',
                        'investment_amount' => $amount,
                        'commission_percentage' => $percentage,
                        'commission_amount' => $commissionAmount,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    // Update referral relationship
                    DB::table('referral_relationships')
                        ->where('referrer_id', $referrer->id)
                        ->where('referred_id', $userId)
                        ->where('level', $level)
                        ->increment('total_investment', $amount);
                    
                    DB::table('referral_relationships')
                        ->where('referrer_id', $referrer->id)
                        ->where('referred_id', $userId)
                        ->where('level', $level)
                        ->increment('total_commission', $commissionAmount);
                    
                    Log::info("Recharge commission of ₹{$commissionAmount} ({$percentage}%) credited to referrer {$referrer->id} (Level {$level}) from user {$userId}");
                }
                
                $currentUserId = $referrer->id;
            }
            
            DB::commit();
            
            // Calculate total distributed
            $totalDistributed = $selfBonus;
            $commissionRates = [4,3,2,1];
            foreach ($commissionRates as $rate) {
                $totalDistributed += ($amount * $rate) / 100;
            }
            
            return back()->with('success', "✅ Recharge approved!\n\n".
                "💰 Amount: ₹" . number_format($amount) . "\n".
                "👤 User gets 3% self bonus: ₹" . number_format($selfBonus) . "\n".
                "👥 Upline commissions (4%,3%,2%,1%): ₹" . number_format($totalDistributed - $selfBonus) . "\n".
                "📊 Total distributed: ₹" . number_format($totalDistributed) . " (" . round(($totalDistributed / $amount) * 100) . "%)");
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Recharge approval failed: " . $e->getMessage());
            return back()->with('error', 'Failed to approve: ' . $e->getMessage());
        }
    }
    
    public function reject($id)
    {
        DB::table('recharge_requests')
            ->where('id', $id)
            ->update([
                'status' => 'rejected',
                'updated_at' => now()
            ]);
        
        return back()->with('success', 'Recharge request rejected');
    }
}