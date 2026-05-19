@extends('frontend.layouts.master')

@section('title', 'My Profile - HOC Mining')

@section('content')
<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="avatar-section">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2266CC&color=fff&size=100" class="avatar">
            <div class="edit-avatar" onclick="showToast('Avatar change coming soon')"><i class="fas fa-camera"></i></div>
        </div>
        <h2 class="user-name">{{ $user->name }}</h2>
        <p class="user-email"><i class="fas fa-envelope"></i> {{ $user->email ?? 'Not provided' }}</p>
        <p class="user-mobile"><i class="fas fa-phone"></i> {{ $user->phone }}</p>
        <p class="referral-code"><i class="fas fa-code-branch"></i> Referral Code: <strong>{{ $user->referral_code }}</strong></p>
        <p class="joined-date"><i class="fas fa-calendar-alt"></i> Member since: {{ date('d M Y', strtotime($user->joined_date)) }}</p>
    </div>
    
    <!-- Wallet Cards -->
    <div class="wallet-summary">
        <div class="wallet-card-small" onclick="showRechargeModal()">
            <div class="wallet-icon"><i class="fas fa-wallet"></i></div>
            <div class="wallet-info"><div class="wallet-label">Recharge Wallet</div><div class="wallet-amount">₹{{ number_format($wallet->recharge_wallet ?? 0, 2) }}</div></div>
            <button class="recharge-btn-small" onclick="event.stopPropagation();showRechargeModal()">+ Add</button>
        </div>
        <div class="wallet-card-small" onclick="showWithdrawModal()">
            <div class="wallet-icon"><i class="fas fa-coins"></i></div>
            <div class="wallet-info"><div class="wallet-label">Balance Wallet</div><div class="wallet-amount">₹{{ number_format($wallet->balance_wallet ?? 0, 2) }}</div></div>
            <button class="withdraw-btn-small" onclick="event.stopPropagation();showWithdrawModal()">Withdraw</button>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card"><i class="fas fa-rocket"></i><div class="stat-value">{{ DB::table('user_investments')->where('user_id',$user->id)->where('status','active')->count() }}</div><div class="stat-label">Active Mining</div></div>
        <div class="stat-card"><i class="fas fa-chart-line"></i><div class="stat-value">₹{{ number_format(DB::table('user_investments')->where('user_id',$user->id)->sum('invested_amount') ?? 0, 0) }}</div><div class="stat-label">Total Invested</div></div>
        <div class="stat-card"><i class="fas fa-coins"></i><div class="stat-value">₹{{ number_format($wallet->total_earned ?? 0, 0) }}</div><div class="stat-label">Total Earned</div></div>
        <div class="stat-card"><i class="fas fa-users"></i><div class="stat-value">{{ DB::table('referral_relationships')->where('referrer_id',$user->id)->count() }}</div><div class="stat-label">Referrals</div></div>
    </div>
    
    <!-- Referral Section -->
    <div class="referral-section">
        <div class="section-header"><h3><i class="fas fa-link"></i> My Referral Link</h3><button class="copy-btn" onclick="copyReferralLink()"><i class="fas fa-copy"></i> Copy</button></div>
        <div class="referral-code-box"><code id="referralLink">{{ url('/') }}?ref={{ $user->referral_code }}</code></div>
        <div class="referral-stats">
            <div class="stat"><span>Level 1 (4%):</span><strong>{{ $levelCounts[1] ?? 0 }} members | ₹{{ number_format($levelCommissions[1] ?? 0, 2) }}</strong></div>
            <div class="stat"><span>Level 2 (3%):</span><strong>{{ $levelCounts[2] ?? 0 }} members | ₹{{ number_format($levelCommissions[2] ?? 0, 2) }}</strong></div>
            <div class="stat"><span>Level 3 (2%):</span><strong>{{ $levelCounts[3] ?? 0 }} members | ₹{{ number_format($levelCommissions[3] ?? 0, 2) }}</strong></div>
            <div class="stat"><span>Level 4 (1%):</span><strong>{{ $levelCounts[4] ?? 0 }} members | ₹{{ number_format($levelCommissions[4] ?? 0, 2) }}</strong></div>
        </div>
        <div class="total-commission">Total Commission Earned: <strong>₹{{ number_format($wallet->total_commission ?? 0, 2) }}</strong></div>
    </div>
    
    <!-- Edit Profile Form -->
    <div class="edit-profile-section">
        <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
        <form id="profileForm">
            @csrf
            <div class="form-group"><label>Full Name</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
            <div class="form-group"><label>Email Address</label><input type="email" class="form-control" value="{{ $user->email }}" disabled style="background:#f5f5f5"></div>
            <div class="form-group"><label>Mobile Number</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}" required></div>
            <button type="submit" class="update-btn"><i class="fas fa-save"></i> Update Profile</button>
        </form>
    </div>
    
    <!-- Logout Button -->
    <div class="logout-section">
        <button class="logout-btn" onclick="logout()">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>
