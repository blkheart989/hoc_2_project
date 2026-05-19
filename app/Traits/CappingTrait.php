<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait CappingTrait
{
    // ==================== CAP RELATED METHODS ====================
    
    // Check if user has active referral
    private function hasActiveReferral($userId)
    {
        $hasReferral = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('ui.status', 'active')
            ->exists();
        
        return $hasReferral;
    }
    
    // Calculate user's total investment
    private function getTotalInvestment($userId)
    {
        return DB::table('user_investments')
            ->where('user_id', $userId)
            ->sum('invested_amount');
    }
    
    // Check if user has high-tier investment (₹12000+)
    private function hasHighTierInvestment($userId)
    {
        return DB::table('user_investments')
            ->where('user_id', $userId)
            ->where('invested_amount', '>=', 12000)
            ->exists();
    }
    
    // Calculate cap multiplier based on user's status
    private function calculateCapMultiplier($userId)
    {
        $hasReferral = $this->hasActiveReferral($userId);
        $hasHighTier = $this->hasHighTierInvestment($userId);
        
        // Rule 1: User with NO referral → 2x cap for ALL plans
        if (!$hasReferral) {
            return 2;
        }
        
        // Rule 2: User has referral + High tier plans (₹12000+) → 4x cap
        if ($hasReferral && $hasHighTier) {
            return 4;
        }
        
        // Rule 3: User has referral + Basic plans only → 3x cap
        return 3;
    }
    
    // Calculate TOTAL EARNINGS from ALL sources
    private function getTotalEarnings($userId)
    {
        // 1. Daily earnings from mining
        $dailyEarnings = DB::table('daily_wallet')
            ->where('user_id', $userId)
            ->sum('amount_credited');
        
        // 2. Referral commissions (Level 1,2,3,4)
        $referralCommission = DB::table('referral_commissions')
            ->where('referrer_id', $userId)
            ->sum('commission_amount');
        
        // 3. Direct milestone bonuses
        $milestoneBonus = DB::table('referral_milestones')
            ->where('user_id', $userId)
            ->sum('bonus_amount');
        
        // Total all earnings
        $totalEarnings = $dailyEarnings + $referralCommission + $milestoneBonus;
        
        return $totalEarnings;
    }
    
    // Check and apply cap if needed
    public function checkAndApplyCap($userId)
    {
        // Get user
        $user = DB::table('users')->where('id', $userId)->first();
        
        // If already capped, skip
        if ($user && $user->is_capped) {
            return ['capped' => true, 'message' => 'Your account has reached its earnings cap. Please make a fresh recharge to continue.'];
        }
        
        // Get total investment and earnings
        $totalInvestment = $this->getTotalInvestment($userId);
        
        // If no investment, no cap needed
        if ($totalInvestment == 0) {
            return ['capped' => false, 'message' => 'No investment found'];
        }
        
        $totalEarnings = $this->getTotalEarnings($userId);
        $capMultiplier = $this->calculateCapMultiplier($userId);
        $capLimit = $totalInvestment * $capMultiplier;
        
        // Update user's cap info
        try {
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'total_investment_capped' => $totalInvestment,
                    'total_earned_capped' => $totalEarnings,
                    'cap_multiplier' => $capMultiplier
                ]);
        } catch (\Exception $e) {
            // Columns might not exist yet, ignore
        }
        
        // Check if cap is reached
        if ($totalEarnings >= $capLimit && $totalInvestment > 0) {
            $this->applyCap($userId, $totalInvestment, $totalEarnings, $capMultiplier, $capLimit);
            return [
                'capped' => true, 
                'message' => "❌ Account Capped!\n\nInvestment: ₹" . number_format($totalInvestment) . 
                           "\nEarned: ₹" . number_format($totalEarnings) . 
                           "\nCap Limit: ₹" . number_format($capLimit) . 
                           "\n\nPlease make a fresh recharge."
            ];
        }
        
        $remaining = $capLimit - $totalEarnings;
        
        return [
            'capped' => false,
            'message' => "📈 Cap Progress: " . round(($totalEarnings / $capLimit) * 100) . "%\nRemaining: ₹" . number_format($remaining),
            'cap_limit' => $capLimit,
            'remaining' => $remaining,
            'multiplier' => $capMultiplier,
            'total_investment' => $totalInvestment,
            'total_earned' => $totalEarnings
        ];
    }
    
    // Apply cap - terminate all active plans
    private function applyCap($userId, $totalInvestment, $totalEarnings, $capMultiplier, $capLimit)
    {
        DB::beginTransaction();
        try {
            // Mark user as capped
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'is_capped' => 1,
                    'cap_reset_at' => now()
                ]);
            
            // Terminate all active investments
            DB::table('user_investments')
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->update([
                    'status' => 'capped',
                    'updated_at' => now()
                ]);
            
            // Set balance wallet to 0
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->update(['balance_wallet' => 0]);
            
            DB::commit();
            
            Log::info("User {$userId} CAP REACHED: Investment: ₹{$totalInvestment}, Earned: ₹{$totalEarnings}, Cap: {$capMultiplier}x");
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to apply cap for user {$userId}: " . $e->getMessage());
        }
    }
    
    // Reset cap after fresh recharge
    public function resetCap($userId)
    {
        DB::beginTransaction();
        try {
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'is_capped' => 0,
                    'total_investment_capped' => 0,
                    'total_earned_capped' => 0,
                    'cap_multiplier' => 0,
                    'cap_reset_at' => null,
                    'updated_at' => now()
                ]);
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
    
    // ==================== VIP LEVEL RELATED METHODS ====================
    
    // Update user's VIP level based on direct active referrals
    public function updateVipLevel($userId)
    {
        // Count direct active referrals (users who have invested)
        $directActiveReferrals = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('rr.level', 1)
            ->where('ui.status', 'active')
            ->distinct('rr.referred_id')
            ->count('rr.referred_id');
        
        // Determine VIP level
        if ($directActiveReferrals >= 10) {
            $vipLevel = 3;
        } elseif ($directActiveReferrals >= 6) {
            $vipLevel = 2;
        } elseif ($directActiveReferrals >= 3) {
            $vipLevel = 1;
        } else {
            $vipLevel = 0;
        }
        
        // Update user record
        DB::table('users')
            ->where('id', $userId)
            ->update([
                'direct_active_referrals' => $directActiveReferrals,
                'vip_level' => $vipLevel
            ]);
        
        return [
            'vip_level' => $vipLevel,
            'direct_active_referrals' => $directActiveReferrals
        ];
    }
    
    // Check if user can purchase a package based on VIP level
    public function canPurchasePackage($userId, $packagePrice)
    {
        $user = DB::table('users')->where('id', $userId)->first();
        $vipLevel = $user->vip_level ?? 0;
        $directActiveReferrals = $user->direct_active_referrals ?? 0;
        
        // Define which plans each VIP level can purchase
        $allowedPlans = [
            0 => [650, 2000],                                    // VIP0: Only basic plans
            1 => [650, 2000, 5100, 12000],                      // VIP1: +5100, 12000
            2 => [650, 2000, 5100, 12000, 18000, 35000],        // VIP2: +18000, 35000
            3 => [650, 2000, 5100, 12000, 18000, 35000, 65000]  // VIP3: All plans
        ];
        
        $allowed = in_array($packagePrice, $allowedPlans[$vipLevel] ?? []);
        
        if (!$allowed) {
            $requiredReferrals = $vipLevel == 0 ? 3 : ($vipLevel == 1 ? 6 : 10);
            return [
                'allowed' => false,
                'message' => "❌ VIP Level {$vipLevel} cannot purchase this plan.\n\n" .
                            "📊 Your Status:\n" .
                            "• Direct Active Referrals: {$directActiveReferrals}\n" .
                            "• Current VIP Level: {$vipLevel}\n\n" .
                            "🔓 To unlock this plan, you need:\n" .
                            "• VIP1: 3+ direct active referrals\n" .
                            "• VIP2: 6+ direct active referrals\n" .
                            "• VIP3: 10+ direct active referrals\n\n" .
                            "💡 Invite more members to increase your VIP level!"
            ];
        }
        
        return [
            'allowed' => true,
            'message' => "✅ You can purchase this plan (VIP Level {$vipLevel})"
        ];
    }
    
    // Get user's current VIP level info
    public function getVipInfo($userId)
    {
        $user = DB::table('users')->where('id', $userId)->first();
        
        $vipLevel = $user->vip_level ?? 0;
        $directActiveReferrals = $user->direct_active_referrals ?? 0;
        
        // Next level requirement
        if ($vipLevel == 0) {
            $nextLevel = 1;
            $nextLevelRequirement = 3;
            $nextLevelName = "VIP 1";
        } elseif ($vipLevel == 1) {
            $nextLevel = 2;
            $nextLevelRequirement = 6;
            $nextLevelName = "VIP 2";
        } elseif ($vipLevel == 2) {
            $nextLevel = 3;
            $nextLevelRequirement = 10;
            $nextLevelName = "VIP 3";
        } else {
            $nextLevel = null;
            $nextLevelRequirement = null;
            $nextLevelName = null;
        }
        
        // Allowed plans for this VIP level
        $allowedPlans = [
            0 => [650, 2000],
            1 => [650, 2000, 5100, 12000],
            2 => [650, 2000, 5100, 12000, 18000, 35000],
            3 => [650, 2000, 5100, 12000, 18000, 35000, 65000]
        ];
        
        $unlockedPlans = $allowedPlans[$vipLevel] ?? [];
        $allPlans = [650, 2000, 5100, 12000, 18000, 35000, 65000];
        $lockedPlans = array_diff($allPlans, $unlockedPlans);
        
        return [
            'vip_level' => $vipLevel,
            'direct_active_referrals' => $directActiveReferrals,
            'next_level' => $nextLevel,
            'next_level_requirement' => $nextLevelRequirement,
            'next_level_name' => $nextLevelName,
            'unlocked_plans' => $unlockedPlans,
            'locked_plans' => $lockedPlans,
            'is_max_level' => ($vipLevel >= 3)
        ];
    }
    
    // ==================== DIRECT REFERRAL MILESTONE BONUSES ====================
    
    // Check and award direct referral milestone bonuses
    public function checkAndAwardDirectMilestoneBonuses($userId)
    {
        // Count direct active referrals (users who have invested)
        $directActiveReferrals = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('rr.level', 1)
            ->where('ui.status', 'active')
            ->distinct('rr.referred_id')
            ->count('rr.referred_id');
        
        // Milestone definitions (direct referrals)
        $milestones = [
            3 => 100,     // 3 direct referrals = ₹100
            5 => 300,     // 5 direct referrals = ₹300
            10 => 500,    // 10 direct referrals = ₹500
            25 => 1500,   // 25 direct referrals = ₹1500
            50 => 3500,   // 50 direct referrals = ₹3500
            100 => 5000   // 100 direct referrals = ₹5000
        ];
        
        $awarded = [];
        
        foreach ($milestones as $milestone => $amount) {
            if ($directActiveReferrals >= $milestone) {
                // Check if already awarded
                $alreadyAwarded = DB::table('referral_milestones')
                    ->where('user_id', $userId)
                    ->where('milestone', $milestone)
                    ->lockForUpdate()
                    ->first();
                
                if (!$alreadyAwarded) {
                    DB::beginTransaction();
                    try {
                        // Insert milestone record
                        DB::table('referral_milestones')->insert([
                            'user_id' => $userId,
                            'milestone' => $milestone,
                            'bonus_amount' => $amount,
                            'status' => 'paid',
                            'paid_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        
                        // Add to user's balance wallet
                        DB::table('user_wallets')
                            ->where('user_id', $userId)
                            ->increment('balance_wallet', $amount);
                        
                        DB::table('user_wallets')
                            ->where('user_id', $userId)
                            ->increment('total_commission', $amount);
                        
                        // Record in referral commissions table
                        DB::table('referral_commissions')->insert([
                            'referrer_id' => $userId,
                            'referred_id' => $userId,
                            'level' => 0,
                            'type' => 'direct_milestone_bonus',
                            'investment_amount' => 0,
                            'commission_percentage' => 100,
                            'commission_amount' => $amount,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        
                        DB::commit();
                        $awarded[] = ['milestone' => $milestone, 'amount' => $amount];
                        
                        \Log::info("User {$userId} earned direct milestone bonus: {$milestone} direct referrals = ₹{$amount}");
                        
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error("Direct milestone bonus failed for user {$userId}: " . $e->getMessage());
                    }
                }
            }
        }
        
        return $awarded;
    }
    
    // Get user's direct milestone bonuses
    public function getDirectMilestoneBonuses($userId)
    {
        return DB::table('referral_milestones')
            ->where('user_id', $userId)
            ->orderBy('milestone', 'asc')
            ->get();
    }
    
    // Get total direct milestone bonus earned
    public function getTotalDirectMilestoneBonus($userId)
    {
        return DB::table('referral_milestones')
            ->where('user_id', $userId)
            ->sum('bonus_amount');
    }
    
    // Get next direct milestone
    public function getNextDirectMilestone($userId)
    {
        $directActiveReferrals = DB::table('referral_relationships as rr')
            ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
            ->where('rr.referrer_id', $userId)
            ->where('rr.level', 1)
            ->where('ui.status', 'active')
            ->distinct('rr.referred_id')
            ->count('rr.referred_id');
        
        $milestones = [3, 5, 10, 25, 50, 100];
        $bonusAmounts = [
            3 => 100,
            5 => 300,
            10 => 500,
            25 => 1500,
            50 => 3500,
            100 => 5000
        ];
        
        foreach ($milestones as $milestone) {
            if ($directActiveReferrals < $milestone) {
                return [
                    'milestone' => $milestone,
                    'bonus_amount' => $bonusAmounts[$milestone],
                    'needed' => $milestone - $directActiveReferrals,
                    'current' => $directActiveReferrals
                ];
            }
        }
        
        return null; // All milestones achieved
    }
}