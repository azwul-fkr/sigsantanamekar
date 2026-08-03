<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationGallery extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'tourism_destination_id',
        'image_path',
        'caption',
        'is_featured',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function tourismDestination(): BelongsTo
    {
        return $this->belongsTo(TourismDestination::class);
    }
}
