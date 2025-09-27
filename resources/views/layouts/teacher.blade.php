@extends('layouts.admin')

@section('content')
<div class="d-flex">
    <!-- Teacher Sidebar -->
    <div class="sidebar position-fixed" style="width: 280px; height: 100vh; z-index: 1000;">
        <div class="p-4 border-bottom">
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: var(--primary-color); border-radius: 12px;">
                    <i class="fas fa-chalkboard-teacher text-white fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Teacher Portal</h4>
                    <small class="text-muted">{{ auth()->user()->name }}</small>
                </div>
            </div>
        </div>
        
        <nav class="p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center py-3" href="/teacher/dashboard">
                        <i class="fas fa-chart-line me-3"></i>
                        <span class="fw-medium">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center py-3" href="/teacher/courses">
                        <i class="fas fa-graduation-cap me-3"></i>
                        <span class="fw-medium">My Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.live-classes') ? 'active' : '' }} d-flex align-items-center py-3" href="{{ route('teacher.live-classes') }}">
                        <i class="fas fa-video me-3"></i>
                        <span class="fw-medium">Live Classes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center py-3" href="/teacher/students">
                        <i class="fas fa-users me-3"></i>
                        <span class="fw-medium">Students</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center py-3" href="/teacher/assignments">
                        <i class="fas fa-tasks me-3"></i>
                        <span class="fw-medium">Assignments</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-grow-1" style="margin-left: 280px;">
        @parent
    </div>
</div>
@endsection