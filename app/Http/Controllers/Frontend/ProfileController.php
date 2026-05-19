<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    // Profile Page
    public function index()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        $user = DB::table('users')->where('id', $userId)->first();
        $wallet = DB::table('user_wallets')->where('user_id', $userId)->first();
        
        // If wallet doesn't exist, create one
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
        
        // Get referral statistics
        $downlines = DB::table('referral_relationships')
            ->where('referrer_id', $userId)
            ->get();
        
        $levelCounts = [
            1 => $downlines->where('level', 1)->count(),
            2 => $downlines->where('level', 2)->count(),
            3 => $downlines->where('level', 3)->count(),
            4 => $downlines->where('level', 4)->count(),
        ];
        
        $levelCommissions = [
            1 => DB::table('referral_commissions')->where('referrer_id', $userId)->where('level', 1)->sum('commission_amount'),
            2 => DB::table('referral_commissions')->where('referrer_id', $userId)->where('level', 2)->sum('commission_amount'),
            3 => DB::table('referral_commissions')->where('referrer_id', $userId)->where('level', 3)->sum('commission_amount'),
            4 => DB::table('referral_commissions')->where('referrer_id', $userId)->where('level', 4)->sum('commission_amount'),
        ];
        
        return view('frontend.profile', compact('user', 'wallet', 'levelCounts', 'levelCommissions'));
    }
    
    // Update Profile
   public function update(Request $request)
{
    $userId = Session::get('user_id');
    
    if (!$userId) {
        return response()->json(['success' => false, 'message' => 'Not logged in']);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10',
        'email' => 'nullable|email'  // Email is optional
    ]);
    
    DB::table('users')
        ->where('id', $userId)
        ->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email ?? null,
            'updated_at' => now()
        ]);
    
    Session::put('user_name', $request->name);
    Session::put('user_phone', $request->phone);
    Session::put('user_email', $request->email ?? '');
    
    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully!'
    ]);
}
    // Save Bank Details
    public function saveBankDetails(Request $request)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Not logged in']);
        }
        
        DB::table('users')
            ->where('id', $userId)
            ->update([
                'bank_account_holder' => $request->account_holder,
                'bank_account_number' => $request->account_number,
                'bank_ifsc' => $request->ifsc_code,
                'upi_id' => $request->upi_id,
                'updated_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Bank details saved successfully!'
        ]);
    }
    
    // My Teams Page
   public function myTeams()
{
    $userId = Session::get('user_id');
    
    if (!$userId) {
        return redirect('/login')->with('error', 'Please login first');
    }
    
    // Get ALL level 1 members (both active and inactive)
    $level1Members = DB::table('referral_relationships')
        ->join('users', 'referral_relationships.referred_id', '=', 'users.id')
        ->leftJoin('user_investments', function($join) {
            $join->on('users.id', '=', 'user_investments.user_id')
                 ->where('user_investments.status', 'active');
        })
        ->where('referral_relationships.referrer_id', $userId)
        ->where('referral_relationships.level', 1)
        ->select(
            'users.id',
            'users.name',
            'users.phone',
            'users.created_at',
            DB::raw('CASE WHEN user_investments.id IS NOT NULL THEN "active" ELSE "inactive" END as member_status'),
            DB::raw('COALESCE(SUM(user_investments.invested_amount), 0) as total_investment')
        )
        ->groupBy('users.id', 'users.name', 'users.phone', 'users.created_at', 'member_status')
        ->orderBy('member_status', 'desc')
        ->get();
    
    // Get level 2 members
    $level2Members = DB::table('referral_relationships')
        ->join('users', 'referral_relationships.referred_id', '=', 'users.id')
        ->leftJoin('user_investments', function($join) {
            $join->on('users.id', '=', 'user_investments.user_id')
                 ->where('user_investments.status', 'active');
        })
        ->where('referral_relationships.referrer_id', $userId)
        ->where('referral_relationships.level', 2)
        ->select(
            'users.id',
            'users.name',
            'users.phone',
            'users.created_at',
            DB::raw('CASE WHEN user_investments.id IS NOT NULL THEN "active" ELSE "inactive" END as member_status')
        )
        ->groupBy('users.id', 'users.name', 'users.phone', 'users.created_at', 'member_status')
        ->get();
    
    // Get level 3 members
    $level3Members = DB::table('referral_relationships')
        ->join('users', 'referral_relationships.referred_id', '=', 'users.id')
        ->leftJoin('user_investments', function($join) {
            $join->on('users.id', '=', 'user_investments.user_id')
                 ->where('user_investments.status', 'active');
        })
        ->where('referral_relationships.referrer_id', $userId)
        ->where('referral_relationships.level', 3)
        ->select(
            'users.id',
            'users.name',
            'users.phone',
            'users.created_at',
            DB::raw('CASE WHEN user_investments.id IS NOT NULL THEN "active" ELSE "inactive" END as member_status')
        )
        ->groupBy('users.id', 'users.name', 'users.phone', 'users.created_at', 'member_status')
        ->get();
    
    // Get level 4 members
    $level4Members = DB::table('referral_relationships')
        ->join('users', 'referral_relationships.referred_id', '=', 'users.id')
        ->leftJoin('user_investments', function($join) {
            $join->on('users.id', '=', 'user_investments.user_id')
                 ->where('user_investments.status', 'active');
        })
        ->where('referral_relationships.referrer_id', $userId)
        ->where('referral_relationships.level', 4)
        ->select(
            'users.id',
            'users.name',
            'users.phone',
            'users.created_at',
            DB::raw('CASE WHEN user_investments.id IS NOT NULL THEN "active" ELSE "inactive" END as member_status')
        )
        ->groupBy('users.id', 'users.name', 'users.phone', 'users.created_at', 'member_status')
        ->get();
    
    $level1Count = $level1Members->count();
    $level2Count = $level2Members->count();
    $level3Count = $level3Members->count();
    $level4Count = $level4Members->count();
    
    // Count active members only (for team bonus calculation)
    $activeTeamCount = DB::table('referral_relationships as rr')
        ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
        ->where('rr.referrer_id', $userId)
        ->where('ui.status', 'active')
        ->distinct('rr.referred_id')
        ->count('rr.referred_id');
    
    return view('frontend.my-teams', compact(
        'level1Members', 'level2Members', 'level3Members', 'level4Members',
        'level1Count', 'level2Count', 'level3Count', 'level4Count',
        'activeTeamCount'
    ));
}
    // Invitation Page
    public function invitation()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        return view('frontend.invitation');
    }
    // Direct Milestones Page
