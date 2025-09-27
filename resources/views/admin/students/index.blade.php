@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Enrolled Students</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments ?? [] as $enrollment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <span class="avatar-initial rounded bg-label-primary">{{ substr($enrollment->user->name ?? 'U', 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $enrollment->user->name ?? 'Unknown' }}</h6>
                                            <small class="text-muted">{{ $enrollment->user->email ?? 'No email' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <h6 class="mb-0">{{ $enrollment->course->title ?? 'Unknown Course' }}</h6>
                                        <small class="text-muted">{{ $enrollment->course->category->name ?? 'No Category' }}</small>
                                    </div>
                                </td>
                                <td>${{ number_format($enrollment->amount ?? $enrollment->paid_amount ?? 0, 2) }}</td>
                                <td>
                                    @php
                                        $statusColors = ['payment_pending' => 'warning', 'active' => 'success', 'rejected' => 'danger', 'completed' => 'info'];
                                        $color = $statusColors[$enrollment->status ?? 'payment_pending'] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-label-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $enrollment->status ?? 'Payment Pending')) }}</span>
                                </td>
                                <td>{{ $enrollment->created_at ? $enrollment->created_at->diffForHumans() : 'Unknown' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if($enrollment->status === 'payment_pending' && $enrollment->paid_amount > 0)
                                                <a class="dropdown-item" href="#" onclick="approveEnrollment({{ $enrollment->id }})"><i class="bx bx-check me-1"></i> Approve</a>
                                            @endif
                                            @if($enrollment->status === 'payment_pending')
                                                <a class="dropdown-item" href="#" onclick="rejectEnrollment({{ $enrollment->id }})"><i class="bx bx-x me-1"></i> Reject</a>
                                            @endif
                                            <a class="dropdown-item" href="#" onclick="viewEnrollment({{ $enrollment->id }})"><i class="bx bx-show me-1"></i> View</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No enrolled students found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveEnrollment(id) {
    if(confirm('Are you sure you want to approve this enrollment?')) {
        fetch(`/admin/enrollments/${id}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({teacher_id: 1})
        }).then(() => location.reload());
    }
}

function rejectEnrollment(id) {
    if(confirm('Are you sure you want to reject this enrollment?')) {
        fetch(`/admin/enrollments/${id}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => location.reload());
    }
}

function viewEnrollment(id) {
    window.location.href = `/admin/enrollments/${id}`;
}
</script>
@endpush