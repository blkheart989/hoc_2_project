@extends('admin.layouts.admin-master')
@section('title', 'Withdrawal Requests')

@section('content')
<div class="card">
    <div class="card-header"><h4>Withdrawal Requests</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Payment Method</th><th>Account Details</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($requests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->user_name }}<br><small>{{ $r->user_phone }}</small></td>
                        <td>₹{{ number_format($r->amount,2) }}</td>
                        <td>{{ $r->payment_method }}</td>
                        <td>@if($r->upi_id){{ $r->upi_id }}@else{{ $r->account_holder }}<br>{{ $r->account_number }}<br>{{ $r->ifsc_code }}@endif</td>
                        <td><span class="badge bg-{{ $r->status=='pending'?'warning':($r->status=='approved'?'success':'danger') }}">{{ $r->status }}</span></td>
                        <td>
                            @if($r->status == 'pending')
                            <a href="/admin/approve-withdrawal/{{ $r->id }}" class="btn btn-success btn-sm" onclick="return confirm('Approve this withdrawal?')">Approve</a>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $r->id }}">Reject</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $requests->links() }}
    </div>
</div>

@foreach($requests as $r)
<div class="modal fade" id="rejectModal{{ $r->id }}" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="/admin/reject-withdrawal/{{ $r->id }}">
            @csrf
            <div class="modal-header"><h5>Reject Withdrawal</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><textarea name="remarks" class="form-control" placeholder="Reason for rejection (optional)"></textarea></div>
            <div class="modal-footer"><button type="submit" class="btn btn-danger">Confirm Reject</button></div>
        </form>
    </div></div>
</div>
@endforeach
@endsection