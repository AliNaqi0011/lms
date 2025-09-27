@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2">
            @include('partials.sidebar')
        </div>
        <div class="col-md-9 col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>My Courses</h4>
                <a href="{{ route('teacher.courses.create') }}" class="btn btn-primary">Add Course</a>
            </div>

            <div class="card">
                <div class="card-body">
                    @forelse($courses as $course)
                        <div class="row mb-3 p-3 border rounded">
                            <div class="col-md-8">
                                <h5>{{ $course->title }}</h5>
                                <p class="text-muted">{{ $course->category->name ?? 'No Category' }}</p>
                                <p>{{ Str::limit($course->description, 150) }}</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'warning' }} mb-2">
                                    {{ ucfirst($course->status) }}
                                </span>
                                <br>
                                <a href="{{ route('teacher.courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </div>
                        </div>
                    @empty
                        <p>No courses found. <a href="{{ route('teacher.courses.create') }}">Create your first course</a></p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection