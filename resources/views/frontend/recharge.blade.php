@extends('frontend.layouts.master')

@section('title', 'Recharge Wallet - HOC Mining')

@section('content')
<div class="recharge-container">
    
    <div class="recharge-header">
        <h1><i class="fas fa-wallet"></i> Recharge Wallet</h1>
        <p>Choose your preferred payment method</p>
    </div>
    
    <div class="recharge-card">
        <!-- Current Balance -->
        <div class="wallet-info">
            <div class="wallet-balance">
                <span class="label">Current Balance</span>
                <span class="balance">₹{{ number_format($wallet->recharge_wallet ?? 0, 2) }}</span>
            </div>
        </div>
        
        <!-- Payment Method Tabs -->
        <div class="payment-tabs">
            <button class="tab-btn active" onclick="showMethod('manual')">
                <i class="fas fa-qrcode"></i> Manual UPI
            </button>
            <button class="tab-btn" onclick="showMethod('razorpay')">
                <i class="fas fa-bolt"></i> Razorpay (Instant)
            </button>
        </div>
        
        <!-- ==================== MANUAL UPI METHOD (Simplified) ==================== -->
        <div id="manualMethod" class="method-content active">
            <div class="upi-section">
                <div class="qr-container">
                    <div class="qr-code">
                        @if(file_exists(public_path('images/upi-qr.png')))
                            <img src="{{ asset('images/upi-qr.png') }}" alt="UPI QR Code">
                        @else
                            <div class="qr-placeholder">
                                <i class="fas fa-qrcode"></i>
                                <p>UPI QR Code</p>
                            </div>
                        @endif
                    </div>
                    <div class="upi-details-simple">
                        <div class="upi-id-box">
                            <span class="label">UPI ID</span>
                            <div class="upi-id-value">
                                <strong id="upiId">lalit10007@ptytes</strong>
                                <button class="copy-btn" onclick="copyText('lalit10007@ptytes')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                        <div class="note-box">
                            <i class="fas fa-info-circle"></i>
                            <span>Pay using any UPI app (Google Pay, PhonePe, Paytm)</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="amount-section">
                <h4>Select Amount</h4>
                <div class="amount-buttons">
                    <button type="button" class="amount-btn" data-amount="500" onclick="selectManualAmount(500)">₹500</button>
                    <button type="button" class="amount-btn" data-amount="1000" onclick="selectManualAmount(1000)">₹1000</button>
                    <button type="button" class="amount-btn" data-amount="2500" onclick="selectManualAmount(2500)">₹2500</button>
                    <button type="button" class="amount-btn" data-amount="5000" onclick="selectManualAmount(5000)">₹5000</button>
                    <button type="button" class="amount-btn" data-amount="10000" onclick="selectManualAmount(10000)">₹10000</button>
                </div>
                <div class="custom-amount">
                    <label>Custom Amount (Min ₹100)</label>
                    <input type="number" id="manualAmount" class="form-control" placeholder="Enter amount" min="100">
                </div>
            </div>
            
            <div class="info-box manual-info">
                <i class="fas fa-info-circle"></i>
                <div class="info-text">
                    <strong>How to pay via UPI:</strong><br>
                    1. Scan QR code or copy UPI ID<br>
                    2. Pay the amount using any UPI app<br>
                    3. Enter Transaction ID/UTR number below<br>
                    4. Upload payment screenshot<br>
                    5. Admin will verify and credit within 24 hours
                </div>
            </div>
            
            <form id="manualRechargeForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="amount" id="manualAmountHidden">
                <div class="form-group">
                    <label>Transaction ID / UTR Number</label>
                    <input type="text" name="transaction_id" class="form-control" placeholder="Enter UTR number from your payment app" required>
                </div>
                <div class="form-group">
                    <label>Payment Screenshot</label>
                    <input type="file" name="payment_screenshot" class="form-control" accept="image/*" required>
                    <small>Upload screenshot showing successful payment</small>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Submit for Verification
                </button>
            </form>
        </div>
        
        <!-- ==================== RAZORPAY METHOD ==================== -->
        <div id="razorpayMethod" class="method-content">
            <div class="razorpay-info">
                <div class="razorpay-logo">
                    <i class="fas fa-bolt"></i> Razorpay Instant Payment
                </div>
                <ul class="razorpay-features">
                    <li><i class="fas fa-check-circle"></i> Instant wallet credit</li>
                    <li><i class="fas fa-check-circle"></i> Pay with UPI / Card / Netbanking</li>
                    <li><i class="fas fa-check-circle"></i> No manual verification needed</li>
                </ul>
            </div>
            
            <div class="amount-section">
                <h4>Select Amount</h4>
                <div class="amount-buttons">
                    <button type="button" class="amount-btn-rz" data-amount="500" onclick="selectRzAmount(500)">₹500</button>
                    <button type="button" class="amount-btn-rz" data-amount="1000" onclick="selectRzAmount(1000)">₹1000</button>
                    <button type="button" class="amount-btn-rz" data-amount="2500" onclick="selectRzAmount(2500)">₹2500</button>
                    <button type="button" class="amount-btn-rz" data-amount="5000" onclick="selectRzAmount(5000)">₹5000</button>
                    <button type="button" class="amount-btn-rz" data-amount="10000" onclick="selectRzAmount(10000)">₹10000</button>
                </div>
                <div class="custom-amount">
                    <label>Custom Amount (Min ₹100)</label>
                    <input type="number" id="razorpayAmount" class="form-control" placeholder="Enter amount" min="100">
                </div>
            </div>
            
            <button id="payNowBtn" class="pay-btn">
                <i class="fas fa-lock"></i> Pay with Razorpay
            </button>
        </div>
    </div>
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')"><i class="fas fa-home"></i><span>Home</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')"><i class="fas fa-hard-hat"></i><span>Mining area</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')"><i class="fas fa-chart-line"></i><span>My mining</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/wallet-history') }}')"><i class="fas fa-history"></i><span>History</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')"><i class="fas fa-user"></i><span>Me</span></div>
</div>

