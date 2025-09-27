<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ErrorHandlingService;

class LogAdminActions
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Log admin actions for POST, PUT, PATCH, DELETE requests
        if (auth()->check() && 
            auth()->user()->isAdmin() && 
            in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            
            $action = $this->getActionName($request);
            
            ErrorHandlingService::logAdminAction($action, [
                'route' => $request->route()?->getName(),
                'method' => $request->method(),
                'url' => $request->url(),
                'parameters' => $request->route()?->parameters(),
                'status_code' => $response->getStatusCode()
            ]);
        }
        
        return $response;
    }
    
    private function getActionName(Request $request): string
    {
        $route = $request->route()?->getName() ?? '';
        $method = strtolower($request->method());
        
        if (str_contains($route, 'hero-sections')) {
            return "hero_section_{$method}";
        }
        
        if (str_contains($route, 'testimonials')) {
            return "testimonial_{$method}";
        }
        
        if (str_contains($route, 'events')) {
            return "event_{$method}";
        }
        
        if (str_contains($route, 'blog-posts')) {
            return "blog_post_{$method}";
        }
        
        return "admin_action_{$method}";
    }
}