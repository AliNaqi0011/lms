@extends('layouts.app')

@section('title', 'Enrollment Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Enrollment Management</h5>
                <div class="btn-group">
                    <button class="btn btn-outline-primary btn-sm" onclick="filterEnrollments('all')">All</button>
                    <button class="btn btn-outline-warning btn-sm" onclick="filterEnrollments('payment_pending')">Payment Pending</button>
                    <button class="btn btn-outline-success btn-sm" onclick="filterEnrollments('active')">Active</button>
                    <button class="btn btn-outline-danger btn-sm" onclick="filterEnrollments('rejected')">Rejected</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="enrollmentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Payment Status</th>
                                <th>Enrollment Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments as $enrollment)
                            <tr data-status="{{ $enrollment->status }}">
                                <td>#{{ $enrollment->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <span class="avatar-initial rounded bg-label-primary">
                                                {{ substr($enrollment->user->name ?? 'U', 0, 2) }}
                                            </span>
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
                                <td>${{ number_format($enrollment->amount ?? 0, 2) }}</td>
                                <td>
                                    @if($enrollment->paid_amount > 0)
                                        <span class="text-success">${{ number_format($enrollment->paid_amount, 2) }}</span>
                                    @else
                                        <span class="text-danger">$0.00</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $paymentStatus = $enrollment->paid_amount > 0 ? 'paid' : 'pending';
                                        $paymentColor = $paymentStatus === 'paid' ? 'success' : 'warning';
                                    @endphp
                                    <span class="badge bg-label-{{ $paymentColor }}">{{ ucfirst($paymentStatus) }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'payment_pending' => 'warning', 
                                            'active' => 'success', 
                                            'rejected' => 'danger',
                                            'completed' => 'info'
                                        ];
                                        $color = $statusColors[$enrollment->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-label-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}</span>
                                </td>
                                <td>{{ $enrollment->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if(in_array($enrollment->status, ['pending', 'payment_pending', 'pending_approval']) || ($enrollment->status !== 'active' && $enrollment->status !== 'rejected'))
                                        <button class="btn btn-success btn-sm me-1" onclick="showTeacherModal({{ $enrollment->id }})">
                                            <i class="bx bx-check"></i> Approve
                                        </button>
                                    @endif
                                    @if($enrollment->status !== 'active' && $enrollment->status !== 'rejected')
                                        <button class="btn btn-danger btn-sm me-1" onclick="rejectEnrollment({{ $enrollment->id }})">
                                            <i class="bx bx-x"></i> Reject
                                        </button>
                                    @endif
                                    <button class="btn btn-outline-primary btn-sm" onclick="window.location.href='{{ route('admin.enrollments.show', $enrollment->id) }}'">
                                        <i class="bx bx-show"></i> View
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No enrollments found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($enrollments->hasPages())
                <div class="mt-3">
                    {{ $enrollments->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Teacher Assignment Modal -->
<div class="modal fade" id="teacherModal" tabindex="-1" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Teacher</h5>
                <button type="button" class="close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="teacherForm">
                    <div class="mb-3">
                        <label class="form-label">Select Teacher</label>
                        <select class="form-select" id="teacherSelect" required>
                            <option value="">Choose Teacher...</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="assignTeacher()">Assign & Approve</button>
            </div>
        </div>
    </div>
</div>

<style>
.modal.show { display: block !important; }
.modal-open { overflow: hidden; }
</style>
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
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.message) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.error || 'Failed to approve enrollment');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

function rejectEnrollment(id) {
    if(confirm('Are you sure you want to reject this enrollment?')) {
        fetch(`/admin/enrollments/${id}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.message) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.error || 'Failed to reject enrollment');
            }
        });
    }
}

let currentEnrollmentId = null;

function showTeacherModal(enrollmentId) {
    currentEnrollmentId = enrollmentId;
    document.getElementById('teacherModal').style.display = 'block';
    document.getElementById('teacherModal').classList.add('show');
    document.body.classList.add('modal-open');
}

function assignTeacher() {
    const teacherId = document.getElementById('teacherSelect').value;
    if(!teacherId) {
        alert('Please select a teacher');
        return;
    }
    
    console.log('Assigning teacher:', teacherId, 'to enrollment:', currentEnrollmentId);
    
    fetch(`/admin/enrollments/${currentEnrollmentId}/approve`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({teacher_id: teacherId})
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if(data.message) {
            alert(data.message);
            closeModal();
            location.reload();
        } else {
            alert(data.error || 'Failed to assign teacher');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error: ' + error.message);
    });
}

function closeModal() {
    document.getElementById('teacherModal').style.display = 'none';
    document.getElementById('teacherModal').classList.remove('show');
    document.body.classList.remove('modal-open');
}

function filterEnrollments(status) {
    const rows = document.querySelectorAll('#enrollmentsTable tbody tr[data-status]');
    rows.forEach(row => {
        if(status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endpush