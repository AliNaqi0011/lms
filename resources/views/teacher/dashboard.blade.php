@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2">
            @include('partials.sidebar')
        </div>
        <div class="col-md-9 col-lg-10">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Courses</h5>
                            <h2>{{ $courses->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Total Students</h5>
                            <h2>{{ $totalStudents }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5>Total Earnings</h5>
                            <h2>${{ number_format($totalEarnings, 2) }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>My Courses</h5>
                </div>
                <div class="card-body">
                    @forelse($courses as $course)
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <h6>{{ $course->title }}</h6>
                                <p class="text-muted">{{ Str::limit($course->description, 100) }}</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'warning' }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p>No courses found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection