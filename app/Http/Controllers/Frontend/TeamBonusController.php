<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TeamBonusController extends Controller
{
    public function getMyBonuses()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        // Get earned bonuses
        $bonuses = DB::table('team_bonuses')
            ->where('user_id', $userId)
            ->orderBy('milestone', 'asc')
            ->get();
        
        $totalBonus = $bonuses->sum('bonus_amount');
        
        // ✅ CORRECT: Count ONLY referrals who have made investments (active investors)
        $currentTeamCount = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('ui.status', 'active')
            ->distinct('rr.referred_id')
            ->count('rr.referred_id');
        
        // Next milestone
        $nextMilestone = null;
        $nextAmount = null;
        $needed = 0;
        
        if ($currentTeamCount < 5) {
            $nextMilestone = 5;
            $nextAmount = 300;
            $needed = 5 - $currentTeamCount;
        } elseif ($currentTeamCount < 15) {
            $nextMilestone = 15;
            $nextAmount = 500;
            $needed = 15 - $currentTeamCount;
        } elseif ($currentTeamCount < 30) {
            $nextMilestone = 30;
            $nextAmount = 1000;
            $needed = 30 - $currentTeamCount;
        }
        
        return view('frontend.team-bonuses', compact('bonuses', 'totalBonus', 'currentTeamCount', 'nextMilestone', 'nextAmount', 'needed'));
    }
    
    // 🔒 Check and award team bonuses based on ACTIVE INVESTORS
    public function checkAndAwardBonuses($userId)
    {
        // ✅ CORRECT: Count ONLY referrals who have made active investments
        $teamCount = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('ui.status', 'active')
            ->distinct('rr.referred_id')
            ->count('rr.referred_id');
        
        // Milestone definitions
        $milestones = [
            5 => 300,   // 5 active investors = ₹300
            15 => 500,  // 15 active investors = ₹500
            30 => 1000  // 30 active investors = ₹1000
        ];
        
        $awarded = [];
        
        foreach ($milestones as $milestone => $amount) {
            if ($teamCount >= $milestone) {
                // Check if already awarded
                $alreadyAwarded = DB::table('team_bonuses')
                    ->where('user_id', $userId)
                    ->where('milestone', $milestone)
                    ->lockForUpdate()
                    ->first();
                
                if (!$alreadyAwarded) {
                    DB::beginTransaction();
                    try {
                        // Insert bonus record
                        DB::table('team_bonuses')->insert([
                            'user_id' => $userId,
                            'milestone' => $milestone,
                            'bonus_amount' => $amount,
                            'status' => 'paid',
                            'paid_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        
                        // Lock wallet and update balance
                        $wallet = DB::table('user_wallets')
                            ->where('user_id', $userId)
                            ->lockForUpdate()
                            ->first();
                        
                        if ($wallet) {
                            DB::table('user_wallets')
                                ->where('user_id', $userId)
                                ->increment('balance_wallet', $amount);
                            
                            DB::table('user_wallets')
                                ->where('user_id', $userId)
                                ->increment('total_commission', $amount);
                        } else {
                            DB::table('user_wallets')->insert([
                                'user_id' => $userId,
                                'balance_wallet' => $amount,
                                'total_commission' => $amount,
                                'recharge_wallet' => 0,
                                'total_invested' => 0,
                                'total_earned' => 0,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                        }
                        
                        // Record in referral commissions table
                        DB::table('referral_commissions')->insert([
                            'referrer_id' => $userId,
                            'referred_id' => $userId,
                            'level' => 0,
                            'type' => 'team_bonus',
                            'investment_amount' => 0,
                            'commission_percentage' => 100,
                            'commission_amount' => $amount,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        
                        DB::commit();
                        $awarded[] = ['milestone' => $milestone, 'amount' => $amount];
                        
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error('Team bonus award failed: ' . $e->getMessage());
                    }
                }
            }
        }
        
        return $awarded;
    }
}