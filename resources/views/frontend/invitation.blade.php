@extends('frontend.layouts.master')

@section('title', 'Invitation - Refer & Earn')
@section('description', 'Invite friends and earn lifetime commission up to 4 levels')

@section('content')
<div class="invitation-container">
    
    <!-- Referral Link Section -->
    <div class="referral-link-card">
        <h3><i class="fas fa-link"></i> Your Referral Link</h3>
        <div class="referral-link-box">
            <input type="text" id="referralLink" value="{{ url('/register') }}?ref={{ session('user_referral_code') }}" readonly>
            <button class="copy-btn" onclick="copyReferralLink()"><i class="fas fa-copy"></i> Copy</button>
        </div>
        <p class="note">Share this link with your friends. When they register using your link, you earn commission!</p>
    </div>
    
    <!-- Commission Structure -->
    <div class="commission-structure">
        <h3><i class="fas fa-chart-line"></i> Commission Structure</h3>
        <div class="commission-grid">
            <div class="commission-card">
                <div class="level">Level 1</div>
                <div class="percentage">5%</div>
                <div class="desc">Direct Referrals</div>
            </div>
            <div class="commission-card">
                <div class="level">Level 2</div>
                <div class="percentage">3%</div>
                <div class="desc">Indirect Referrals</div>
            </div>
            <div class="commission-card">
                <div class="level">Level 3</div>
                <div class="percentage">1%</div>
                <div class="desc">Indirect Referrals</div>
            </div>
            <div class="commission-card">
                <div class="level">Level 4</div>
                <div class="percentage">1%</div>
                <div class="desc">Indirect Referrals</div>
            </div>
        </div>
    </div>
    
    <!-- How to Earn -->
    <div class="how-to-earn">
        <h3><i class="fas fa-graduation-cap"></i> How to Earn</h3>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-text">Share your referral link with friends & family</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-text">They register using your link and invest in mining packages</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-text">You earn commission on every investment they make</div>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-text">Commission automatically credited to your Balance Wallet</div>
            </div>
        </div>
    </div>
    
    <!-- Share Options -->
    <div class="share-options">
        <h3><i class="fas fa-share-alt"></i> Share via</h3>
        <div class="share-buttons">
            <button class="share-btn whatsapp" onclick="shareWhatsApp()"><i class="fab fa-whatsapp"></i> WhatsApp</button>
            <button class="share-btn telegram" onclick="shareTelegram()"><i class="fab fa-telegram"></i> Telegram</button>
            <button class="share-btn facebook" onclick="shareFacebook()"><i class="fab fa-facebook"></i> Facebook</button>
            <button class="share-btn twitter" onclick="shareTwitter()"><i class="fab fa-twitter"></i> Twitter</button>
        </div>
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
    
<style>
.invitation-container { padding-bottom: 20px; }
.referral-link-card, .commission-structure, .how-to-earn, .share-options {
    background: white; border-radius: 24px; padding: 20px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}
h3 { font-size: 1.1rem; margin-bottom: 15px; color: #1E293B; }
.referral-link-box { display: flex; gap: 10px; margin-bottom: 10px; }
.referral-link-box input { flex: 1; padding: 12px; border: 1px solid #E2E8F0; border-radius: 12px; background: #F8FAFE; font-size: 0.8rem; }
.copy-btn { background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 12px; padding: 0 20px; color: white; cursor: pointer; }
.note { font-size: 0.7rem; color: #6F7D95; }
.commission-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 15px; }
.commission-card { text-align: center; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; color: white; }
.commission-card .level { font-size: 0.8rem; opacity: 0.8; }
.commission-card .percentage { font-size: 1.8rem; font-weight: 800; margin: 5px 0; }
.commission-card .desc { font-size: 0.65rem; opacity: 0.9; }
.steps { display: flex; flex-direction: column; gap: 12px; }
.step { display: flex; align-items: center; gap: 15px; }
.step-number { width: 30px; height: 30px; background: #2266CC; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
.step-text { font-size: 0.85rem; color: #1E293B; }
.share-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
.share-btn { padding: 10px 20px; border: none; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; color: white; }
.share-btn.whatsapp { background: #25D366; }
.share-btn.telegram { background: #0088cc; }
.share-btn.facebook { background: #1877F2; }
.share-btn.twitter { background: #1DA1F2; }
@media (max-width: 600px) { .commission-grid { grid-template-columns: repeat(2,1fr); } }
</style>

<script>
function copyReferralLink() {
    var link = document.getElementById('referralLink');
    link.select();
    document.execCommand('copy');
    showToast('Referral link copied!');
}
function shareWhatsApp() {
    var text = "Join HOC Mining and earn daily profits! Use my referral link: {{ url('/register') }}?ref={{ session('user_referral_code') }}";
    window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank');
}
function shareTelegram() {
    var text = "Join HOC Mining and earn daily profits! Use my referral link: {{ url('/register') }}?ref={{ session('user_referral_code') }}";
    window.open('https://t.me/share/url?url=' + encodeURIComponent(text), '_blank');
}
function shareFacebook() {
    var url = "{{ url('/register') }}?ref={{ session('user_referral_code') }}";
    window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url), '_blank');
}
function shareTwitter() {
    var text = "Join HOC Mining and earn daily profits! Use my referral link: {{ url('/register') }}?ref={{ session('user_referral_code') }}";
    window.open('https://twitter.com/intent/tweet?text=' + encodeURIComponent(text), '_blank');
}
</script>
@endsection