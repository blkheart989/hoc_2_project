<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class FrontendController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }
    
    public function mining()
    {
        // Using Query Builder to fetch active mining packages
        $packages = DB::table('mining_packages')
            ->where('is_active', '=', 1)
            ->orderBy('price', 'asc')
            ->get();
        
        return view('frontend.mining', ['packages' => $packages]);
    }
    
    public function invest(Request $request)
    {
        // Validate request
        $request->validate([
            'package_id' => 'required',
            'package_name' => 'required',
            'amount' => 'required|numeric|min:100',
            'term_days' => 'required',
            'daily_earning' => 'required'
        ]);
        
        // Get user info (for now using session or default)
        // You can replace this with Auth::user() later
        if (!Session::has('user_id')) {
            Session::put('user_id', 1);
            Session::put('user_name', 'Demo User');
            Session::put('user_email', 'demo@hocmining.com');
        }
        
        $userId = Session::get('user_id');
        $userName = Session::get('user_name');
        $userEmail = Session::get('user_email');
        
        // Check if user already invested in this package (limit check)
        $existingInvestments = DB::table('user_investments')
            ->where('user_email', $userEmail)
            ->where('package_name', $request->package_name)
            ->where('status', 'active')
            ->count();
        
        if ($existingInvestments >= 3) {
            return response()->json([
                'success' => false, 
                'message' => 'You have reached the maximum purchase limit (3) for this package!'
            ]);
        }
        
        // Calculate end date
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime("+{$request->term_days} days"));
        
        // Insert investment
        $investmentId = DB::table('user_investments')->insertGetId([
            'user_name' => $userName,
            'user_email' => $userEmail,
            'package_name' => $request->package_name,
            'invested_amount' => $request->amount,
            'daily_earning' => $request->daily_earning,
            'term_days' => $request->term_days,
            'days_completed' => 0,
            'total_earned' => 0,
            'status' => 'active',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Update stock in mining_packages table
        DB::table('mining_packages')
            ->where('id', $request->package_id)
            ->decrement('stock', 1);
        
        return response()->json([
            'success' => true,
            'message' => 'Investment successful! Your mining has started. You will earn daily income.',
            'investment_id' => $investmentId
        ]);
    }
    
    public function myInvestments()
    {
        // Get user info
        if (!Session::has('user_id')) {
            Session::put('user_id', 1);
            Session::put('user_name', 'Demo User');
            Session::put('user_email', 'demo@hocmining.com');
        }
        
        $userEmail = Session::get('user_email');
        
        // Get user's investments
        $investments = DB::table('user_investments')
            ->where('user_email', $userEmail)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate total invested and total earned
        $totalInvested = DB::table('user_investments')
            ->where('user_email', $userEmail)
            ->sum('invested_amount');
        
        $totalEarned = DB::table('user_investments')
            ->where('user_email', $userEmail)
            ->sum('total_earned');
        
        return view('frontend.my-investments', [
            'investments' => $investments,
            'totalInvested' => $totalInvested,
            'totalEarned' => $totalEarned
        ]);
    }
    
    public function receiveEarning($investmentId)
    {
        // Get investment
        $investment = DB::table('user_investments')->where('id', $investmentId)->first();
        
        if (!$investment) {
            return response()->json(['success' => false, 'message' => 'Investment not found']);
        }
        
        // Calculate available earnings (for demo, just return daily earning)
        $availableEarning = $investment->daily_earning;
        
        // Update total earned
        DB::table('user_investments')
            ->where('id', $investmentId)
            ->increment('total_earned', $availableEarning);
        
        // Update days completed
        DB::table('user_investments')
            ->where('id', $investmentId)
            ->increment('days_completed', 1);
        
        // Check if term completed
        $updatedInvestment = DB::table('user_investments')->where('id', $investmentId)->first();
        if ($updatedInvestment->days_completed >= $updatedInvestment->term_days) {
            DB::table('user_investments')
                ->where('id', $investmentId)
                ->update(['status' => 'completed']);
        }
        
        return response()->json([
            'success' => true,
            'message' => "₹{$availableEarning} has been credited to your balance!",
            'amount' => $availableEarning
        ]);
    }
    public function profile()
{
    // Get user data from session
    $user = (object)[
        'name' => session('user_name', 'Rajesh Kumar'),
        'email' => session('user_email', 'rajesh@hocmining.com'),
        'mobile' => session('user_mobile', '+91 98765 43210'),
        'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode(session('user_name', 'User')) . '&background=2266CC&color=fff',
        'recharge_wallet' => 5000.00,
        'balance_wallet' => 1250.50,
        'referral_code' => session('user_referral_code', 'HOC12345'),
        'referral_count' => 12,
        'total_commission' => 8500.00,
        'joined_date' => '2024-01-15',
    ];
    
    // Get recent transactions
    $recentTransactions = DB::table('user_investments')
        ->where('user_email', $user->email)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    
    $activeInvestments = DB::table('user_investments')
        ->where('user_email', $user->email)
        ->where('status', 'active')
        ->count();
    
    $totalInvested = DB::table('user_investments')
        ->where('user_email', $user->email)
        ->sum('invested_amount');
    
    $totalEarned = DB::table('user_investments')
        ->where('user_email', $user->email)
        ->sum('total_earned');
    
    return view('frontend.profile', compact('user', 'recentTransactions', 'activeInvestments', 'totalInvested', 'totalEarned'));
}

public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'mobile' => 'required|string|max:20',
    ]);
    
    session(['user_name' => $request->name]);
    session(['user_mobile' => $request->mobile]);
    
    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully!'
    ]);
}
}