@extends('frontend.layouts.master')

@section('title', 'Upload Payment Proof - HOC Mining')

@section('content')
<div class="proof-container">
    <div class="proof-header">
        <h1><i class="fas fa-upload"></i> Upload Payment Proof</h1>
        <p>Your payment was successful! Please upload the screenshot and UTR number</p>
    </div>
    
    <div class="proof-card">
        <div class="payment-info">
            <div class="info-row">
                <span>Payment ID:</span>
                <strong>{{ $paymentId }}</strong>
            </div>
            <div class="info-row">
                <span>Amount:</span>
                <strong class="text-success">₹{{ number_format($amount, 2) }}</strong>
            </div>
        </div>
        
        <form id="proofForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="payment_id" value="{{ $paymentId }}">
            <input type="hidden" name="amount" value="{{ $amount }}">
            
            <div class="form-group">
                <label>UTR Number / Transaction ID</label>
                <input type="text" name="utr_number" class="form-control" placeholder="Enter UTR number from bank statement" required>
                <small class="text-muted">Find UTR in your bank statement or payment confirmation</small>
            </div>
            
            <div class="form-group">
                <label>Payment Screenshot</label>
                <input type="file" name="payment_screenshot" class="form-control" accept="image/*" required>
                <small class="text-muted">Upload screenshot showing successful payment</small>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-check-circle"></i> Submit for Verification
            </button>
        </form>
        
        <div class="info-box">
            <i class="fas fa-clock"></i>
            <div class="info-text">
                After submission, admin will verify your payment and credit the amount to your wallet within 24 hours.
            </div>
        </div>
    </div>
</div>

<script>
$('#proofForm').on('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    
    $('.submit-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
    
    $.ajax({
        url: '{{ url("/submit-proof") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                showToast(response.message);
                setTimeout(function() {
                    window.location.href = '{{ url("/wallet-history") }}';
                }, 2000);
            } else {
                showToast(response.message, 'error');
                $('.submit-btn').prop('disabled', false).html('<i class="fas fa-check-circle"></i> Submit for Verification');
            }
        },
        error: function() {
            showToast('Failed to submit proof', 'error');
            $('.submit-btn').prop('disabled', false).html('<i class="fas fa-check-circle"></i> Submit for Verification');
        }
    });
});
</script>

<style>
.proof-container { max-width: 500px; margin: 0 auto; padding-bottom: 20px; }
.proof-header { text-align: center; margin-bottom: 25px; }
.proof-header h1 { font-size: 1.3rem; }
.proof-card { background: white; border-radius: 28px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
.payment-info { background: #F8FAFE; border-radius: 16px; padding: 15px; margin-bottom: 25px; }
.info-row { display: flex; justify-content: space-between; padding: 8px 0; }
.form-group { margin-bottom: 20px; }
.form-group label { font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 8px; }
.form-control { width: 100%; padding: 12px; border: 1px solid #E2E8F0; border-radius: 12px; }
.submit-btn { width: 100%; background: linear-gradient(135deg, #2266CC 0%, #1a52a3 100%); border: none; border-radius: 50px; padding: 14px; color: white; font-weight: 700; cursor: pointer; }
.info-box { background: #F0F4FE; border-radius: 16px; padding: 15px; display: flex; gap: 12px; margin-top: 20px; font-size: 0.75rem; }
.text-success { color: #2CC1A0; }
</style>
@endsection