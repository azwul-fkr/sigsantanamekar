<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportLog extends Model
{
    use HasUuids;

    /**
     * Disable standard updated_at column, since we only have created_at.
     */
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'format',
        'period',
        'filters',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Relation to the User (Tourism Officer) who triggered the export.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
