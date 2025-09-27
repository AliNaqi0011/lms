@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user-graduate"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Total Students</span>
                        <h3 class="card-title mb-2">{{ $stats['total_students'] ?? 156 }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> {{ $stats['students_growth'] ?? 12 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-user-plus"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Enrollments</span>
                        <h3 class="card-title mb-2">{{ $stats['total_enrollments'] ?? 89 }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> {{ $stats['enrollments_growth'] ?? 15 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-info"><i class="bx bx-dollar-sign"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Revenue</span>
                        <h3 class="card-title mb-2">${{ number_format($stats['total_revenue'] ?? 12450, 2) }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> {{ $stats['revenue_growth'] ?? 18 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-book-open"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Courses</span>
                        <h3 class="card-title mb-2">{{ $stats['total_courses'] ?? 24 }}</h3>
                        <small class="text-muted">Active courses</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Monthly Revenue</h5>
            </div>
            <div class="card-body">
                <div id="revenueChart"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Courses</h5>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @forelse($stats['top_courses'] ?? [] as $course)
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $course->title }}</h6>
                                <small class="text-muted">{{ $course->enrollments_count }} enrollments</small>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-center text-muted">No course data available</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Enrollments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recent_enrollments'] ?? [] as $enrollment)
                            <tr>
                                <td>{{ $enrollment->user->name ?? 'Unknown' }}</td>
                                <td>{{ $enrollment->course->title ?? 'Unknown Course' }}</td>
                                <td>${{ number_format($enrollment->paid_amount ?? 0, 2) }}</td>
                                <td>{{ $enrollment->created_at ? $enrollment->created_at->diffForHumans() : 'Unknown' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No recent enrollments</td>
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