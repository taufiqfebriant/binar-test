<?php

namespace App\Http\Resources;

use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        $authUser = $request->user();

        $canEdit = match ($authUser?->role) {
            UserRole::ADMINISTRATOR->value => true,
            UserRole::MANAGER->value => $this->role === UserRole::USER->value,
            UserRole::USER->value => $this->id === $authUser->id,
            default => false,
        };

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'active' => $this->active,
            'can_edit' => $canEdit,
            'orders_count' => $this->whenCounted('orders', $this->orders_count),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
