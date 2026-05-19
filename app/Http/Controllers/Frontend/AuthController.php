<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Traits\CappingTrait;

class AuthController extends Controller
{
    use CappingTrait;
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits:10|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'referral_code' => 'nullable|string'
        ]);
        
        DB::beginTransaction();
        
        try {
            // Generate random secure referral code (8 characters, no name visible)
            do {
                $referralCode = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ123456789'), 0, 8));
            } while (DB::table('users')->where('referral_code', $referralCode)->exists());
            
            // Find referrer
            $referrer = null;
            if ($request->referral_code) {
                $referrer = DB::table('users')
                    ->where('referral_code', $request->referral_code)
                    ->first();
            }
            
            // Insert user (email is optional)
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email ?? null,
                'phone' => $request->phone,
                'password' => bcrypt($request->password),
                'referral_code' => $referralCode,
                'referred_by' => $referrer->referral_code ?? null,
                'joined_date' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Create wallet for user
            DB::table('user_wallets')->insert([
                'user_id' => $userId,
                'recharge_wallet' => 0,
                'balance_wallet' => 0,
                'total_invested' => 0,
                'total_earned' => 0,
                'total_commission' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Create referral tree (4 levels)
            if ($referrer) {
                $this->createReferralTree($referrer->id, $userId);
            }
            
            DB::commit();
            
            // Login user
            Session::put('user_id', $userId);
            Session::put('user_name', $request->name);
            Session::put('user_phone', $request->phone);
            Session::put('user_email', $request->email ?? '');
            Session::put('user_referral_code', $referralCode);
            
            return redirect('/')->with('success', 'Registration successful! Your referral code: ' . $referralCode);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
    
    private function createReferralTree($referrerId, $userId)
    {
        $level = 1;
        $currentReferrerId = $referrerId;
        $maxLevel = 4;
        
        while ($level <= $maxLevel && $currentReferrerId) {
            $exists = DB::table('referral_relationships')
                ->where('referrer_id', $currentReferrerId)
                ->where('referred_id', $userId)
                ->exists();
            
            if (!$exists) {
                DB::table('referral_relationships')->insert([
                    'referrer_id' => $currentReferrerId,
                    'referred_id' => $userId,
                    'level' => $level,
                    'total_investment' => 0,
                    'total_commission' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            $nextReferrer = DB::table('users')
                ->where('referral_code', DB::table('users')->where('id', $currentReferrerId)->value('referred_by'))
                ->first();
            
            $currentReferrerId = $nextReferrer->id ?? null;
            $level++;
        }
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);
        
        $login = $request->login;
        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL);
        
        if ($isEmail) {
            $user = DB::table('users')->where('email', $login)->first();
        } else {
            $user = DB::table('users')->where('phone', $login)->first();
        }
        
        if ($user && password_verify($request->password, $user->password)) {
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);
            Session::put('user_phone', $user->phone);
            Session::put('user_email', $user->email ?? '');
            Session::put('user_referral_code', $user->referral_code);
            
            return redirect('/')->with('success', 'Login successful!');
        }
        
        return back()->with('error', 'Invalid credentials');
    }
    
    public function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'Logged out successfully');
    }
}