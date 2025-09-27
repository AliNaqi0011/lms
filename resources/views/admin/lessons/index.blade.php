@extends('layouts.app')

@section('title', 'Lessons')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Course Lessons</h5>
                    <small class="text-muted">{{ $course->title ?? 'Quran Recitation' }}</small>
                </div>
                <a href="{{ route('admin.courses.lessons.create', $course->id ?? 1) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>Add Lesson
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Lesson</th>
                                <th>Duration</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lessons ?? [] as $lesson)
                            <tr>
                                <td><span class="badge bg-label-primary">{{ $lesson->order }}</span></td>
                                <td>
                                    <div>
                                        <h6 class="mb-0">{{ $lesson->title }}</h6>
                                        <small class="text-muted">{{ Str::limit($lesson->content ?? 'No description', 50) }}</small>
                                    </div>
                                </td>
                                <td>{{ $lesson->duration_minutes }} min</td>
                                <td><span class="badge bg-label-{{ $lesson->is_free ? 'success' : 'warning' }}">{{ $lesson->is_free ? 'Free' : 'Premium' }}</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.courses.lessons.edit', [$course->id ?? 1, $lesson->id]) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <a class="dropdown-item" href="#" onclick="deleteLesson({{ $lesson->id }})"><i class="bx bx-trash me-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No lessons found for this course</td>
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
function deleteLesson(id) {
    if(confirm('Are you sure you want to delete this lesson?')) {
        fetch(`/admin/courses/{{ $course->id ?? 1 }}/lessons/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => location.reload());
    }
}
</script>
@endpush