<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class WalletController extends Controller
{
    private $razorpay;
    
    public function __construct()
    {
        $this->razorpay = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
    }
    
    // Show recharge page with Razorpay Payment Link
    public function showRechargePage()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        $wallet = DB::table('user_wallets')->where('user_id', $userId)->first();
        
        return view('frontend.recharge', compact('wallet'));
    }
    
    // Create Razorpay Payment Link (User redirects to Razorpay website)
    public function createPaymentLink(Request $request)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        $request->validate([
            'amount' => 'required|numeric|min:100'
        ]);
        
        $user = DB::table('users')->where('id', $userId)->first();
        $amount = $request->amount;
        
        try {
            // Create Razorpay Payment Link
            $paymentLink = $this->razorpay->paymentLink->create([
                'amount' => $amount * 100, // Convert to paise
                'currency' => 'INR',
                'accept_partial' => false,
                'description' => 'Wallet Recharge for HOC Mining',
                'customer' => [
                    'name' => $user->name,
                    'email' => $user->email ?? $user->phone . '@hoc.com',
                    'contact' => $user->phone
                ],
                'notify' => [
                    'sms' => false,
                    'email' => false
                ],
                'reminder_enable' => false,
                'notes' => [
                    'user_id' => $userId,
                    'purpose' => 'wallet_recharge'
                ],
                'callback_url' => url('/recharge/callback'),
                'callback_method' => 'get'
            ]);
            
            // Store payment link details in session
            Session::put('razorpay_payment_link_id', $paymentLink->id);
            Session::put('razorpay_amount', $amount);
            Session::put('razorpay_user_id', $userId);
            
            return response()->json([
                'success' => true,
                'payment_link' => $paymentLink->short_url,
                'amount' => $amount
            ]);
            
        } catch (\Exception $e) {
            Log::error("Razorpay payment link creation failed: " . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Payment link creation failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Callback after payment (User comes back from Razorpay)
    public function paymentCallback(Request $request)
    {
        $paymentLinkId = $request->razorpay_payment_link_id;
        $paymentId = $request->razorpay_payment_id;
        $status = $request->razorpay_payment_link_status;
        
        // Get pending payment from session
        $userId = Session::get('razorpay_user_id');
        $amount = Session::get('razorpay_amount');
        
        if (!$userId) {
            return redirect('/recharge')->with('error', 'Session expired. Please try again.');
        }
        
        if ($status === 'paid') {
            // Payment successful - User will upload screenshot and UTR
            // Store payment info in session for screenshot upload
            Session::put('razorpay_payment_id', $paymentId);
            Session::put('razorpay_payment_amount', $amount);
            
            return redirect('/recharge/upload-proof')->with('success', 'Payment successful! Please upload screenshot and UTR number for verification.');
        } else {
            return redirect('/recharge')->with('error', 'Payment failed or cancelled. Please try again.');
        }
    }
    
    // Show upload proof page after Razorpay payment
    public function showUploadProof()
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        $paymentId = Session::get('razorpay_payment_id');
        $amount = Session::get('razorpay_payment_amount');
        
        if (!$paymentId) {
            return redirect('/recharge')->with('error', 'No pending payment found');
        }
        
        return view('frontend.upload-proof', compact('paymentId', 'amount'));
    }
    
    // Submit proof for admin approval
    public function submitProof(Request $request)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        $request->validate([
            'payment_id' => 'required',
            'amount' => 'required|numeric',
            'utr_number' => 'required|string',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        // Upload screenshot
        if (!file_exists(public_path('uploads/recharges'))) {
            mkdir(public_path('uploads/recharges'), 0777, true);
        }
        
        $screenshot = time() . '.' . $request->file('payment_screenshot')->extension();
        $request->file('payment_screenshot')->move(public_path('uploads/recharges'), $screenshot);
        
        $user = DB::table('users')->where('id', $userId)->first();
        
        // Insert recharge request for admin approval
        DB::table('recharge_requests')->insert([
            'user_id' => $userId,
            'user_name' => $user->name,
            'user_email' => $user->email ?? '',
            'user_phone' => $user->phone,
            'amount' => $request->amount,
            'payment_method' => 'Razorpay',
            'transaction_id' => $request->utr_number,
            'payment_screenshot' => $screenshot,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        // Clear session
        Session::forget(['razorpay_payment_id', 'razorpay_payment_amount']);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment proof submitted! Admin will verify and credit your wallet within 24 hours.'
        ]);
    }
    
    // ==================== MANUAL RECHARGE (OLD METHOD - KEEP AS BACKUP) ====================
    
    public function submitRecharge(Request $request)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required',
            'transaction_id' => 'required|string',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        // Check for duplicate transaction ID
        $existing = DB::table('recharge_requests')
            ->where('transaction_id', $request->transaction_id)
            ->exists();
        
        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Transaction ID already exists!']);
        }
        
        if (!file_exists(public_path('uploads/recharges'))) {
            mkdir(public_path('uploads/recharges'), 0777, true);
        }
        
        $screenshot = null;
        if ($request->hasFile('payment_screenshot')) {
            $screenshot = time() . '.' . $request->file('payment_screenshot')->extension();
            $request->file('payment_screenshot')->move(public_path('uploads/recharges'), $screenshot);
        }
        
        $user = DB::table('users')->where('id', $userId)->first();
        
        DB::table('recharge_requests')->insert([
            'user_id' => $userId,
            'user_name' => $user->name,
            'user_email' => $user->email ?? '',
            'user_phone' => $user->phone,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'payment_screenshot' => $screenshot,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Recharge request submitted! Admin will approve within 24-48 hours.'
        ]);
    }
    
    // ==================== WITHDRAWAL ====================
    
    public function submitWithdrawal(Request $request)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Please login first'], 401);
        }
        
        $request->validate([
            'amount' => 'required|numeric|min:250',
            'payment_method' => 'required'
        ]);
        
        if ($request->amount % 100 != 0) {
            return response()->json([
                'success' => false, 
                'message' => 'Withdrawal amount must be in multiples of ₹100'
            ]);
        }
        
        DB::beginTransaction();
        
        try {
            $wallet = DB::table('user_wallets')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();
            
            if (!$wallet || $wallet->balance_wallet < $request->amount) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Insufficient balance']);
            }
            
            $pendingWithdrawal = DB::table('withdrawals')
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->exists();
            
            if ($pendingWithdrawal) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'You already have a pending withdrawal request!']);
            }
            
            $user = DB::table('users')->where('id', $userId)->first();
            
            $newBalance = $wallet->balance_wallet - $request->amount;
            DB::table('user_wallets')
                ->where('user_id', $userId)
                ->update(['balance_wallet' => $newBalance]);
            
            DB::table('withdrawals')->insert([
                'user_id' => $userId,
                'user_name' => $user->name,
                'user_phone' => $user->phone,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'account_holder' => $request->account_holder,
                'account_number' => $request->account_number,
                'ifsc_code' => $request->ifsc_code,
                'upi_id' => $request->upi_id,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted! Processing time: 48-72 hours.',
                'new_balance' => $newBalance
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Withdrawal failed: ' . $e->getMessage()]);
        }
    }
}