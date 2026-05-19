@extends('frontend.layouts.master')

@section('title', 'Mining Area - Buy Mining Packages')
@section('description', 'Invest in HC Prime Mining packages and earn daily returns')

@section('content')
<div class="time-row">
    <span class="time-badge"><i class="far fa-clock"></i> {{ date('h:i:s A') }}</span>
</div>

<div class="product-list">
    @if(count($packages) > 0)
        @foreach($packages as $package)
        <div class="product-card {{ $package->is_hot ? 'hot' : '' }}">
            @if($package->is_hot)
            <div class="hot-badge">🔥 HOT</div>
            @endif
            
            <div class="package-image">
                <div class="image-placeholder">
                    <i class="fas fa-hard-hat"></i>
                    <span>{{ $package->name }}</span>
                </div>
            </div>
            
            <div class="product-title">
                {{ $package->name }}
                <span class="price">₹{{ number_format($package->price, 2) }}</span>
            </div>
            
            <div class="product-stats">
                <div class="stat-row"><span><i class="fas fa-box"></i> In stock:</span><strong>{{ number_format($package->stock) }}</strong></div>
                <div class="stat-row"><span><i class="fas fa-calendar"></i> Term:</span><strong>{{ $package->term_days }} days</strong></div>
                <div class="stat-row"><span><i class="fas fa-chart-line"></i> Daily income:</span><strong class="text-success">₹{{ number_format($package->daily_income, 2) }}</strong></div>
                <div class="stat-row"><span><i class="fas fa-coins"></i> Total earnings:</span><strong>₹{{ number_format($package->total_earnings, 2) }}</strong></div>
                <div class="stat-row"><span><i class="fas fa-lock"></i> Purchase limit:</span><strong>{{ $package->purchase_limit }}</strong></div>
                <div class="stat-row"><span><i class="fas fa-star"></i> Level:</span><strong>{{ $package->required_level }}</strong></div>
            </div>
            
            <button class="invest-btn" data-id="{{ $package->id }}" data-name="{{ $package->name }}" data-price="{{ $package->price }}" data-term="{{ $package->term_days }}" data-daily="{{ $package->daily_income }}">
                <i class="fas fa-rocket"></i> Invest Now
            </button>
        </div>
        @endforeach
    @else
        <div class="no-packages"><i class="fas fa-database"></i><p>No mining packages available.</p></div>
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
.product-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; margin-bottom: 30px; }
.product-card { background: white; border-radius: 28px; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); position: relative; border: 1px solid #f0f0f0; }
.product-card.hot { background: linear-gradient(135deg, #FFF5F5 0%, white 100%); border: 2px solid #FF4444; }
.hot-badge { position: absolute; top: -10px; right: 20px; background: #FF4444; color: white; padding: 5px 15px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; }
.package-image { text-align: center; margin-bottom: 15px; }
.image-placeholder { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 30px; text-align: center; color: white; }
.image-placeholder i { font-size: 50px; display: block; margin-bottom: 10px; }
.product-title { font-weight: 800; font-size: 1.15rem; display: flex; justify-content: space-between; margin-bottom: 15px; }
.price { background: #E9F6EC; padding: 5px 14px; border-radius: 30px; font-size: 0.85rem; color: #2C6B2F; }
.product-stats { margin: 15px 0; }
.stat-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #F0F0F0; }
.stat-row span { font-size: 0.8rem; color: #6F7D95; }
.text-success { color: #2CC1A0 !important; }
.invest-btn { width: 100%; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 12px; color: white; font-weight: 700; cursor: pointer; margin-top: 10px; }
@media (max-width: 768px) { .product-list { grid-template-columns: 1fr; } }
@media (min-width: 1280px) { .product-list { grid-template-columns: repeat(3, 1fr); } }
</style>

<script>
$(document).ready(function() {
    $('.invest-btn').click(function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var price = $(this).data('price');
        var term = $(this).data('term');
        var daily = $(this).data('daily');
        var totalReturns = (price * 1.45).toFixed(2);
        
        if(confirm('💎 Confirm Investment\n\nPackage: ' + name + '\nAmount: ₹' + price.toLocaleString() + '\nDaily Income: ₹' + daily + '\nTerm: ' + term + ' days\nTotal Returns: ₹' + parseFloat(totalReturns).toLocaleString() + '\n\nClick OK to proceed')) {
            $.ajax({
                url: '{{ url("/invest") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', package_id: id, amount: price },
                success: function(r) {
                    if(r.success) { showToast(r.message); setTimeout(function() { location.reload(); }, 2000); }
                    else { showToast(r.message, 'error'); }
                },
                error: function() { showToast('Investment failed', 'error'); }
            });
        }
    });
});
</script>
@endsection