@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Course</h5>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Back
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.courses.update', $course->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Course Title</label>
                                <input type="text" class="form-control" name="title" value="{{ $course->title ?? 'Quran Recitation' }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="4">{{ $course->description ?? 'Learn proper Tajweed and Quran recitation techniques' }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select class="form-select" name="category">
                                            <option value="Islamic Studies" {{ ($course->category ?? 'Islamic Studies') == 'Islamic Studies' ? 'selected' : '' }}>Islamic Studies</option>
                                            <option value="Language" {{ ($course->category ?? '') == 'Language' ? 'selected' : '' }}>Language</option>
                                            <option value="History" {{ ($course->category ?? '') == 'History' ? 'selected' : '' }}>History</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Price ($)</label>
                                        <input type="number" class="form-control" name="price" value="{{ $course->price ?? '99' }}" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Course Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="draft" {{ ($course->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="active" {{ ($course->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bx bx-save me-1"></i>Update Course
                        </button>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection