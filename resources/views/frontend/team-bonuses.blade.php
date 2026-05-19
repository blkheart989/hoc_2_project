@extends('frontend.layouts.master')

@section('title', 'Team Bonuses - Achieve Milestones & Earn Rewards')
@section('description', 'Build your team and earn one-time bonuses at 5, 15, and 30 members. Get ₹300, ₹500, and ₹1000 rewards!')

@section('content')
<div class="bonus-container">
    
    <!-- Header -->
    <div class="bonus-header">
        <h1><i class="fas fa-trophy"></i> Team Achievement Bonuses</h1>
        <p>Build your team and earn one-time bonus rewards!</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="bonus-stats">
        <div class="stat-card">
            <div class="stat-value">{{ $currentTeamCount ?? 0 }}</div>
            <div class="stat-label">Total Team Members</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">₹{{ number_format($totalBonus ?? 0, 2) }}</div>
            <div class="stat-label">Total Bonus Earned</div>
        </div>
    </div>
    
    <!-- Milestones -->
    <div class="milestones-section">
        <h3><i class="fas fa-flag-checkered"></i> Milestone Rewards</h3>
        
        <!-- Milestone 5 -->
        <div class="milestone-card {{ ($currentTeamCount ?? 0) >= 5 ? 'achieved' : '' }}">
            <div class="milestone-icon"><i class="fas fa-users"></i></div>
            <div class="milestone-info">
                <div class="milestone-target">5 Team Members</div>
                <div class="milestone-reward">🎁 ₹300 One-Time Bonus</div>
            </div>
            <div class="milestone-status">
                @if(($currentTeamCount ?? 0) >= 5)
                    @php
                        $earned = DB::table('team_bonuses')->where('user_id', session('user_id'))->where('milestone', 5)->exists();
                    @endphp
                    @if($earned)
                        <span class="badge-earned"><i class="fas fa-check-circle"></i> Earned</span>
                    @else
                        <span class="badge-ready"><i class="fas fa-gift"></i> Ready to Claim</span>
                    @endif
                @else
                    <span class="badge-locked"><i class="fas fa-lock"></i> Locked</span>
                @endif
            </div>
        </div>
        
        <!-- Milestone 15 -->
        <div class="milestone-card {{ ($currentTeamCount ?? 0) >= 15 ? 'achieved' : '' }}">
            <div class="milestone-icon"><i class="fas fa-users"></i></div>
            <div class="milestone-info">
                <div class="milestone-target">15 Team Members</div>
                <div class="milestone-reward">🎁 ₹500 One-Time Bonus</div>
            </div>
            <div class="milestone-status">
                @if(($currentTeamCount ?? 0) >= 15)
                    @php
                        $earned = DB::table('team_bonuses')->where('user_id', session('user_id'))->where('milestone', 15)->exists();
                    @endphp
                    @if($earned)
                        <span class="badge-earned"><i class="fas fa-check-circle"></i> Earned</span>
                    @else
                        <span class="badge-ready"><i class="fas fa-gift"></i> Ready to Claim</span>
                    @endif
                @else
                    <span class="badge-locked"><i class="fas fa-lock"></i> Locked</span>
                @endif
            </div>
        </div>
        
        <!-- Milestone 30 -->
        <div class="milestone-card {{ ($currentTeamCount ?? 0) >= 30 ? 'achieved' : '' }}">
            <div class="milestone-icon"><i class="fas fa-users"></i></div>
            <div class="milestone-info">
                <div class="milestone-target">30 Team Members</div>
                <div class="milestone-reward">🎁 ₹1000 One-Time Bonus</div>
            </div>
            <div class="milestone-status">
                @if(($currentTeamCount ?? 0) >= 30)
                    @php
                        $earned = DB::table('team_bonuses')->where('user_id', session('user_id'))->where('milestone', 30)->exists();
                    @endphp
                    @if($earned)
                        <span class="badge-earned"><i class="fas fa-check-circle"></i> Earned</span>
                    @else
                        <span class="badge-ready"><i class="fas fa-gift"></i> Ready to Claim</span>
                    @endif
                @else
                    <span class="badge-locked"><i class="fas fa-lock"></i> Locked</span>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Next Milestone Progress -->
    @if(isset($nextMilestone) && $nextMilestone)
    <div class="next-milestone">
        <h3><i class="fas fa-chart-line"></i> Next Milestone Progress</h3>
        <div class="progress-card">
            <div class="progress-info">
                <span>Need {{ $needed }} more member(s) to reach {{ $nextMilestone }} members</span>
                <span class="reward">Reward: ₹{{ number_format($nextAmount, 2) }}</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ ($currentTeamCount / $nextMilestone) * 100 }}%"></div>
            </div>
            <div class="progress-text">{{ $currentTeamCount }}/{{ $nextMilestone }} members ({{ round(($currentTeamCount / $nextMilestone) * 100) }}%)</div>
        </div>
    </div>
    @endif
    
    <!-- Bonus History -->
    @if(count($bonuses) > 0)
    <div class="bonus-history">
        <h3><i class="fas fa-history"></i> Bonus History</h3>
        <div class="history-list">
            @foreach($bonuses as $bonus)
            <div class="history-item">
                <div class="history-icon"><i class="fas fa-trophy"></i></div>
                <div class="history-info">
                    <div class="history-title">{{ $bonus->milestone }} Team Members Milestone</div>
                    <div class="history-date">{{ date('d M Y, h:i A', strtotime($bonus->paid_at)) }}</div>
                </div>
                <div class="history-amount text-success">+ ₹{{ number_format($bonus->bonus_amount, 2) }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Info Box -->
    <div class="info-box">
        <i class="fas fa-info-circle"></i>
        <div class="info-text">
            <strong>How it works:</strong><br>
            • Bonuses are awarded automatically when you reach each milestone<br>
            • This is a ONE-TIME bonus (not recurring)<br>
            • Bonuses are credited directly to your Balance Wallet<br>
            • Invite more members to unlock higher rewards!
        </div>
    </div>
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')"><i class="fas fa-home"></i><span>Home</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')"><i class="fas fa-hard-hat"></i><span>Mining</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')"><i class="fas fa-chart-line"></i><span>My mining</span></div>
    <div class="nav-item active" onclick="loadPage('{{ url('/team-bonuses') }}')"><i class="fas fa-trophy"></i><span>Bonuses</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')"><i class="fas fa-user"></i><span>Me</span></div>
