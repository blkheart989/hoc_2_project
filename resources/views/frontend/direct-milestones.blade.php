@extends('frontend.layouts.master')

@section('title', 'Direct Referral Milestones - HOC Mining')

@section('content')
<div class="milestone-container">
    
    <div class="milestone-header">
        <h1><i class="fas fa-trophy"></i> Direct Referral Milestones</h1>
        <p>Build your direct team and earn one-time cash bonuses!</p>
    </div>
    
    <!-- Current Stats -->
    <div class="current-stats">
        <div class="stat-box">
            <div class="stat-value">{{ $directReferrals }}</div>
            <div class="stat-label">Your Direct Active Referrals</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">₹{{ number_format($totalBonus, 2) }}</div>
            <div class="stat-label">Total Bonus Earned</div>
        </div>
    </div>
    
    <!-- Milestones Table -->
    <div class="milestones-table">
        <h3><i class="fas fa-flag-checkered"></i> Milestone Rewards</h3>
        <div class="table-responsive">
            <table class="reward-table">
                <thead>
                    <tr>
                        <th>Milestone</th>
                        <th>Bonus Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($milestonesData as $data)
                    <tr class="{{ $data['earned'] ? 'earned' : ($data['achieved'] ? 'achieved' : 'locked') }}">
                        <td>{{ $data['milestone'] }} Direct Referrals</td>
                        <td class="bonus-amount">+ ₹{{ number_format($data['amount'], 2) }}</td>
                        <td>
                            @if($data['earned'])
                                <span class="badge-earned"><i class="fas fa-check-circle"></i> Earned</span>
                            @elseif($data['achieved'])
                                <span class="badge-ready"><i class="fas fa-gift"></i> Ready to Claim</span>
                            @else
                                <span class="badge-locked"><i class="fas fa-lock"></i> Locked</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
             </table>
        </div>
    </div>
    
    <!-- Next Milestone Progress -->
    @if($nextMilestone)
    <div class="next-milestone">
        <h3><i class="fas fa-chart-line"></i> Next Milestone: {{ $nextMilestone['milestone'] }} Direct Referrals</h3>
        <div class="progress-card">
            <div class="progress-info">
                <span>Need {{ $nextMilestone['needed'] }} more direct referral(s)</span>
                <span>Reward: ₹{{ number_format($nextMilestone['bonus_amount'], 2) }}</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ ($nextMilestone['current'] / $nextMilestone['milestone']) * 100 }}%"></div>
            </div>
            <div class="progress-text">{{ $nextMilestone['current'] }}/{{ $nextMilestone['milestone'] }} referrals ({{ round(($nextMilestone['current'] / $nextMilestone['milestone']) * 100) }}%)</div>
        </div>
    </div>
    @else
    <div class="all-achieved">
        <i class="fas fa-crown"></i>
        <h3>Congratulations!</h3>
        <p>You have achieved all milestone bonuses!</p>
    </div>
    @endif
    
    <!-- Bonus History -->
    @if(count($bonusHistory) > 0)
    <div class="bonus-history">
        <h3><i class="fas fa-history"></i> Bonus History</h3>
        @foreach($bonusHistory as $bonus)
        <div class="history-item">
            <div class="history-icon"><i class="fas fa-trophy"></i></div>
            <div class="history-info">
                <div class="history-title">{{ $bonus->milestone }} Direct Referrals Milestone</div>
                <div class="history-date">{{ date('d M Y, h:i A', strtotime($bonus->paid_at)) }}</div>
            </div>
            <div class="history-amount">+ ₹{{ number_format($bonus->bonus_amount, 2) }}</div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')"><i class="fas fa-home"></i><span>Home</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')"><i class="fas fa-hard-hat"></i><span>Mining area</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')"><i class="fas fa-chart-line"></i><span>My mining</span></div>
    <div class="nav-item active" onclick="loadPage('{{ url('/direct-milestones') }}')"><i class="fas fa-trophy"></i><span>Milestones</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')"><i class="fas fa-user"></i><span>Me</span></div>
</div>

<style>
.milestone-container { padding-bottom: 20px; }
.milestone-header { text-align: center; margin-bottom: 25px; }
.current-stats { display: grid; grid-template-columns: repeat(2,1fr); gap: 15px; margin-bottom: 25px; }
.stat-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 20px; text-align: center; color: white; }
.stat-value { font-size: 2rem; font-weight: 800; }
.stat-label { font-size: 0.7rem; opacity: 0.9; margin-top: 5px; }
.milestones-table { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.reward-table { width: 100%; border-collapse: collapse; }
.reward-table th, .reward-table td { padding: 12px; text-align: left; border-bottom: 1px solid #f0f0f0; }
.reward-table tr.earned { background: #E9F6EC; }
.reward-table tr.achieved { background: #FFF8F0; }
.badge-earned { background: #E9F6EC; color: #2C6B2F; padding: 4px 10px; border-radius: 20px; }
.badge-ready { background: #FFF3CD; color: #856404; padding: 4px 10px; border-radius: 20px; }
.badge-locked { background: #F2F4F8; color: #8C9BB0; padding: 4px 10px; border-radius: 20px; }
.next-milestone { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; }
.progress-card { background: #F8FAFE; border-radius: 16px; padding: 15px; }
.progress-bar { background: #EFF2F8; border-radius: 20px; height: 10px; overflow: hidden; }
.progress-fill { background: #2CC1A0; height: 10px; width: 0%; }
.all-achieved { text-align: center; background: linear-gradient(135deg, #2CC1A0 0%, #1a8a6f 100%); border-radius: 24px; padding: 30px; color: white; }
.bonus-history { background: white; border-radius: 24px; padding: 20px; margin-bottom: 25px; }
.history-item { display: flex; align-items: center; gap: 15px; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
.history-amount { font-weight: 700; color: #2CC1A0; }
.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }
</style>
@endsection