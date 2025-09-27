@extends('layouts.app')

@section('title', 'Available Courses')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Available Courses</h4>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Search courses..." id="searchCourses">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="islamic-studies">Islamic Studies</option>
                            <option value="language">Language</option>
                            <option value="history">History</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="priceFilter">
                            <option value="">All Prices</option>
                            <option value="free">Free</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($courses ?? [] as $course)
    <div class="col-md-4 mb-4">
        <div class="card">
            <img src="{{ $course->image ? asset('storage/' . $course->image) : asset('taplate/assets/img/elements/2.jpg') }}" class="card-img-top" alt="Course Image" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-label-primary">{{ $course->category->name ?? 'General' }}</span>
                    <h5 class="text-primary mb-0">${{ number_format($course->price ?? 0, 0) }}</h5>
                </div>
                <h5 class="card-title">{{ $course->title }}</h5>
                <p class="card-text">{{ Str::limit($course->description ?? 'No description available', 80) }}</p>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <small class="text-muted">
                        <i class="bx bx-time me-1"></i>{{ $course->duration_hours ?? 0 }} hours
                    </small>
                    <small class="text-muted">
                        <i class="bx bx-user me-1"></i>{{ $course->enrollments_count ?? 0 }} students
                    </small>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xs me-2">
                            <span class="avatar-initial rounded-circle bg-label-success">{{ substr($course->instructor->name ?? 'T', 0, 2) }}</span>
                        </div>
                        <small class="text-muted">{{ $course->instructor->name ?? 'Instructor' }}</small>
                    </div>
                    <button class="btn btn-primary btn-sm" onclick="enrollCourse({{ $course->id }})">
                        <i class="bx bx-plus me-1"></i>Enroll
                    </button>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center text-muted py-5">
            <i class="bx bx-book-open display-4 mb-3"></i>
            <h5>No courses available</h5>
            <p>Check back later for new courses</p>
        </div>
    </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
function enrollCourse(courseId) {
    if(confirm('Are you sure you want to enroll in this course?')) {
        fetch('/student/enroll', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({course_id: courseId})
        })
        .then(response => response.json())
        .then(data => {
            if(data.message) {
                alert(data.message);
                if(data.message.includes('successfully')) {
                    location.reload();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}
</script>
@endpush