</div>

<style>
.bonus-container { padding-bottom: 20px; }
.bonus-header { text-align: center; margin-bottom: 25px; }
.bonus-header h1 { font-size: 1.4rem; color: #1E293B; }
.bonus-header p { color: #6F7D95; font-size: 0.85rem; }

.bonus-stats { display: grid; grid-template-columns: repeat(2,1fr); gap: 15px; margin-bottom: 25px; }
.stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 24px; padding: 20px; text-align: center; color: white; }
.stat-value { font-size: 2rem; font-weight: 800; }
.stat-label { font-size: 0.7rem; opacity: 0.9; margin-top: 5px; }

.milestones-section { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.milestones-section h3 { font-size: 1rem; margin-bottom: 20px; color: #1E293B; }

.milestone-card { display: flex; align-items: center; gap: 15px; padding: 15px; background: #F8FAFE; border-radius: 20px; margin-bottom: 12px; transition: 0.3s; }
.milestone-card.achieved { background: #E9F6EC; border-left: 4px solid #2CC1A0; }
.milestone-icon i { font-size: 2rem; color: #2266CC; }
.milestone-info { flex: 1; }
.milestone-target { font-weight: 800; color: #1E293B; }
.milestone-reward { font-size: 0.75rem; color: #FF914D; margin-top: 4px; }

.badge-earned { background: #E9F6EC; color: #2C6B2F; padding: 5px 12px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.badge-ready { background: #FFF3CD; color: #856404; padding: 5px 12px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.badge-locked { background: #F2F4F8; color: #8C9BB0; padding: 5px 12px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }

.next-milestone { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.next-milestone h3 { font-size: 1rem; margin-bottom: 15px; color: #1E293B; }
.progress-card { background: #F8FAFE; border-radius: 16px; padding: 15px; }
.progress-info { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.75rem; }
.reward { color: #FF914D; font-weight: 600; }
.progress-bar { background: #EFF2F8; border-radius: 20px; height: 10px; overflow: hidden; margin: 10px 0; }
.progress-fill { background: #2CC1A0; height: 10px; border-radius: 20px; width: 0%; }
.progress-text { font-size: 0.7rem; color: #6F7D95; text-align: center; }

.bonus-history { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.bonus-history h3 { font-size: 1rem; margin-bottom: 15px; color: #1E293B; }
.history-item { display: flex; align-items: center; gap: 15px; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
.history-item:last-child { border-bottom: none; }
.history-icon i { font-size: 1.5rem; color: #2266CC; }
.history-info { flex: 1; }
.history-title { font-weight: 600; font-size: 0.85rem; color: #1E293B; }
.history-date { font-size: 0.7rem; color: #8C9BB0; }
.history-amount { font-weight: 700; font-size: 0.9rem; }
.text-success { color: #2CC1A0; }

.info-box { background: #F0F4FE; border-radius: 20px; padding: 15px; display: flex; gap: 12px; align-items: flex-start; }
.info-box i { font-size: 1.2rem; color: #2266CC; margin-top: 2px; }
.info-text { font-size: 0.7rem; color: #4A5568; line-height: 1.5; }

.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }
@media (max-width: 600px) { .milestone-card { flex-wrap: wrap; } }
</style>
@endsection