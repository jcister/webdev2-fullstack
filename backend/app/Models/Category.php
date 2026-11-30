<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Attributes permitted for mass assignment (Category::create($validated)).
     * Protects against malicious extra fields sent in API payloads.
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'color',
        'is_active',
    ];

    /**
     * Default attribute values matching the database migration defaults.
     */
    protected $attributes = [
        'type' => 'income',
        'color' => '#1769aa',
        'is_active' => true,
    ];

    /**
     * Cast database columns to native PHP types automatically.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * One Category can have many ledger Transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
