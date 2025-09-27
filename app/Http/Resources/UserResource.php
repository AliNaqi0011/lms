<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->when($this->isCurrentUser($request), $this->email),
            'role' => $this->role,
            'phone' => $this->when($this->isCurrentUser($request), $this->phone),
            'is_active' => $this->when($this->isCurrentUser($request), $this->is_active),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function isCurrentUser(Request $request): bool
    {
        return $request->user() && $request->user()->id === $this->id;
    }
}