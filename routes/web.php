<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\MiningController;
use App\Http\Controllers\Frontend\WalletController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\WalletHistoryController;
use App\Http\Controllers\Frontend\TeamBonusController;
use App\Http\Controllers\Frontend\GalleryController;

// ========== DIRECT ROUTES (NO MIDDLEWARE) ==========
Route::get('/wallet-history', [WalletHistoryController::class, 'index'])->name('wallet.history');
Route::get('/team-bonuses', [TeamBonusController::class, 'getMyBonuses'])->name('team.bonuses');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// ==================== FRONTEND AUTH ROUTES ====================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== PROTECTED FRONTEND ROUTES ====================
Route::middleware(['check.ownership'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Mining Routes
    Route::get('/mining', [MiningController::class, 'index']);
    Route::post('/invest', [MiningController::class, 'invest']);
    Route::post('/receive-earning/{id}', [MiningController::class, 'receiveEarning']);
    Route::get('/my-investments', [MiningController::class, 'myInvestments']);
    
    // Wallet Routes
    Route::post('/submit-recharge', [WalletController::class, 'submitRecharge']);
    Route::post('/submit-withdrawal', [WalletController::class, 'submitWithdrawal']);
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/update-profile', [ProfileController::class, 'update']);
    Route::post('/save-bank-details', [ProfileController::class, 'saveBankDetails']);
    
    // Team & Invitation Routes
    Route::get('/my-teams', [ProfileController::class, 'myTeams']);
    Route::get('/invitation', [ProfileController::class, 'invitation']);
});

// ==================== ADMIN ROUTES ====================
Route::prefix('admin')->group(function () {
    Route::get('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login']);
    Route::get('/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('admin.logout');
    
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index']);
        
        // Recharge Management
        Route::get('/recharge-requests', [App\Http\Controllers\Admin\RechargeController::class, 'index']);
        Route::get('/approve-recharge/{id}', [App\Http\Controllers\Admin\RechargeController::class, 'approve']);
        Route::get('/reject-recharge/{id}', [App\Http\Controllers\Admin\RechargeController::class, 'reject']);
        
        // Withdrawal Management
        Route::get('/withdrawals', [App\Http\Controllers\Admin\WithdrawalController::class, 'index']);
        Route::get('/approve-withdrawal/{id}', [App\Http\Controllers\Admin\WithdrawalController::class, 'approve']);
        Route::post('/reject-withdrawal/{id}', [App\Http\Controllers\Admin\WithdrawalController::class, 'reject']);
        
        // Daily Earnings Routes
        Route::get('/daily-earnings', [App\Http\Controllers\Admin\DailyEarningsController::class, 'index']);
        Route::post('/process-daily-earnings', [App\Http\Controllers\Admin\DailyEarningsController::class, 'processDailyEarnings']);
        Route::get('/daily-earnings-history', [App\Http\Controllers\Admin\DailyEarningsController::class, 'history']);
    });
});

// ==================== SEO ROUTES ====================
Route::get('/sitemap.xml', function() {
    $urls = [
        url('/'),
        url('/mining'),
        url('/login'),
        url('/register'),
        url('/my-investments'),
        url('/wallet-history'),
        url('/profile'),
        url('/invitation'),
        url('/my-teams'),
        url('/team-bonuses'),
        url('/gallery'),
    ];
    
    return response()->view('sitemap', compact('urls'))->header('Content-Type', 'text/xml');
});

Route::get('/direct-milestones', [App\Http\Controllers\Frontend\ProfileController::class, 'directMilestones']);
// Razorpay Routes
Route::get('/recharge', [App\Http\Controllers\Frontend\WalletController::class, 'showRechargePage']);
Route::post('/create-order', [App\Http\Controllers\Frontend\WalletController::class, 'createOrder']);
Route::post('/verify-payment', [App\Http\Controllers\Frontend\WalletController::class, 'verifyPayment']);
// Razorpay Routes
Route::get('/recharge', [App\Http\Controllers\Frontend\WalletController::class, 'showRechargePage']);
Route::post('/create-payment-link', [App\Http\Controllers\Frontend\WalletController::class, 'createPaymentLink']);
Route::get('/recharge/callback', [App\Http\Controllers\Frontend\WalletController::class, 'paymentCallback']);
Route::get('/recharge/upload-proof', [App\Http\Controllers\Frontend\WalletController::class, 'showUploadProof']);
Route::post('/submit-proof', [App\Http\Controllers\Frontend\WalletController::class, 'submitProof']);