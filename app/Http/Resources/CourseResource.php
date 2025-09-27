<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->short_description ?? substr(strip_tags($this->description), 0, 150) . '...',
            'full_description' => $this->when($request->routeIs('api.courses.show'), $this->description),
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'price' => $this->price,
            'formatted_price' => '$' . number_format($this->price, 2),
            'duration_hours' => $this->duration_hours,
            'level' => $this->level,
            'status' => $this->status,
            'max_students' => $this->max_students,
            'enrolled_count' => $this->enrollments_count ?? $this->enrollments()->count(),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'instructor' => new UserResource($this->whenLoaded('instructor')),
            'lessons_count' => $this->lessons_count ?? $this->lessons()->count(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}