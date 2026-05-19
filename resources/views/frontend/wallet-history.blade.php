@extends('frontend.layouts.master')

@section('title', 'Wallet History - View All Transactions | HOC Mining')
@section('description', 'View your complete wallet history including daily earnings, withdrawal requests, recharge history, and referral commissions.')
@section('keywords', 'wallet history, transaction history, earning history, withdrawal history, recharge history')
@section('og_title', 'Wallet History - HOC Mining')
@section('og_description', 'Track all your earnings, withdrawals, and recharges in one place.')

@section('content')
<div class="wallet-history-container">
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-wallet"></i></div>
            <div class="summary-info">
                <div class="summary-label">Recharge Wallet</div>
                <div class="summary-amount">₹{{ number_format($wallet->recharge_wallet ?? 0, 2) }}</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-coins"></i></div>
            <div class="summary-info">
                <div class="summary-label">Balance Wallet</div>
                <div class="summary-amount">₹{{ number_format($wallet->balance_wallet ?? 0, 2) }}</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-chart-line"></i></div>
            <div class="summary-info">
                <div class="summary-label">Total Earned</div>
                <div class="summary-amount">₹{{ number_format($totalEarned ?? 0, 2) }}</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="summary-info">
                <div class="summary-label">Total Withdrawn</div>
                <div class="summary-amount">₹{{ number_format($totalWithdrawn ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="history-tabs">
        <button class="tab-btn active" onclick="showTab('earnings')">Daily Earnings</button>
        <button class="tab-btn" onclick="showTab('withdrawals')">Withdrawals</button>
        <button class="tab-btn" onclick="showTab('recharges')">Recharges</button>
        <button class="tab-btn" onclick="showTab('commissions')">Referral Commissions</button>
    </div>
    
    <!-- Daily Earnings Tab -->
    <div id="earningsTab" class="tab-content active">
        <h3><i class="fas fa-calendar-day"></i> Daily Earnings History</h3>
        @if(count($dailyEarnings) > 0)
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Date & Time (IST)</th>
                            <th>Package</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dailyEarnings as $earning)
                        <tr>
                            <td>{{ date('d M Y, h:i A', strtotime($earning->created_at)) }}</td>
                            <td>{{ $earning->package_name }}</td>
                            <td class="text-success">+ ₹{{ number_format($earning->amount_credited, 2) }}</td>
                            <td><span class="badge-success">Credited</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-links">{{ $dailyEarnings->links() }}</div>
        @else
            <div class="empty-state"><i class="fas fa-chart-line"></i><p>No daily earnings yet. Invest in mining packages to start earning!</p></div>
        @endif
    </div>
    
    <!-- Withdrawals Tab -->
    <div id="withdrawalsTab" class="tab-content">
        <h3><i class="fas fa-hand-holding-usd"></i> Withdrawal History</h3>
        @if(count($withdrawals) > 0)
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Request Date & Time (IST)</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Processed On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdrawals as $wd)
                        <tr>
                            <td>{{ date('d M Y, h:i A', strtotime($wd->created_at)) }}</td>
                            <td class="text-danger">- ₹{{ number_format($wd->amount, 2) }}</td>
                            <td>{{ ucfirst($wd->payment_method) }}</td>
                            <td>
                                @if($wd->status == 'pending')
                                    <span class="badge-pending"><i class="fas fa-clock"></i> Pending</span>
                                @elseif($wd->status == 'approved')
                                    <span class="badge-approved"><i class="fas fa-check-circle"></i> Approved</span>
                                @else
                                    <span class="badge-rejected"><i class="fas fa-times-circle"></i> Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($wd->approved_at)
                                    {{ date('d M Y, h:i A', strtotime($wd->approved_at)) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-links">{{ $withdrawals->links() }}</div>
        @else
            <div class="empty-state"><i class="fas fa-hand-holding-usd"></i><p>No withdrawal requests yet.</p></div>
        @endif
    </div>
    
    <!-- Recharges Tab -->
    <div id="rechargesTab" class="tab-content">
        <h3><i class="fas fa-wallet"></i> Recharge History</h3>
        @if(count($recharges) > 0)
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Request Date & Time (IST)</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Processed On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recharges as $rc)
                        <tr>
                            <td>{{ date('d M Y, h:i A', strtotime($rc->created_at)) }}</td>
                            <td class="text-success">+ ₹{{ number_format($rc->amount, 2) }}</td>
                            <td>{{ $rc->payment_method }}</td>
                            <td>{{ $rc->transaction_id }}</td>
                            <td>
                                @if($rc->status == 'pending')
                                    <span class="badge-pending"><i class="fas fa-clock"></i> Pending</span>
                                @elseif($rc->status == 'approved')
                                    <span class="badge-approved"><i class="fas fa-check-circle"></i> Approved</span>
                                @else
                                    <span class="badge-rejected"><i class="fas fa-times-circle"></i> Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($rc->approved_at)
                                    {{ date('d M Y, h:i A', strtotime($rc->approved_at)) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-links">{{ $recharges->links() }}</div>
        @else
            <div class="empty-state"><i class="fas fa-wallet"></i><p>No recharge requests yet.</p></div>
        @endif
    </div>
    
    <!-- Referral Commissions Tab -->
    <div id="commissionsTab" class="tab-content">
        <h3><i class="fas fa-users"></i> Referral Commission History</h3>
        @if(count($commissions) > 0)
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Date & Time (IST)</th>
                            <th>Referred User</th>
                            <th>Level</th>
                            <th>Investment Amount</th>
                            <th>Commission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commissions as $com)
                        <tr>
                            <td>{{ date('d M Y, h:i A', strtotime($com->created_at)) }}</td>
                            <td>{{ $com->referred_user }}</td>
                            <td>Level {{ $com->level }}</td>
                            <td>₹{{ number_format($com->investment_amount, 2) }}</td>
                            <td class="text-success">+ ₹{{ number_format($com->commission_amount, 2) }} ({{ $com->commission_percentage }}%)</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-links">{{ $commissions->links() }}</div>
        @else
            <div class="empty-state"><i class="fas fa-users"></i><p>No referral commissions yet. Invite friends to earn!</p></div>
        @endif
    </div>
</div>

<!-- Bottom Navigation -->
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
    

<style>
.wallet-history-container { padding-bottom: 20px; }
.summary-cards { display: grid; grid-template-columns: repeat(2,1fr); gap: 15px; margin-bottom: 25px; }
.summary-card { background: white; border-radius: 20px; padding: 15px; display: flex; align-items: center; gap: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.summary-icon i { font-size: 2rem; color: #2266CC; }
.summary-label { font-size: 0.7rem; color: #6F7D95; text-transform: uppercase; }
.summary-amount { font-weight: 800; font-size: 1.2rem; color: #1E293B; }
.history-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
.tab-btn { padding: 10px 20px; background: #F2F4F8; border: none; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: 0.3s; }
.tab-btn.active { background: #2266CC; color: white; }
.tab-content { display: none; background: white; border-radius: 24px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.tab-content.active { display: block; }
.table-responsive { overflow-x: auto; }
.history-table { width: 100%; border-collapse: collapse; min-width: 500px; }
.history-table th, .history-table td { padding: 12px; text-align: left; border-bottom: 1px solid #f0f0f0; }
.history-table th { background: #F8FAFE; font-weight: 600; font-size: 0.8rem; }
.history-table td { font-size: 0.8rem; }
.text-success { color: #2CC1A0; font-weight: 600; }
.text-danger { color: #dc3545; font-weight: 600; }
.badge-pending { background: #FFF3CD; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.badge-approved { background: #E9F6EC; color: #2C6B2F; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.badge-rejected { background: #F8D7DA; color: #721C24; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.badge-success { background: #E9F6EC; color: #2C6B2F; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; display: inline-block; }
.empty-state { text-align: center; padding: 50px; color: #8C9BB0; }
.empty-state i { font-size: 50px; margin-bottom: 15px; }
.pagination-links { margin-top: 20px; text-align: center; }
.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; border: 1px solid #E9EDF2; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }
@media (max-width: 600px) {
    .summary-cards { grid-template-columns: repeat(2,1fr); }
    .history-tabs { gap: 8px; }
    .tab-btn { padding: 6px 12px; font-size: 0.7rem; }
}
</style>

<script>
function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(tabName + 'Tab').classList.add('active');
    event.target.classList.add('active');
}
</script>
@endsection