</div>

<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')">
        <i class="fas fa-home"></i><span>Home</span>
    </div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')">
        <i class="fas fa-hard-hat"></i><span>Mining area</span>
    </div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')">
        <i class="fas fa-chart-line"></i><span>My mining</span>
    </div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')">
        <i class="fas fa-user"></i><span>Me</span>
    </div>
    <div class="nav-item" onclick="loadPage('{{ url('/wallet-history') }}')">
        <i class="fas fa-history"></i><span>History</span>
    </div>
</div>

<style>
.profile-container { padding-bottom: 20px; }
.profile-header { text-align: center; margin-bottom: 25px; }
.avatar-section { position: relative; display: inline-block; }
.avatar { width: 100px; height: 100px; border-radius: 50%; border: 3px solid #2266CC; }
.edit-avatar { position: absolute; bottom: 5px; right: 5px; background: #2266CC; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: white; font-size: 12px; }
.user-name { font-size: 1.4rem; font-weight: 800; margin-top: 12px; }
.user-email, .user-mobile, .referral-code, .joined-date { font-size: 0.8rem; color: #6F7D95; margin: 5px 0; }
.wallet-summary { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
.wallet-card-small { background: white; border-radius: 20px; padding: 15px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 5px 15px rgba(0,0,0,0.05); cursor: pointer; }
.wallet-card-small:first-child { border-left: 4px solid #FF914D; }
.wallet-card-small:last-child { border-left: 4px solid #2CC1A0; }
.wallet-icon i { font-size: 1.8rem; color: #2266CC; }
.wallet-info { flex: 1; margin-left: 12px; }
.wallet-label { font-size: 0.7rem; color: #6F7D95; text-transform: uppercase; }
.wallet-amount { font-weight: 800; font-size: 1.1rem; }
.recharge-btn-small, .withdraw-btn-small { background: #E9F0FE; border: none; border-radius: 20px; padding: 5px 12px; font-size: 0.7rem; cursor: pointer; }
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 25px; }
.stat-card { background: white; border-radius: 20px; padding: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.stat-card i { font-size: 1.5rem; color: #2266CC; }
.stat-value { font-weight: 800; font-size: 1.1rem; margin-top: 8px; }
.stat-label { font-size: 0.65rem; color: #6F7D95; }
.referral-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 24px; padding: 18px; margin-bottom: 25px; color: white; }
.section-header { display: flex; justify-content: space-between; margin-bottom: 12px; }
.copy-btn { background: rgba(255,255,255,0.2); border: none; border-radius: 20px; padding: 5px 12px; color: white; cursor: pointer; }
.referral-code-box { background: rgba(255,255,255,0.15); padding: 12px; border-radius: 12px; margin-bottom: 15px; }
.referral-code-box code { font-size: 0.75rem; color: white; }
.referral-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 15px; }
.referral-stats .stat span { font-size: 0.65rem; opacity: 0.8; display: block; }
.referral-stats .stat strong { font-size: 0.8rem; display: block; margin-top: 5px; }
.total-commission { text-align: center; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); }
.edit-profile-section { background: white; border-radius: 24px; padding: 18px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.form-group { margin-bottom: 15px; }
.form-group label { font-size: 0.75rem; font-weight: 600; display: block; margin-bottom: 5px; color: #6F7D95; }
.form-control { width: 100%; padding: 10px; border: 1px solid #E2E8F0; border-radius: 12px; }
.update-btn { width: 100%; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 12px; color: white; font-weight: 600; cursor: pointer; }

/* Logout Button Styles */
.logout-section { margin-bottom: 25px; }
.logout-btn { width: 100%; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; border-radius: 50px; padding: 12px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
.logout-btn:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(220,53,69,0.3); }

.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; border: 1px solid #E9EDF2; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }

@media (max-width: 600px) { 
    .stats-grid { grid-template-columns: repeat(2,1fr); } 
    .referral-stats { grid-template-columns: repeat(2,1fr); }
}
</style>

<script>
function copyReferralLink() { 
    navigator.clipboard.writeText(document.getElementById('referralLink').innerText); 
    showToast('Referral link copied!'); 
}

function showRechargeModal() { 
    $('#rechargeModal').modal('show'); 
}

function showWithdrawModal() { 
    $('#withdrawModal').modal('show'); 
}

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = '{{ url("/logout") }}';
    }
}

$('#profileForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({ 
        url: '{{ url("/update-profile") }}', 
        type: 'POST', 
        data: $(this).serialize(),
        success: function(r) { 
            if(r.success) { 
                showToast(r.message); 
                setTimeout(function() { location.reload(); }, 1500); 
            } else { 
                showToast(r.message, 'error'); 
            } 
        }
    });
});
</script>
@endsection