public function directMilestones()
{
    $userId = Session::get('user_id');
    
    if (!$userId) {
        return redirect('/login')->with('error', 'Please login first');
    }
    
    // Count direct active referrals
    $directReferrals = DB::table('referral_relationships as rr')
        ->join('user_investments as ui', 'rr.referred_id', '=', 'ui.user_id')
        ->where('rr.referrer_id', $userId)
        ->where('rr.level', 1)
        ->where('ui.status', 'active')
        ->distinct('rr.referred_id')
        ->count('rr.referred_id');
    
    // Get bonus history
    $bonusHistory = DB::table('referral_milestones')
        ->where('user_id', $userId)
        ->orderBy('milestone', 'asc')
        ->get();
    
    $totalBonus = $bonusHistory->sum('bonus_amount');
    
    // Milestones data
    $milestones = [3 => 100, 5 => 300, 10 => 500, 25 => 1500, 50 => 3500, 100 => 5000];
    $milestonesData = [];
    
    foreach ($milestones as $milestone => $amount) {
        $earned = DB::table('referral_milestones')
            ->where('user_id', $userId)
            ->where('milestone', $milestone)
            ->exists();
        
        $milestonesData[] = [
            'milestone' => $milestone,
            'amount' => $amount,
            'earned' => $earned,
            'achieved' => $directReferrals >= $milestone
        ];
    }
    
    // Next milestone
    $nextMilestone = null;
    foreach ($milestones as $m => $a) {
        if ($directReferrals < $m) {
            $nextMilestone = [
                'milestone' => $m,
                'bonus_amount' => $a,
                'needed' => $m - $directReferrals,
                'current' => $directReferrals
            ];
            break;
        }
    }
    
    return view('frontend.direct-milestones', compact('directReferrals', 'bonusHistory', 'totalBonus', 'milestonesData', 'nextMilestone'));
}
}