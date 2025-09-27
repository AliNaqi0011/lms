@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .islamic-greeting {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    .greeting-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
        font-family: 'Amiri', serif;
    }
</style>
@endpush

@section('content')
<div class="islamic-greeting">
    <h1 class="greeting-title">السلام عليكم ورحمة الله وبركاته</h1>
    <p class="mb-0">Welcome back, {{ Auth::user()->name ?? 'Admin' }}. May Allah bless your efforts in spreading Islamic knowledge.</p>
</div>

<div class="row">
    <div class="col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Today's Activity 📊</h5>
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-2">New Students: <span class="fw-bold text-success">{{ $stats['recent_activity']['new_users_today'] ?? 0 }}</span></p>
                                <p class="mb-2">New Enrollments: <span class="fw-bold text-info">{{ $stats['recent_activity']['new_enrollments_today'] ?? 0 }}</span></p>
                            </div>
                            <div class="col-6">
                                <p class="mb-2">Revenue Today: <span class="fw-bold text-warning" data-stat="revenue">${{ number_format($stats['recent_activity']['revenue_today'] ?? 0, 2) }}</span></p>
                                <p class="mb-2">Pending: <span class="fw-bold text-danger" data-stat="pending">{{ $stats['pending_enrollments'] ?? 0 }}</span></p>
                            </div>
                        </div>
                        <a href="{{ route('admin.enrollments.index') }}" class="btn btn-sm btn-outline-primary">Manage Enrollments</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('taplate/assets/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="View Badge User" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body" data-stat="students">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('taplate/assets/img/icons/unicons/chart-success.png') }}" alt="chart success" class="rounded" />
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Students</span>
                        <h3 class="card-title mb-2">{{ $stats['total_students'] ?? 0 }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +{{ $stats['growth_stats']['users_growth'] ?? 0 }}%</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('taplate/assets/img/icons/unicons/wallet-info.png') }}" alt="Courses" class="rounded" />
                            </div>
                        </div>
                        <span>Courses</span>
                        <h3 class="card-title text-nowrap mb-1" data-stat="courses">{{ $stats['total_courses'] ?? 0 }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +{{ $stats['growth_stats']['courses_growth'] ?? 0 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
        <div class="card">
            <div class="row row-bordered g-0">
                <div class="col-md-8">
                    <h5 class="card-header m-0 me-2 pb-3">Enrollment Statistics</h5>
                    <div id="totalRevenueChart" class="px-2"></div>
                </div>
                <div class="col-md-4">
                    <div class="card-body">
                        <div class="text-center">
                            <h6 class="mb-3">Monthly Growth</h6>
                            <div id="growthChart"></div>
                            <div class="text-center fw-semibold pt-3 mb-2">{{ $stats['growth_stats']['enrollments_growth'] ?? 0 }}% Growth</div>
            <small class="text-muted">This Week vs Last Week</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
        <div class="row">
            <div class="col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('taplate/assets/img/icons/unicons/paypal.png') }}" alt="Teachers" class="rounded" />
                            </div>
                        </div>
                        <span class="d-block mb-1">Teachers</span>
                        <h3 class="card-title text-nowrap mb-2">{{ $stats['active_teachers'] ?? 0 }}</h3>
                        <small class="text-info fw-semibold"><i class="bx bx-user"></i> Active</small>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('taplate/assets/img/icons/unicons/cc-primary.png') }}" alt="Enrollments" class="rounded" />
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Enrollments</span>
                        <h3 class="card-title mb-2" data-stat="enrollments">{{ $stats['active_enrollments'] ?? 0 }}</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +{{ $stats['growth_stats']['enrollments_growth'] ?? 0 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Popular Courses</h5>
                    <small class="text-muted">Top performing courses</small>
                </div>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @forelse($stats['popular_courses'] ?? [] as $course)
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $course['title'] }}</h6>
                                <small class="text-muted">{{ $course['enrollments'] }} students</small>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-center text-muted">No courses available</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 order-1 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title m-0 me-2">Recent Activity</h5>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @forelse($notifications ?? [] as $notification)
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx {{ $notification['icon'] ?? 'bx-bell' }}"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $notification['title'] }}</h6>
                                <small class="text-muted">{{ $notification['time'] ?? 'Just now' }}</small>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-center text-muted">No recent activity</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 order-2 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title m-0 me-2">Prayer Times</h5>
                <small class="text-muted">Today's Schedule</small>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    <li class="d-flex justify-content-between mb-3">
                        <span>Fajr</span>
                        <span class="fw-semibold text-primary">5:30 AM</span>
                    </li>
                    <li class="d-flex justify-content-between mb-3">
                        <span>Dhuhr</span>
                        <span class="fw-semibold text-primary">12:45 PM</span>
                    </li>
                    <li class="d-flex justify-content-between mb-3">
                        <span>Asr</span>
                        <span class="fw-semibold text-primary">4:20 PM</span>
                    </li>
                    <li class="d-flex justify-content-between mb-3">
                        <span>Maghrib</span>
                        <span class="fw-semibold text-primary">6:55 PM</span>
                    </li>
                    <li class="d-flex justify-content-between">
                        <span>Isha</span>
                        <span class="fw-semibold text-primary">8:15 PM</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('taplate/assets/js/dashboards-analytics.js') }}"></script>
<script>
// Real-time dashboard updates
function updateDashboardStats() {
    fetch('/admin/ajax/dashboard-stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.data;
                // Update stat cards
                document.querySelector('[data-stat="students"] h3').textContent = stats.total_students;
                document.querySelector('[data-stat="courses"] h3').textContent = stats.total_courses;
                document.querySelector('[data-stat="enrollments"] h3').textContent = stats.active_enrollments;
                document.querySelector('[data-stat="revenue"] .text-warning').textContent = '$' + parseFloat(stats.revenue_today).toFixed(2);
                document.querySelector('[data-stat="pending"] .text-danger').textContent = stats.pending_enrollments;
            }
        })
        .catch(error => console.error('Error updating stats:', error));
}

function updateRecentActivity() {
    fetch('/admin/ajax/recent-activity')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const activityContainer = document.querySelector('.recent-activity-list');
                if (activityContainer) {
                    let html = '';
                    data.data.forEach(item => {
                        html += `
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-info"><i class="bx ${item.icon}"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">${item.title}</h6>
                                        <small class="text-muted">${item.message}</small>
                                        <br><small class="text-muted">${item.time}</small>
                                    </div>
                                </div>
                            </li>
                        `;
                    });
                    activityContainer.innerHTML = html;
                }
            }
        })
        .catch(error => console.error('Error updating activity:', error));
}

// Update every 30 seconds
setInterval(updateDashboardStats, 30000);
setInterval(updateRecentActivity, 60000);

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    updateDashboardStats();
    updateRecentActivity();
});
</script>
@endpush