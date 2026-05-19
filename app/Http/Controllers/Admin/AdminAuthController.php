<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $admin = DB::table('admin_users')
            ->where('email', $request->email)
            ->where('is_active', 1)
            ->first();
        
        if ($admin && password_verify($request->password, $admin->password)) {
            Session::put('admin_id', $admin->id);
            Session::put('admin_username', $admin->username);
            Session::put('admin_email', $admin->email);
            Session::put('admin_role', $admin->role);
            
            DB::table('admin_users')
                ->where('id', $admin->id)
                ->update([
                    'last_login' => now(),
                    'last_ip' => $request->ip()
                ]);
            
            return redirect('/admin/dashboard')->with('success', 'Welcome back, ' . $admin->username);
        }
        
        return back()->with('error', 'Invalid credentials');
    }
    
    public function logout()
    {
        Session::forget(['admin_id', 'admin_username', 'admin_email', 'admin_role']);
        return redirect('/admin/login')->with('success', 'Logged out successfully');
    }
}