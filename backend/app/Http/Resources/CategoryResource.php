<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Defines the official JSON contract returned to React for a Category.
 * Keeps frontend payloads consistent even if internal DB columns evolve.
 */
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'color' => $this->color,
            'is_active' => (bool) $this->is_active,
            'transactions_count' => isset($this->transactions_count) ? (int) $this->transactions_count : 0,
            'transactions_total' => isset($this->transactions_sum_amount) ? (float) $this->transactions_sum_amount : 0.0,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
