@extends('admin.layouts.admin-master')
@section('title', 'Recharge Requests')

@section('content')
<div class="card">
    <div class="card-header"><h4>Recharge Requests</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Payment Method</th><th>Transaction ID</th><th>Screenshot</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($requests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->user_name }}<br><small>{{ $r->user_email }}</small></td>
                        <td>₹{{ number_format($r->amount,2) }}</td>
                        <td>{{ $r->payment_method }}</td>
                        <td>{{ $r->transaction_id }}</td>
                        <td>@if($r->payment_screenshot)<a href="{{ asset('uploads/recharges/'.$r->payment_screenshot) }}" target="_blank">View</a>@endif</td>
                        <td><span class="badge bg-{{ $r->status=='pending'?'warning':($r->status=='approved'?'success':'danger') }}">{{ $r->status }}</span></td>
                        <td>
                            @if($r->status == 'pending')
                            <a href="/admin/approve-recharge/{{ $r->id }}" class="btn btn-success btn-sm" onclick="return confirm('Approve this recharge?')">Approve</a>
                            <a href="/admin/reject-recharge/{{ $r->id }}" class="btn btn-danger btn-sm" onclick="return confirm('Reject this recharge?')">Reject</a>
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
@endsection