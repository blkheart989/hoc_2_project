@extends('frontend.layouts.master')

@section('title', 'Dashboard - HOC Mining')
@section('description', 'View your HOC Mining dashboard')

@section('content')
<div class="status-row">
    <span class="time-badge"><i class="far fa-clock"></i> {{ date('h:i A') }}</span>
    <span class="user-id" onclick="loadPage('{{ url('/profile') }}')">
        <i class="fas fa-user-circle"></i> 
        {{ session('user_phone') ? substr(session('user_phone'), 0, 3) . '***' . substr(session('user_phone'), -3) : 'Guest' }}
    </span>
</div>

<div class="wallet-grid">
    <div class="wallet-card" onclick="showRechargeModal()">
        <div class="wallet-label"><i class="fas fa-wallet"></i> RECHARGE WALLET</div>
        <div class="wallet-amount" id="rechargeWallet">₹{{ number_format($wallet->recharge_wallet ?? 0, 2) }}</div>
        <small style="color:#FF914D;">+ Add funds</small>
    </div>
    <div class="wallet-card" onclick="showWithdrawModal()">
        <div class="wallet-label"><i class="fas fa-coins"></i> BALANCE WALLET</div>
        <div class="wallet-amount" id="balanceWallet">₹{{ number_format($wallet->balance_wallet ?? 0, 2) }}</div>
        <small style="color:#2CC1A0;">Rewards available</small>
    </div>
</div>

<div class="menu-grid">
    <div class="menu-item" onclick="showToast('Bonus section coming soon')">
        <div class="menu-icon"><i class="fas fa-gift"></i></div>
        <div class="menu-label">Bonus</div>
    </div>
    <div class="menu-item" onclick="showToast('HOC Rewards coming soon')">
        <div class="menu-icon"><i class="fas fa-trophy"></i></div>
        <div class="menu-label">HOC Rewards</div>
    </div>
   <div class="menu-item" onclick="loadPage('{{ url('/direct-milestones') }}')">
    <div class="menu-icon"><i class="fas fa-trophy"></i></div>
    <div class="menu-label">Milestones</div>
</div>
    <div class="menu-item" onclick="loadPage('{{ url('/invitation') }}')">
        <div class="menu-icon"><i class="fas fa-user-plus"></i></div>
        <div class="menu-label">Invitation</div>
    </div>
    <div class="menu-item" onclick="loadPage('{{ url('/my-teams') }}')">
        <div class="menu-icon"><i class="fas fa-users"></i></div>
        <div class="menu-label">My teams</div>
    </div>
    <div class="menu-item" onclick="showToast('Customer Service: support@hocmining.com')">
        <div class="menu-icon"><i class="fas fa-headset"></i></div>
        <div class="menu-label">customer service</div>
    </div>
    <div class="menu-item" onclick="showWithdrawModal()">
        <div class="menu-icon"><i class="fas fa-hand-holding-usd"></i></div>
        <div class="menu-label">Withdraw</div>
    </div>
   <div class="wallet-card" onclick="window.location.href='{{ url('/recharge') }}'">
    <div class="wallet-label"><i class="fas fa-wallet"></i> RECHARGE WALLET</div>
    <div class="wallet-amount" id="rechargeWallet">₹{{ number_format($wallet->recharge_wallet ?? 0, 2) }}</div>
    <small style="color:#FF914D;">+ Add funds via Razorpay</small>
</div>
    <div class="menu-item" onclick="showToast('Praise & Rewards coming soon')">
        <div class="menu-icon"><i class="fas fa-star-of-life"></i></div>
        <div class="menu-label">Praise & Rewards</div>
    </div>
    <div class="menu-item" onclick="loadPage('{{ url('/gallery') }}')">
        <div class="menu-icon"><i class="fas fa-images"></i></div>
        <div class="menu-label">Mining Gallery</div>
    </div>
</div>

<div class="app-banner" onclick="showToast('Download HOC App from official store')">
    <div class="app-banner-left">
        <div class="app-icon"><i class="fab fa-android"></i><i class="fab fa-apple"></i></div>
        <div><div class="app-text">HOC Official App</div><div class="app-sub">Mining on the go · Faster payouts</div></div>
    </div>
    <div class="download-icon"><i class="fas fa-download"></i> Get App</div>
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
    <div class="nav-item" onclick="loadPage('{{ url('/wallet-history') }}')">
        <i class="fas fa-history"></i><span>History</span>
    </div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')">
        <i class="fas fa-user"></i><span>Me</span>
    </div>
</div>

<div class="footer-note">Secure cloud mining · HOC ecosystem<br><small>© {{ date('Y') }} HOC Mining</small></div>

