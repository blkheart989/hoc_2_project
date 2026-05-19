@extends('frontend.layouts.master')

@section('title', 'My Investments - HOC Mining')

@section('content')
<div class="investments-container">
    <h3 class="section-title"><i class="fas fa-chart-line"></i> My Mining Investments</h3>
    
    @if(count($investments) > 0)
        @foreach($investments as $inv)
        <div class="investment-card">
            <div class="investment-header">
                <div class="package-name">{{ $inv->package_name }}</div>
                <div class="status-badge {{ $inv->status }}">{{ ucfirst($inv->status) }}</div>
            </div>
            <div class="investment-details">
                <div class="detail-row">
                    <span><i class="fas fa-money-bill-wave"></i> Invested Amount:</span>
                    <strong>₹{{ number_format($inv->invested_amount, 2) }}</strong>
                </div>
                <div class="detail-row">
                    <span><i class="fas fa-calendar-day"></i> Daily Income:</span>
                    <strong class="text-success">₹{{ number_format($inv->daily_earning, 2) }}</strong>
                </div>
                <div class="detail-row">
                    <span><i class="fas fa-coins"></i> Total Earned:</span>
                    <strong>₹{{ number_format($inv->total_earned, 2) }}</strong>
                </div>
                <div class="detail-row">
                    <span><i class="fas fa-chart-simple"></i> Progress:</span>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ ($inv->days_completed / $inv->term_days) * 100 }}%"></div>
                    </div>
                    <span>{{ $inv->days_completed }}/{{ $inv->term_days }} days</span>
                </div>
                <div class="detail-row">
                    <span><i class="fas fa-calendar-alt"></i> Start Date:</span>
                    <span>{{ date('d M Y', strtotime($inv->start_date)) }}</span>
                </div>
                <div class="detail-row">
                    <span><i class="fas fa-calendar-check"></i> End Date:</span>
                    <span>{{ date('d M Y', strtotime($inv->end_date)) }}</span>
                </div>
            </div>
            <div class="info-message">
                <i class="fas fa-info-circle"></i> Daily earnings are automatically credited to your Balance Wallet by admin.
            </div>
        </div>
        @endforeach
    @else
        <div class="no-investments">
            <i class="fas fa-box-open"></i>
            <p>You haven't invested in any mining package yet.</p>
            <button class="invest-now-btn" onclick="loadPage('{{ url('/mining') }}')">
                <i class="fas fa-rocket"></i> Start Mining Now
            </button>
        </div>
    @endif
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
    

<style>
.investments-container { padding-bottom: 20px; }
.section-title { font-size: 1.2rem; margin-bottom: 20px; color: #1E293B; }
.investment-card { background: white; border-radius: 24px; padding: 18px; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.investment-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }
.package-name { font-weight: 800; font-size: 1rem; color: #1E293B; }
.status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
.status-badge.active { background: #E9F6EC; color: #2C6B2F; }
.status-badge.completed { background: #E9F0FE; color: #2266CC; }
.detail-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px dashed #f5f5f5; }
.detail-row:last-child { border-bottom: none; }
.detail-row span { font-size: 0.8rem; color: #6F7D95; }
.detail-row strong { font-size: 0.85rem; color: #1E293B; }
.text-success { color: #2CC1A0 !important; }
.progress-bar { flex: 1; height: 6px; background: #EFF2F8; border-radius: 10px; margin: 0 10px; overflow: hidden; }
.progress-fill { height: 100%; background: #2CC1A0; border-radius: 10px; transition: width 0.3s ease; }
.info-message { margin-top: 12px; padding: 10px; background: #F0F4FE; border-radius: 12px; font-size: 0.7rem; color: #2266CC; text-align: center; }
.info-message i { margin-right: 5px; }
.no-investments { text-align: center; padding: 60px 20px; background: white; border-radius: 28px; color: #8C9BB0; }
.no-investments i { font-size: 50px; margin-bottom: 15px; }
.invest-now-btn { margin-top: 15px; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 10px 25px; color: white; cursor: pointer; font-weight: 600; }
.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; border: 1px solid #E9EDF2; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }
</style>

<script>
function loadPage(url) {
    $('#loadingSpinner').show();
    $('#overlay').show();
    $.ajax({ url: url, type: 'GET', success: function(response) {
        var content = $(response).find('#mainContent').html();
        if(content) $('#mainContent').html(content);
        window.history.pushState({path: url}, '', url);
        $('#loadingSpinner').hide();
        $('#overlay').hide();
    }, error: function() { $('#loadingSpinner').hide(); $('#overlay').hide(); showToast('Error loading page', 'error'); } });
}
</script>

@endsection