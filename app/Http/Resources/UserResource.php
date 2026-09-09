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
            'email' => $this->email,
            'phone' => $this->phone,
            // Replaces the old `role` relationship, dropped in the roles/warehouses
            // cleanup. API clients read this to decide whether to show admin UI.
            'is_admin' => (bool) $this->is_admin,
            'dob' => $this->dob?->format('Y-m-d'),
            'gender' => $this->gender,
            'avatar_url' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'email_verified' => $this->email_verified_at !== null,
            'last_login_at' => $this->last_login_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