<style>
.recharge-container { max-width: 500px; margin: 0 auto; padding-bottom: 20px; }
.recharge-header { text-align: center; margin-bottom: 25px; }
.recharge-header h1 { font-size: 1.5rem; color: #1E293B; }
.recharge-header p { color: #6F7D95; font-size: 0.85rem; }
.recharge-card { background: white; border-radius: 28px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }

.wallet-info { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 20px; margin-bottom: 25px; color: white; }
.wallet-balance { display: flex; justify-content: space-between; align-items: center; }
.wallet-balance .balance { font-size: 1.5rem; font-weight: 800; }

.payment-tabs { display: flex; gap: 10px; margin-bottom: 25px; }
.tab-btn { flex: 1; padding: 12px; background: #F2F4F8; border: none; border-radius: 50px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: 0.3s; }
.tab-btn.active { background: #2266CC; color: white; }
.method-content { display: none; }
.method-content.active { display: block; }

/* UPI Section */
.upi-section { background: #F8FAFE; border-radius: 24px; padding: 25px; margin-bottom: 25px; text-align: center; }
.qr-container { display: flex; flex-direction: column; align-items: center; gap: 20px; }
.qr-code img { width: 180px; height: 180px; border-radius: 20px; background: white; padding: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.qr-placeholder { width: 180px; height: 180px; background: white; border-radius: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 2px dashed #2266CC; }
.qr-placeholder i { font-size: 50px; color: #2266CC; margin-bottom: 10px; }
.qr-placeholder p { font-size: 0.7rem; color: #6F7D95; }
.upi-id-box { background: white; border-radius: 16px; padding: 15px; text-align: left; width: 100%; }
.upi-id-box .label { font-size: 0.7rem; color: #6F7D95; display: block; margin-bottom: 8px; }
.upi-id-value { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
.upi-id-value strong { font-size: 1rem; color: #1E293B; word-break: break-all; }
.note-box { background: #E9F6EC; border-radius: 12px; padding: 10px; display: flex; align-items: center; gap: 8px; font-size: 0.7rem; color: #2C6B2F; width: 100%; }

.amount-section h4 { font-size: 1rem; margin-bottom: 15px; color: #1E293B; }
.amount-buttons { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; margin-bottom: 20px; }
.amount-btn, .amount-btn-rz { padding: 12px; background: #F2F4F8; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; }
.amount-btn.active, .amount-btn-rz.active, .amount-btn:hover, .amount-btn-rz:hover { background: #2266CC; color: white; }
.custom-amount { margin-bottom: 20px; }
.custom-amount label { font-size: 0.8rem; color: #6F7D95; margin-bottom: 8px; display: block; }
.form-control { width: 100%; padding: 12px; border: 1px solid #E2E8F0; border-radius: 12px; }

.info-box { background: #F0F4FE; border-radius: 16px; padding: 15px; display: flex; gap: 12px; margin-bottom: 20px; font-size: 0.75rem; }
.info-box i { color: #2266CC; font-size: 1.2rem; }
.form-group { margin-bottom: 15px; }
.form-group label { font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 8px; }
.submit-btn, .pay-btn { width: 100%; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 14px; color: white; font-weight: 700; cursor: pointer; transition: 0.3s; }
.submit-btn:hover, .pay-btn:hover { transform: scale(1.02); }

.razorpay-info { background: linear-gradient(135deg, #0D9488 0%, #0F766E 100%); border-radius: 20px; padding: 20px; margin-bottom: 25px; color: white; }
.razorpay-logo { font-size: 1.2rem; font-weight: 700; margin-bottom: 15px; }
.razorpay-features { list-style: none; padding: 0; }
.razorpay-features li { padding: 5px 0; font-size: 0.8rem; }
.razorpay-features li i { margin-right: 8px; }

.copy-btn { background: #E9F0FE; border: none; border-radius: 20px; padding: 5px 12px; font-size: 0.7rem; cursor: pointer; }

.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }

@media (max-width: 600px) {
    .amount-buttons { grid-template-columns: repeat(2,1fr); }
    .upi-id-value { flex-direction: column; align-items: flex-start; }
}
</style>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let selectedManualAmount = 500;
let selectedRazorpayAmount = 500;

function showMethod(method) {
    document.querySelectorAll('.method-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    
    if(method === 'manual') {
        document.getElementById('manualMethod').classList.add('active');
        document.querySelector('.tab-btn:first-child').classList.add('active');
    } else {
        document.getElementById('razorpayMethod').classList.add('active');
        document.querySelector('.tab-btn:last-child').classList.add('active');
    }
}

function selectManualAmount(amount) {
    selectedManualAmount = amount;
    document.querySelectorAll('#manualMethod .amount-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('manualAmount').value = '';
}

function selectRzAmount(amount) {
    selectedRazorpayAmount = amount;
    document.querySelectorAll('#razorpayMethod .amount-btn-rz').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('razorpayAmount').value = '';
}

document.getElementById('manualAmount').addEventListener('input', function() {
    selectedManualAmount = this.value;
    document.querySelectorAll('#manualMethod .amount-btn').forEach(btn => btn.classList.remove('active'));
});

document.getElementById('razorpayAmount').addEventListener('input', function() {
    selectedRazorpayAmount = this.value;
    document.querySelectorAll('#razorpayMethod .amount-btn-rz').forEach(btn => btn.classList.remove('active'));
});

function copyText(text) {
    navigator.clipboard.writeText(text);
    showToast('UPI ID copied!');
}

// Manual Recharge Form Submit
$('#manualRechargeForm').on('submit', function(e) {
    e.preventDefault();
    
    let amount = selectedManualAmount;
    if(!amount || amount < 100) {
        showToast('Please enter a valid amount (minimum ₹100)', 'error');
        return;
    }
    
    $('#manualAmountHidden').val(amount);
    
    var formData = new FormData(this);
    $('.submit-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
    
    $.ajax({
        url: '{{ url("/submit-recharge") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                showToast(response.message);
                $('#manualRechargeForm')[0].reset();
                setTimeout(function() {
                    window.location.href = '{{ url("/wallet-history") }}';
                }, 2000);
            } else {
                showToast(response.message, 'error');
            }
            $('.submit-btn').prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Submit for Verification');
        },
        error: function() {
            showToast('Failed to submit request', 'error');
            $('.submit-btn').prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Submit for Verification');
        }
    });
});

// Razorpay Payment
$('#payNowBtn').click(function() {
    let amount = selectedRazorpayAmount;
    if(!amount || amount < 100) {
        showToast('Please enter a valid amount (minimum ₹100)', 'error');
        return;
    }
    
    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating Order...');
    
    $.ajax({
        url: '{{ url("/create-payment-link") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            amount: amount
        },
        success: function(response) {
            if(response.success && response.payment_link) {
                window.location.href = response.payment_link;
            } else {
                showToast(response.message, 'error');
                $('#payNowBtn').prop('disabled', false).html('<i class="fas fa-lock"></i> Pay with Razorpay');
            }
        },
        error: function() {
            showToast('Failed to create payment link', 'error');
            $('#payNowBtn').prop('disabled', false).html('<i class="fas fa-lock"></i> Pay with Razorpay');
        }
    });
});
</script>
@endsection