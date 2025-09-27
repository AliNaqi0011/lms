<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        try {
            $currentMonth = Carbon::now()->startOfMonth();
            $lastMonth = Carbon::now()->subMonth()->startOfMonth();
            
            // Current stats
            $totalStudents = User::where('role', 'student')->count();
            $totalTeachers = User::where('role', 'teacher')->count();
            $totalCourses = Course::count();
            $totalEnrollments = Enrollment::count();
            $totalRevenue = Enrollment::sum('paid_amount') ?: 0;
            
            // Growth calculations
            $lastMonthStudents = User::where('role', 'student')->where('created_at', '<', $currentMonth)->count();
            $lastMonthEnrollments = Enrollment::where('created_at', '<', $currentMonth)->count();
            $lastMonthRevenue = Enrollment::where('created_at', '<', $currentMonth)->sum('paid_amount') ?: 0;
            
            $studentsGrowth = $lastMonthStudents > 0 ? round((($totalStudents - $lastMonthStudents) / $lastMonthStudents) * 100, 1) : 0;
            $enrollmentsGrowth = $lastMonthEnrollments > 0 ? round((($totalEnrollments - $lastMonthEnrollments) / $lastMonthEnrollments) * 100, 1) : 0;
            $revenueGrowth = $lastMonthRevenue > 0 ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;
            
            // Recent activity
            $recentEnrollments = Enrollment::with(['user:id,name,email', 'course:id,title'])
                ->latest()
                ->take(5)
                ->get();
                
            // Top courses by enrollment
            $topCourses = Course::withCount('enrollments')
                ->orderBy('enrollments_count', 'desc')
                ->take(5)
                ->get();
                
            // Monthly revenue chart data
            $monthlyRevenue = Enrollment::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(paid_amount) as revenue, COUNT(*) as enrollments')
                ->whereYear('created_at', date('Y'))
                ->groupBy('month', 'year')
                ->orderBy('month')
                ->get()
                ->map(function($item) {
                    return [
                        'month' => Carbon::create()->month($item->month)->format('M'),
                        'revenue' => (float) $item->revenue,
                        'enrollments' => $item->enrollments
                    ];
                });

            $stats = [
                'total_students' => $totalStudents,
                'total_teachers' => $totalTeachers,
                'total_courses' => $totalCourses,
                'total_enrollments' => $totalEnrollments,
                'total_revenue' => $totalRevenue,
                'students_growth' => $studentsGrowth,
                'enrollments_growth' => $enrollmentsGrowth,
                'revenue_growth' => $revenueGrowth,
                'recent_enrollments' => $recentEnrollments,
                'top_courses' => $topCourses,
                'monthly_revenue' => $monthlyRevenue
            ];

            return view('admin.reports.index', compact('stats'));
        } catch (\Exception $e) {
            \Log::error('Reports error: ' . $e->getMessage());
            return view('admin.reports.index', ['stats' => []]);
        }
    }

    public function enrollments(Request $request)
    {
        $query = Enrollment::with(['user:id,name,email', 'course:id,title']);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $enrollments = $query->latest()->paginate(20);
        
        return view('admin.reports.enrollments', compact('enrollments'));
    }

    public function teachers()
    {
        $teachers = User::where('role', 'teacher')
            ->withCount(['assignedStudents' => function($query) {
                $query->select(DB::raw('COUNT(DISTINCT student_id)'));
            }])
            ->get()
            ->map(function($teacher) {
                $assignedCount = DB::table('teacher_student_assignments')
                    ->where('teacher_id', $teacher->id)
                    ->distinct('student_id')
                    ->count();
                    
                $teacher->assigned_students_count = $assignedCount;
                return $teacher;
            });
            
        return view('admin.reports.teachers', compact('teachers'));
    }

    public function financial(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        $monthlyData = Enrollment::selectRaw('MONTH(created_at) as month, SUM(paid_amount) as revenue, COUNT(*) as enrollments')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');
            
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = [
                'month' => Carbon::create()->month($i)->format('M'),
                'revenue' => $monthlyData->get($i)->revenue ?? 0,
                'enrollments' => $monthlyData->get($i)->enrollments ?? 0
            ];
        }
        
        $totalRevenue = Enrollment::whereYear('created_at', $year)->sum('paid_amount');
        $totalEnrollments = Enrollment::whereYear('created_at', $year)->count();
        $avgRevenuePerEnrollment = $totalEnrollments > 0 ? $totalRevenue / $totalEnrollments : 0;

        return view('admin.reports.financial', compact('chartData', 'year', 'totalRevenue', 'totalEnrollments', 'avgRevenuePerEnrollment'));
    }
}