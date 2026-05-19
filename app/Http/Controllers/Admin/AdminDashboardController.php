<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalUsers = DB::table('users')->count();
        $totalInvestments = DB::table('user_investments')->sum('invested_amount');
        $totalWithdrawals = DB::table('withdrawals')->where('status', 'approved')->sum('amount');
        
        // Pending counts
        $pendingRecharges = DB::table('recharge_requests')->where('status', 'pending')->count();
        $pendingWithdrawals = DB::table('withdrawals')->where('status', 'pending')->count();
        $pendingAmount = DB::table('withdrawals')->where('status', 'pending')->sum('amount');
        
        // Recent requests
        $recentRecharges = DB::table('recharge_requests')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $recentWithdrawals = DB::table('withdrawals')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $recentUsers = DB::table('users')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalInvestments', 'totalWithdrawals',
            'pendingRecharges', 'pendingWithdrawals', 'pendingAmount',
            'recentRecharges', 'recentWithdrawals', 'recentUsers'
        ));
    }
}