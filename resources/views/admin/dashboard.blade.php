@extends('admin.layouts.admin-master')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 25px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        pointer-events: none;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .stat-info h3 {
        font-size: 0.8rem;
        color: #6F7D95;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .stat-info .value {
        font-size: 2rem;
        font-weight: 800;
        color: #1E293B;
        margin: 0;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon i {
        font-size: 1.8rem;
        color: white;
    }
    
    /* Chart Container */
    .chart-container {
        background: white;
        border-radius: 25px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .chart-container h4 {
        font-size: 1rem;
        margin-bottom: 20px;
        color: #1E293B;
    }
    
    /* Recent Tables */
    .recent-section {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }
    
    .recent-card {
        background: white;
        border-radius: 25px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .recent-card h4 {
        font-size: 1rem;
        margin-bottom: 15px;
        color: #1E293B;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .recent-card h4 a {
        font-size: 0.75rem;
        color: #2266CC;
        text-decoration: none;
    }
    
    .recent-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .recent-table th, .recent-table td {
        padding: 12px 8px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .recent-table th {
        font-size: 0.7rem;
        color: #6F7D95;
        font-weight: 600;
    }
    
    .recent-table td {
        font-size: 0.8rem;
        color: #1E293B;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-approved, .badge-success {
        background: #E9F6EC;
        color: #2C6B2F;
    }
    
    .badge-pending {
        background: #FFF3CD;
        color: #856404;
    }
    
    .empty-state {
        text-align: center;
        padding: 30px;
        color: #8C9BB0;
    }
    
    @media (max-width: 768px) {
        .recent-section {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total Users</h3>
            <div class="value">{{ number_format($totalUsers) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total Investments</h3>
            <div class="value">₹{{ number_format($totalInvestments, 2) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-chart-line"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total Withdrawn</h3>
            <div class="value">₹{{ number_format($totalWithdrawals, 2) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Pending Recharges</h3>
            <div class="value">{{ number_format($pendingRecharges) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Pending Withdrawals</h3>
            <div class="value">{{ number_format($pendingWithdrawals) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-spinner"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Pending Amount</h3>
            <div class="value">₹{{ number_format($pendingAmount, 2) }}</div>
        </div>
        <div class="stat-icon">
            <i class="fas fa-rupee-sign"></i>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="recent-section">
    <!-- Recent Recharge Requests -->
    <div class="recent-card">
        <h4>
            <i class="fas fa-wallet"></i> Recent Recharge Requests
            <a href="{{ url('/admin/recharge-requests') }}">View All <i class="fas fa-arrow-right"></i></a>
        </h4>
        @if(count($recentRecharges) > 0)
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentRecharges as $r)
                    <tr>
                        <td>{{ $r->user_name }}</td>
                        <td>₹{{ number_format($r->amount, 2) }}</td>
                        <td><span class="badge badge-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">No recharge requests yet</div>
        @endif
    </div>
    
    <!-- Recent Withdrawal Requests -->
    <div class="recent-card">
        <h4>
            <i class="fas fa-hand-holding-usd"></i> Recent Withdrawal Requests
            <a href="{{ url('/admin/withdrawals') }}">View All <i class="fas fa-arrow-right"></i></a>
        </h4>
        @if(count($recentWithdrawals) > 0)
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentWithdrawals as $w)
                    <tr>
                        <td>{{ $w->user_name }}</td>
                        <td>₹{{ number_format($w->amount, 2) }}</td>
                        <td><span class="badge badge-{{ $w->status }}">{{ ucfirst($w->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">No withdrawal requests yet</div>
        @endif
    </div>
</div>

<!-- Recent Users -->
<div class="recent-card" style="margin-bottom: 20px;">
    <h4>
        <i class="fas fa-user-plus"></i> Recently Joined Users
        <a href="#">View All <i class="fas fa-arrow-right"></i></a>
    </h4>
    @if(count($recentUsers) > 0)
        <table class="recent-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentUsers as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email ?? '-' }}</td>
                    <td>{{ $u->phone }}</td>
                    <td>{{ date('d M Y', strtotime($u->created_at)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">No users yet</div>
    @endif
</div>

<style>
    .badge-approved, .badge-success { background: #E9F6EC; color: #2C6B2F; display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
    .badge-pending { background: #FFF3CD; color: #856404; display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
    .badge-rejected { background: #F8D7DA; color: #721C24; display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
</style>
@endsection