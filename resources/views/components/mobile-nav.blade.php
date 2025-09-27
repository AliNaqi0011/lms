<!-- Mobile Bottom Navigation (for mobile devices) -->
<div class="d-md-none fixed-bottom bg-white border-top shadow-sm">
    <div class="row g-0 text-center">
        <div class="col">
            <a href="{{ route('dashboard') }}" class="d-block py-2 text-decoration-none {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-muted' }}">
                <i class="fas fa-home d-block"></i>
                <small>Home</small>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('admin.website.hero-sections') }}" class="d-block py-2 text-decoration-none {{ request()->routeIs('admin.website.*') ? 'text-primary' : 'text-muted' }}">
                <i class="fas fa-globe d-block"></i>
                <small>Website</small>
            </a>
        </div>
        <div class="col">
            <a href="#" class="d-block py-2 text-decoration-none text-muted">
                <i class="fas fa-book d-block"></i>
                <small>Courses</small>
            </a>
        </div>
        <div class="col">
            <a href="#" class="d-block py-2 text-decoration-none text-muted">
                <i class="fas fa-chart-bar d-block"></i>
                <small>Reports</small>
            </a>
        </div>
        <div class="col">
            <a href="#" class="d-block py-2 text-decoration-none text-muted" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <i class="fas fa-bars d-block"></i>
                <small>Menu</small>
            </a>
        </div>
    </div>
</div>

<!-- Mobile Menu Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="list-group list-group-flush">
            <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <div class="list-group-item">
                <strong><i class="fas fa-globe me-2"></i> Website Management</strong>
            </div>
            <a href="{{ route('admin.website.hero-sections') }}" class="list-group-item list-group-item-action ps-4">
                <i class="fas fa-image me-2"></i> Hero Sections
            </a>
            <a href="{{ route('admin.website.testimonials') }}" class="list-group-item list-group-item-action ps-4">
                <i class="fas fa-quote-left me-2"></i> Testimonials
            </a>
            <a href="{{ route('admin.website.events') }}" class="list-group-item list-group-item-action ps-4">
                <i class="fas fa-calendar me-2"></i> Events
            </a>
            <a href="{{ route('admin.website.blog-posts') }}" class="list-group-item list-group-item-action ps-4">
                <i class="fas fa-blog me-2"></i> Blog Posts
            </a>
        </div>
        
        <hr>
        
        <div class="d-flex align-items-center mb-3">
            <div class="flex-grow-1">
                <strong>{{ Auth::user()->name }}</strong>
                <div class="text-muted small">Administrator</div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
</div>

<style>
/* Add padding to body for mobile bottom nav */
@media (max-width: 767.98px) {
    body {
        padding-bottom: 70px;
    }
}
</style>