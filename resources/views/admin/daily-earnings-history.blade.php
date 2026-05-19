@extends('admin.layouts.admin-master')

@section('title', 'Daily Earnings History')

@section('content')
<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-history"></i> Daily Earnings Processing History</h4>
        <a href="{{ url('/admin/daily-earnings') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Process
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Processed By</th>
                        <th>Users Affected</th>
                        <th>Total Amount Credited</th>
                        <th>Processed At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $index => $record)
                    <tr>
                        <td>{{ $history->firstItem() + $index }}</td>
                        <td><strong>{{ date('d M Y', strtotime($record->processed_at)) }}</strong></td>
                        <td>{{ $record->processed_by ?? 'System' }}</td>
                        <td>{{ $record->total_users_affected }} users</td>
                        <td><span class="text-success">₹{{ number_format($record->total_amount_credited, 2) }}</span></td>
                        <td>{{ date('d M Y h:i A', strtotime($record->created_at)) }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection