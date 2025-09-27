@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Courses</h5>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>Add Course
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Category</th>
                                <th>Students</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses ?? [] as $course)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('taplate/assets/img/icons/unicons/chart.png') }}" alt="Course" class="rounded me-3" width="40">
                                        <div>
                                            <h6 class="mb-0">{{ $course->title }}</h6>
                                            <small class="text-muted">{{ Str::limit($course->description ?? 'No description', 30) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-label-primary">{{ $course->category->name ?? 'No Category' }}</span></td>
                                <td>{{ $course->enrollments_count ?? 0 }}</td>
                                <td>${{ number_format($course->price ?? 0, 0) }}</td>
                                <td><span class="badge bg-label-{{ $course->status === 'published' ? 'success' : 'warning' }}">{{ ucfirst($course->status ?? 'Draft') }}</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.courses.edit', $course->id) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="#" onclick="deleteCourse({{ $course->id }})"><i class="bx bx-trash me-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No courses found</td>
                            </tr>
                            @endforelse
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('taplate/assets/img/icons/unicons/wallet.png') }}" alt="Course" class="rounded me-3" width="40">
                                        <div>
                                            <h6 class="mb-0">Arabic Language</h6>
                                            <small class="text-muted">Basic to Advanced</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-label-warning">Language</span></td>
                                <td>32</td>
                                <td>$149</td>
                                <td><span class="badge bg-label-success">Active</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.courses.edit', 2) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="#" onclick="deleteCourse(2)"><i class="bx bx-trash me-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('taplate/assets/img/icons/unicons/cc-success.png') }}" alt="Course" class="rounded me-3" width="40">
                                        <div>
                                            <h6 class="mb-0">Islamic History</h6>
                                            <small class="text-muted">From Prophet to Modern Era</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-label-info">History</span></td>
                                <td>28</td>
                                <td>$79</td>
                                <td><span class="badge bg-label-warning">Draft</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.courses.edit', 3) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="#" onclick="deleteCourse(3)"><i class="bx bx-trash me-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Total Courses</span>
                        <h3 class="card-title mb-2">{{ $courses->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Active Courses</span>
                        <h3 class="card-title mb-2">{{ $courses->where('status', 'published')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-edit"></i></span>
                    </div>
                    <div>
                        <span class="fw-semibold d-block mb-1">Draft Courses</span>
                        <h3 class="card-title mb-2">{{ $courses->where('status', 'draft')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteCourse(id) {
    if(confirm('Are you sure you want to delete this course?')) {
        fetch(`/admin/courses/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        }).then(() => location.reload());
    }
}
</script>
@endpush