@extends('layouts.app')

@section('title', 'Website Management')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-image-alt"></i></span>
                </div>
                <h5 class="mb-2">Hero Sections</h5>
                <p class="text-muted mb-3">Manage homepage banners</p>
                <a href="{{ route('admin.website.hero-sections') }}" class="btn btn-outline-primary">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-chat"></i></span>
                </div>
                <h5 class="mb-2">Testimonials</h5>
                <p class="text-muted mb-3">Student reviews</p>
                <a href="{{ route('admin.website.testimonials') }}" class="btn btn-outline-success">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-info"><i class="bx bx-calendar-event"></i></span>
                </div>
                <h5 class="mb-2">Events</h5>
                <p class="text-muted mb-3">Upcoming events</p>
                <a href="{{ route('admin.website.events') }}" class="btn btn-outline-info">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-edit"></i></span>
                </div>
                <h5 class="mb-2">Blog Posts</h5>
                <p class="text-muted mb-3">Articles and news</p>
                <a href="{{ route('admin.website.blog-posts') }}" class="btn btn-outline-warning">Manage</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-secondary"><i class="bx bx-file-blank"></i></span>
                </div>
                <h5 class="mb-2">Page Content</h5>
                <p class="text-muted mb-3">Static page content</p>
                <a href="{{ route('admin.website.page-content') }}" class="btn btn-outline-secondary">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3">
                    <span class="avatar-initial rounded bg-label-dark"><i class="bx bx-star"></i></span>
                </div>
                <h5 class="mb-2">Featured Courses</h5>
                <p class="text-muted mb-3">Homepage featured courses</p>
                <a href="{{ route('admin.website.featured-courses') }}" class="btn btn-outline-dark">Manage</a>
            </div>
        </div>
    </div>
</div>
@endsection