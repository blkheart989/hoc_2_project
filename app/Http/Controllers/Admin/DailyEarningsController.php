<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DailyEarningsController extends Controller
{
    public function index()
    {
        // Get last processed date
        $lastProcessed = DB::table('daily_earnings_log')
            ->orderBy('processed_at', 'desc')
            ->first();
        
        // Get total users with active investments
        $totalActiveUsers = DB::table('user_investments')
            ->where('status', 'active')
            ->distinct('user_id')
            ->count('user_id');
        
        // Get total daily payout amount
        $totalDailyPayout = DB::table('user_investments')
            ->where('status', 'active')
            ->sum('daily_earning');
        
        // Get active investments count
        $activeInvestments = DB::table('user_investments')
            ->where('status', 'active')
            ->count();
        
        return view('admin.daily-earnings', compact('lastProcessed', 'totalActiveUsers', 'totalDailyPayout', 'activeInvestments'));
    }
    
    public function processDailyEarnings(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);
        
        $processDate = $request->date;
        
        // Check if already processed for this date
        $alreadyProcessed = DB::table('daily_earnings_log')
            ->whereDate('processed_at', $processDate)
            ->exists();
        
        if ($alreadyProcessed) {
            return back()->with('error', 'Daily earnings already processed for ' . date('d M Y', strtotime($processDate)));
        }
        
        DB::beginTransaction();
        
        try {
            // Get all active investments that have NOT been processed for this date
            $investments = DB::table('user_investments')
                ->where('status', 'active')
                ->whereNotExists(function($query) use ($processDate) {
                    $query->select(DB::raw(1))
                        ->from('daily_wallet')
                        ->whereRaw('daily_wallet.investment_id = user_investments.id')
                        ->where('daily_wallet.credit_date', $processDate);
                })
                ->get();
            
            if ($investments->isEmpty()) {
                DB::rollBack();
                return back()->with('error', 'No pending investments found to process for ' . date('d M Y', strtotime($processDate)));
            }
            
            $processedCount = 0;
            $totalAmount = 0;
            $usersProcessed = [];
            
            foreach ($investments as $investment) {
                $dailyEarning = $investment->daily_earning;
                
                // Add to user's balance wallet
                DB::table('user_wallets')
                    ->where('user_id', $investment->user_id)
                    ->increment('balance_wallet', $dailyEarning);
                
                // Update total earned in user_wallets
                DB::table('user_wallets')
                    ->where('user_id', $investment->user_id)
                    ->increment('total_earned', $dailyEarning);
                
                // Update investment total earned
                DB::table('user_investments')
                    ->where('id', $investment->id)
                    ->increment('total_earned', $dailyEarning);
                
                // Update days completed
                DB::table('user_investments')
                    ->where('id', $investment->id)
                    ->increment('days_completed', 1);
                
                // Check if investment is completed
                $updatedInvestment = DB::table('user_investments')
                    ->where('id', $investment->id)
                    ->first();
                
                if ($updatedInvestment->days_completed >= $updatedInvestment->term_days) {
                    DB::table('user_investments')
                        ->where('id', $investment->id)
                        ->update(['status' => 'completed']);
                }
                
                // Record daily earning in daily_wallet table
                DB::table('daily_wallet')->insert([
                    'user_id' => $investment->user_id,
                    'investment_id' => $investment->id,
                    'amount_credited' => $dailyEarning,
                    'credit_date' => $processDate,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $processedCount++;
                $totalAmount += $dailyEarning;
                
                if (!in_array($investment->user_id, $usersProcessed)) {
                    $usersProcessed[] = $investment->user_id;
                }
            }
            
            // Log the processing
            DB::table('daily_earnings_log')->insert([
                'processed_at' => $processDate,
                'processed_by' => Session::get('admin_id'),
                'total_users_affected' => count($usersProcessed),
                'total_amount_credited' => $totalAmount,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            DB::commit();
            
            return back()->with('success', "✅ Daily earnings processed successfully for " . date('d M Y', strtotime($processDate)) . "! ₹" . number_format($totalAmount) . " credited to " . count($usersProcessed) . " users across " . $processedCount . " investments.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process daily earnings: ' . $e->getMessage());
        }
    }
    
    public function history()
    {
        $history = DB::table('daily_earnings_log')
            ->orderBy('processed_at', 'desc')
            ->paginate(20);
        
        return view('admin.daily-earnings-history', compact('history'));
    }
}