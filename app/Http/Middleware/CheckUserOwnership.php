<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CheckUserOwnership
{
    public function handle(Request $request, Closure $next)
    {
        $userId = Session::get('user_id');
        
        if (!$userId) {
            return redirect('/login')->with('error', 'Please login first');
        }
        
        // Check if user is trying to access another user's data
        $routeId = $request->route('id');
        
        if ($routeId) {
            // Verify the record belongs to the logged-in user
            $table = $this->getTableFromRoute($request->path());
            
            if ($table) {
                $record = DB::table($table)
                    ->where('id', $routeId)
                    ->where('user_id', $userId)
                    ->first();
                
                if (!$record) {
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
                    }
                    return redirect('/dashboard')->with('error', 'Unauthorized access');
                }
            }
        }
        
        return $next($request);
    }
    
    private function getTableFromRoute($path)
    {
        if (str_contains($path, 'receive-earning')) return 'user_investments';
        if (str_contains($path, 'my-investments')) return null; // Shows all user's investments
        return null;
    }
}