<!-- Recharge Modal -->
<div class="modal fade" id="rechargeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-wallet"></i> Recharge Wallet</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form id="rechargeForm" enctype="multipart/form-data">@csrf
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Amount (Rs)</label><input type="number" name="amount" class="form-control" min="100" required></div>
                <div class="mb-3"><label class="form-label">Payment Method</label><select name="payment_method" class="form-select"><option>UPI / Google Pay</option><option>Bank Transfer</option></select></div>
                <div class="mb-3"><label class="form-label">Transaction ID</label><input type="text" name="transaction_id" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Payment Screenshot</label><input type="file" name="payment_screenshot" class="form-control" accept="image/*" required></div>
                <div class="alert alert-info">Minimum recharge: ₹100. Your request will be verified within 24 hours.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Submit Request</button></div>
        </form>
    </div></div>
</div>

<!-- Withdraw Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-hand-holding-usd"></i> Withdraw Funds</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form id="withdrawForm">@csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Amount (Rs)</label>
                    <input type="number" name="amount" id="withdrawAmount" class="form-control" placeholder="Enter amount" min="100" step="1" required>
                    <small class="text-muted">Available balance: ₹<span id="availableBalance">{{ number_format($wallet->balance_wallet ?? 0, 2) }}</span></small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" id="withdrawMethod" class="form-select" required>
                        <option value="bank">Bank Account</option>
                        <option value="upi">UPI ID</option>
                    </select>
                </div>
                <div class="bank-fields" id="bankFields">
                    <div class="mb-3">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder" class="form-control" placeholder="Enter account holder name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control" placeholder="Enter account number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">IFSC Code</label>
                        <input type="text" name="ifsc_code" class="form-control" placeholder="Enter IFSC code">
                    </div>
                </div>
                <div class="upi-fields" id="upiFields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label">UPI ID</label>
                        <input type="text" name="upi_id" class="form-control" placeholder="Enter UPI ID (example@okhdfcbank)">
                    </div>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i> Minimum withdrawal: ₹100. Processed within 24-48 hours.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Request Withdraw</button>
            </div>
        </form>
    </div></div>
</div>

<script>
function showRechargeModal() { $('#rechargeModal').modal('show'); }
function showWithdrawModal() { $('#withdrawModal').modal('show'); }

// Toggle between bank and UPI fields
$('#withdrawMethod').on('change', function() {
    if($(this).val() == 'bank') {
        $('#bankFields').show();
        $('#upiFields').hide();
    } else {
        $('#bankFields').hide();
        $('#upiFields').show();
    }
});

// Recharge Form Submit
$('#rechargeForm').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({ 
        url: '{{ url("/submit-recharge") }}', 
        type: 'POST', 
        data: formData, 
        processData: false, 
        contentType: false,
        success: function(r) { 
            if(r.success) { 
                showToast(r.message); 
                $('#rechargeModal').modal('hide'); 
                $('#rechargeForm')[0].reset(); 
            } else { 
                showToast(r.message, 'error'); 
            } 
        },
        error: function() { 
            showToast('Failed to submit request', 'error'); 
        }
    });
});

// Withdraw Form Submit
$('#withdrawForm').on('submit', function(e) {
    e.preventDefault();
    
    var amount = $('#withdrawAmount').val();
    var balance = parseFloat($('#availableBalance').text().replace(/,/g, ''));
    
    if(!amount || amount == '') {
        showToast('Please enter an amount', 'error');
        return;
    }
    
    if(parseFloat(amount) < 100) {
        showToast('Minimum withdrawal amount is ₹100', 'error');
        return;
    }
    
    if(parseFloat(amount) > balance) {
        showToast('Insufficient balance! Available: ₹' + balance.toFixed(2), 'error');
        return;
    }
    
    $('.btn-success').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.ajax({
        url: '{{ url("/submit-withdrawal") }}',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                showToast(response.message);
                $('#withdrawModal').modal('hide');
                $('#withdrawForm')[0].reset();
                $('#bankFields').show();
                $('#upiFields').hide();
                var newBalance = response.new_balance;
                $('#balanceWallet').text('₹' + newBalance.toLocaleString('en-IN', {minimumFractionDigits: 2}));
                $('#availableBalance').text(newBalance.toFixed(2));
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function(xhr) {
            var errorMsg = xhr.responseJSON?.message || 'Withdrawal failed. Please try again.';
            showToast(errorMsg, 'error');
        },
        complete: function() {
            $('.btn-success').prop('disabled', false).html('Request Withdraw');
        }
    });
});
</script>
@endsection