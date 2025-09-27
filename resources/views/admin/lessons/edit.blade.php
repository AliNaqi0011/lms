@extends('layouts.app')

@section('title', 'Edit Lesson')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Edit Lesson</h5>
                    <small class="text-muted">{{ $course->title ?? 'Quran Recitation' }}</small>
                </div>
                <a href="{{ route('admin.courses.lessons.index', $course->id ?? 1) }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Back
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.courses.lessons.update', [$course->id ?? 1, $lesson->id ?? 1]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Lesson Title</label>
                                <input type="text" class="form-control" name="title" value="{{ $lesson->title ?? 'Introduction to Tajweed' }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Content</label>
                                <textarea class="form-control" name="content" rows="6">{{ $lesson->content ?? 'Basic rules and principles of Tajweed' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Video URL</label>
                                <input type="url" class="form-control" name="video_url" value="{{ $lesson->video_url ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Duration (minutes)</label>
                                <input type="number" class="form-control" name="duration_minutes" value="{{ $lesson->duration_minutes ?? 25 }}" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Order</label>
                                <input type="number" class="form-control" name="order" value="{{ $lesson->order ?? 1 }}" min="1" required>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_free" id="is_free" {{ ($lesson->is_free ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_free">Free Lesson</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bx bx-save me-1"></i>Update Lesson
                        </button>
                        <a href="{{ route('admin.courses.lessons.index', $course->id ?? 1) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection