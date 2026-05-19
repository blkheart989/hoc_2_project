<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $requests = DB::table('withdrawals')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.withdrawals', compact('requests'));
    }
    
    public function approve($id)
    {
        DB::beginTransaction();
        
        try {
            $request = DB::table('withdrawals')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();
            
            if (!$request || $request->status != 'pending') {
                DB::rollBack();
                return back()->with('error', 'Already processed');
            }
            
            DB::table('withdrawals')
                ->where('id', $id)
                ->update([
                    'status' => 'approved',
                    'approved_at' => now(),
                    'updated_at' => now()
                ]);
            
            DB::commit();
            return back()->with('success', 'Withdrawal approved!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve: ' . $e->getMessage());
        }
    }
    
    public function reject(Request $request, $id)
    {
        DB::beginTransaction();
        
        try {
            $withdrawal = DB::table('withdrawals')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();
            
            if (!$withdrawal || $withdrawal->status != 'pending') {
                DB::rollBack();
                return back()->with('error', 'Already processed');
            }
            
            DB::table('withdrawals')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'remarks' => $request->remarks,
                    'updated_at' => now()
                ]);
            
            DB::table('user_wallets')
                ->where('user_id', $withdrawal->user_id)
                ->increment('balance_wallet', $withdrawal->amount);
            
            DB::commit();
            return back()->with('success', 'Withdrawal rejected and amount refunded');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject: ' . $e->getMessage());
        }
    }
}