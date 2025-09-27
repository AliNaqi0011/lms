<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\BlogPost;
use App\Services\ErrorHandlingService;

class BulkOperationsController extends Controller
{
    public function bulkDelete(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:hero_sections,testimonials,events,blog_posts',
                'ids' => 'required|array|min:1',
                'ids.*' => 'integer'
            ]);

            $count = $this->performBulkDelete($request->type, $request->ids);
            
            ErrorHandlingService::logAdminAction('bulk_delete', [
                'type' => $request->type,
                'count' => $count,
                'ids' => $request->ids
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$count} items deleted successfully"
            ]);
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'bulk_delete');
            return response()->json($error, 422);
        }
    }

    public function bulkToggleStatus(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:hero_sections,testimonials,events,blog_posts',
                'ids' => 'required|array|min:1',
                'ids.*' => 'integer',
                'status' => 'required|boolean'
            ]);

            $count = $this->performBulkStatusToggle($request->type, $request->ids, $request->status);
            
            ErrorHandlingService::logAdminAction('bulk_status_toggle', [
                'type' => $request->type,
                'count' => $count,
                'status' => $request->status
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$count} items updated successfully"
            ]);
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'bulk_status_toggle');
            return response()->json($error, 422);
        }
    }

    private function performBulkDelete(string $type, array $ids): int
    {
        return match($type) {
            'hero_sections' => HeroSection::whereIn('id', $ids)->delete(),
            'testimonials' => Testimonial::whereIn('id', $ids)->delete(),
            'events' => Event::whereIn('id', $ids)->delete(),
            'blog_posts' => BlogPost::whereIn('id', $ids)->delete(),
        };
    }

    private function performBulkStatusToggle(string $type, array $ids, bool $status): int
    {
        return match($type) {
            'hero_sections' => HeroSection::whereIn('id', $ids)->update(['is_active' => $status]),
            'testimonials' => Testimonial::whereIn('id', $ids)->update(['is_active' => $status]),
            'blog_posts' => BlogPost::whereIn('id', $ids)->update(['status' => $status ? 'published' : 'draft']),
            default => 0
        };
    }
}