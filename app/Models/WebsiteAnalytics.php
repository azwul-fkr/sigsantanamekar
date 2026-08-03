<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteAnalytics extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'page_url',
        'ip_address',
        'user_agent',
        'session_id',
        'view_date',
        'tourism_destination_id',
    ];

    protected function casts(): array
    {
        return [
            'view_date' => 'date',
        ];
    }

    public function tourismDestination(): BelongsTo
    {
        return $this->belongsTo(TourismDestination::class);
    }
}
