<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Islamic LMS Admin</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Styles -->
    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-light: #d1fae5;
            --secondary: #f8fafc;
            --accent: #f59e0b;
            --dark: #0f172a;
            --light: #ffffff;
            --border: #e2e8f0;
            --text: #334155;
            --text-light: #64748b;
            --text-muted: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --sidebar-width: 280px;
            --topbar-height: 72px;
            --border-radius: 12px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--light);
            border-right: 1px solid var(--border);
            z-index: 1050;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            position: relative;
        }
        
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            text-decoration: none;
        }
        
        .brand-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            backdrop-filter: blur(10px);
        }
        
        .brand-text h4 {
            margin: 0;
            font-weight: 700;
            font-size: 16px;
            font-family: 'Amiri', serif;
        }
        
        .brand-text small {
            opacity: 0.9;
            font-size: 11px;
            font-weight: 500;
        }
        
        /* Navigation */
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .nav-section {
            margin-bottom: 1.5rem;
        }
        
        .nav-section-title {
            padding: 0 1rem 0.5rem;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }
        
        .nav-item {
            margin: 0 0.75rem 0.25rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 13px;
            position: relative;
        }
        
        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
            transform: translateX(2px);
        }
        
        .nav-link.active {
            background: var(--primary);
            color: white;
            box-shadow: var(--shadow);
        }
        
        .nav-link i {
            width: 18px;
            margin-right: 0.75rem;
            font-size: 14px;
            text-align: center;
        }
        
        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: white;
            font-size: 10px;
            padding: 0.125rem 0.375rem;
            border-radius: 6px;
            font-weight: 600;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        /* Topbar */
        .topbar {
            background: rgba(255, 255, 255, 0.95);
            height: var(--topbar-height);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1040;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
        }
        
        .page-title h1 {
            margin: 0;
            font-weight: 700;
            font-size: 24px;
            color: var(--dark);
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 12px;
            color: var(--text-light);
            margin-top: 0.25rem;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .search-container {
            position: relative;
            width: 280px;
        }
        
        .search-input {
            width: 100%;
            padding: 0.625rem 1rem 0.625rem 2.5rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--secondary);
            font-size: 13px;
            transition: all 0.2s;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 14px;
        }
        
        .topbar-btn {
            position: relative;
            background: var(--secondary);
            border: 1px solid var(--border);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }
        
        .topbar-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
        }
        
        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger);
            color: white;
            font-size: 9px;
            padding: 0.125rem 0.25rem;
            border-radius: 6px;
            min-width: 16px;
            text-align: center;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .user-menu:hover {
            background: var(--secondary);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .user-info h6 {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }
        
        .user-info small {
            font-size: 11px;
            color: var(--text-light);
        }
        
        /* Content Area */
        .content {
            padding: 1.5rem;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            overflow: hidden;
        }
        
        .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: var(--secondary);
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .search-container {
                display: none;
            }
            
            .topbar {
                padding: 0 1rem;
            }
        }
        
        /* Islamic Patterns */
        .islamic-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23059669' fill-opacity='0.05'%3E%3Cpath d='M30 30c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20zm0 0c0 11.046 8.954 20 20 20s20-8.954 20-20-8.954-20-20-20-20 8.954-20 20z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
    
    
    <!-- Custom Table Styles -->
    <style>
    /* Professional Data Tables */
    .data-table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border);
        overflow: hidden;
    }
    
    .table-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .table-header h3 {
        margin: 0 0 0.25rem 0;
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--dark);
    }
    
    .table-header p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--text-light);
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text);
        background: #f8fafc;
        border-bottom: 2px solid var(--border);
    }
    
    .data-table tbody td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .data-table tbody tr:hover {
        background: #f8fafc;
    }
    
    .date-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .date-cell i {
        width: 32px;
        height: 32px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    
    .count-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .count-badge.active { background: #d1fae5; color: #059669; }
    .count-badge.completed { background: #dbeafe; color: #2563eb; }
    .count-badge.pending { background: #fef3c7; color: #d97706; }
    .count-badge.cancelled { background: #fee2e2; color: #dc2626; }
    
    .growth-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .growth-badge.positive { background: #d1fae5; color: #059669; }
    .growth-badge.negative { background: #fee2e2; color: #dc2626; }
    
    .status-badge.active {
        background: #d1fae5;
        color: #059669;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .status-cell i {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    
    .status-cell.active i { background: #d1fae5; color: #059669; }
    .status-cell.completed i { background: #dbeafe; color: #2563eb; }
    .status-cell.pending i { background: #fef3c7; color: #d97706; }
    .status-cell.cancelled i { background: #fee2e2; color: #dc2626; }
    
    .percentage-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .progress-bar {
        width: 60px;
        height: 6px;
        background: #f1f5f9;
        border-radius: 3px;
        overflow: hidden;
    }
    
    .progress-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.3s ease;
    }
    
    .progress-fill.active { background: #059669; }
    .progress-fill.completed { background: #2563eb; }
    .progress-fill.pending { background: #d97706; }
    .progress-fill.cancelled { background: #dc2626; }
    
    .table-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        background: #f8fafc;
    }
    
    .footer-stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
    }
    
    .stat .label {
        display: block;
        font-size: 0.75rem;
        color: var(--text-light);
        margin-bottom: 0.25rem;
    }
    
    .stat .value {
        display: block;
        font-size: 1rem;
        font-weight: 700;
        color: var(--dark);
    }
    
    .stat .value.success { color: var(--success); }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header islamic-pattern">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <div class="brand-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <div class="brand-text">
                    <h4>Islamic LMS</h4>
                    <small>Admin Panel</small>
                </div>
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <div class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chart-line"></i>
                        <span>Analytics</span>
                    </a>
                </div>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Academic</div>
                <div class="nav-item">
                    <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span>Courses</span>
                        <span class="nav-badge">24</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Categories</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Instructors</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i>
                        <span>Students</span>
                        <span class="nav-badge">156</span>
                    </a>
                </div>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Management</div>
                <div class="nav-item">
                    <a href="{{ route('admin.enrollments.index') }}" class="nav-link {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}">
                        <i class="fas fa-user-plus"></i>
                        <span>Enrollments</span>
                        <span class="nav-badge">12</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i>
                        <span>Payments</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.certificates.index') }}" class="nav-link {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
                        <i class="fas fa-certificate"></i>
                        <span>Certificates</span>
                    </a>
                </div>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Content</div>
                <div class="nav-item">
                    <a href="{{ route('admin.website.index') }}" class="nav-link {{ request()->routeIs('admin.website.*') ? 'active' : '' }}">
                        <i class="fas fa-globe"></i>
                        <span>Website</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.blog.index') }}" class="nav-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                        <i class="fas fa-blog"></i>
                        <span>Blog</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                        <i class="fas fa-photo-video"></i>
                        <span>Media Library</span>
                    </a>
                </div>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">System</div>
                <div class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.logs.index') }}" class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                        <i class="fas fa-list-alt"></i>
                        <span>Activity Logs</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle d-md-none" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                    <div class="breadcrumb">
                        @yield('breadcrumb')
                    </div>
                </div>
            </div>
            
            <div class="topbar-right">
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Search courses, students...">
                    <i class="fas fa-search search-icon"></i>
                </div>
                
                <div class="topbar-btn" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </div>
                
                <div class="topbar-btn" title="Messages">
                    <i class="fas fa-envelope"></i>
                    <span class="notification-badge">7</span>
                </div>
                
                <div class="user-menu">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="user-info">
                        <h6>{{ Auth::user()->name }}</h6>
                        <small>Administrator</small>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 10px; color: var(--text-light);"></i>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>
    
    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>