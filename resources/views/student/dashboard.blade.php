@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-white mb-2">Welcome back, {{ Auth::user()->name ?? 'Student' }}!</h4>
                        <p class="mb-0 opacity-75">Continue your Islamic learning journey</p>
                    </div>
                    <div class="text-end">
                        <h2 class="text-white mb-0">3</h2>
                        <small class="opacity-75">Enrolled Courses</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Enrolled Courses</span>
                        <h3 class="card-title mb-2">3</h3>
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
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Completed</span>
                        <h3 class="card-title mb-2">1</h3>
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
                        <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-time"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">In Progress</span>
                        <h3 class="card-title mb-2">2</h3>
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
                        <span class="avatar-initial rounded bg-label-info"><i class="bx bx-certificate"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Certificates</span>
                        <h3 class="card-title mb-2">1</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Courses</h5>
                <a href="{{ route('student.courses') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-label-primary">Islamic Studies</span>
                                    <span class="badge bg-label-warning">In Progress</span>
                                </div>
                                <h6 class="card-title mb-2">Quran Recitation</h6>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar" style="width: 65%"></div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">65% Complete</small>
                                    <small class="text-muted">Lesson 13/20</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-label-warning">Language</span>
                                    <span class="badge bg-label-success">Completed</span>
                                </div>
                                <h6 class="card-title mb-2">Arabic Language</h6>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">100% Complete</small>
                                    <small class="text-success">Certificate Earned</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Prayer Times</h5>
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Completed Lesson: Arabic Grammar</h6>
                                <small class="text-muted">Arabic Language Course</small>
                            </div>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                    </li>
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-play"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Started Lesson: Tajweed Rules</h6>
                                <small class="text-muted">Quran Recitation Course</small>
                            </div>
                            <small class="text-muted">1 day ago</small>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-user-plus"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Enrolled in Islamic History</h6>
                                <small class="text-muted">New course enrollment</small>
                            </div>
                            <small class="text-muted">3 days ago</small>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection