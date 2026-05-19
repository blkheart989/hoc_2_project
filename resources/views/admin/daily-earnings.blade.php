@extends('admin.layouts.admin-master')

@section('title', 'Daily Earnings Processing')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-chart-line"></i> Process Daily Earnings</h4>
            </div>
            <div class="card-body">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-users fa-2x"></i>
                            <h3>{{ $totalActiveUsers }}</h3>
                            <p>Active Users</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-chart-simple fa-2x"></i>
                            <h3>{{ $activeInvestments }}</h3>
                            <p>Active Investments</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-rupee-sign fa-2x"></i>
                            <h3>₹{{ number_format($totalDailyPayout, 2) }}</h3>
                            <p>Total Daily Payout</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-clock fa-2x"></i>
                            <h3>{{ $lastProcessed ? date('d M Y', strtotime($lastProcessed->processed_at)) : 'Not Yet' }}</h3>
                            <p>Last Processed Date</p>
                        </div>
                    </div>
                </div>
                
                <!-- Process Form -->
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Warning:</strong> This will add daily earnings to ALL active users' balance wallets. 
                    This action should be performed <strong>ONCE per day</strong> only.
                </div>
                
                <form method="POST" action="{{ url('/admin/process-daily-earnings') }}" onsubmit="return confirm('⚠️ Are you sure you want to process daily earnings for selected date?\n\nThis will add earnings to ALL active users and CANNOT be undone!\n\nClick OK to continue.')">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-calendar"></i> Select Date</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                <small class="text-muted">Select the date for which you want to process earnings</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-play-circle"></i> Process Daily Earnings
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <a href="{{ url('/admin/daily-earnings-history') }}" class="btn btn-info">
                        <i class="fas fa-history"></i> View Processing History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.3s;
}
.stat-card:hover {
    transform: translateY(-5px);
}
.stat-card i { 
    color: #667eea; 
    margin-bottom: 10px;
    display: inline-block;
}
.stat-card h3 { 
    font-size: 1.8rem; 
    font-weight: 800; 
    margin: 10px 0;
    color: #1E293B;
}
.stat-card p {
    color: #6F7D95;
    margin: 0;
}
</style>
@endsection