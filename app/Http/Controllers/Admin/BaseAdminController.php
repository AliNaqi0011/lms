<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Support\Facades\View;

class BaseAdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware(function ($request, $next) {
            $notifications = $this->getRecentNotifications();
            View::share('notifications', $notifications);
            return $next($request);
        });
    }
    
    protected function getRecentNotifications()
    {
        $notifications = [];
        
        try {
            // Get recent enrollments for notifications
            $recentEnrollments = Enrollment::with(['user:id,name', 'course:id,title'])
                ->latest()
                ->take(3)
                ->get();
                
            foreach ($recentEnrollments as $enrollment) {
                $notifications[] = [
                    'title' => 'New Enrollment',
                    'message' => ($enrollment->user->name ?? 'Student') . ' enrolled in ' . ($enrollment->course->title ?? 'course'),
                    'icon' => 'fa-user-plus',
                    'time' => $enrollment->created_at->diffForHumans(),
                    'type' => 'enrollment'
                ];
            }
            
            // Get recent payments
            $recentPayments = Enrollment::with(['user:id,name', 'course:id,title'])
                ->where('paid_amount', '>', 0)
                ->latest()
                ->take(2)
                ->get();
                
            foreach ($recentPayments as $payment) {
                $notifications[] = [
                    'title' => 'Payment Received',
                    'message' => '$' . number_format($payment->paid_amount, 2) . ' from ' . ($payment->user->name ?? 'Student'),
                    'icon' => 'fa-dollar-sign',
                    'time' => $payment->created_at->diffForHumans(),
                    'type' => 'payment'
                ];
            }
            
            // Sort by most recent
            usort($notifications, function($a, $b) {
                return strcmp($b['time'], $a['time']);
            });
            
        } catch (\Exception $e) {
            \Log::error('Notifications error: ' . $e->getMessage());
        }
        
        return array_slice($notifications, 0, 5);
    }
}