<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\OperationalStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourismDestination extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'slug',
        'destination_name',
        'short_description',
        'description',
        'featured_image',
        'category',
        'hamlet_id',
        'status',
        'operational_status',
        'latitude',
        'longitude',
        'address',
        'opening_hours',
        'ticket_price',
        'capacity_limit',
        'facilities',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'ticket_price' => 'decimal:2',
            'capacity_limit' => 'integer',
            'facilities' => 'array',
            'status' => ContentStatus::class,
            'operational_status' => OperationalStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hamletRelation(): BelongsTo
    {
        return $this->belongsTo(Hamlet::class, 'hamlet_id');
    }

    /**
     * Get the category of the destination.
     */
    public function getCategoryAttribute(): string
    {
        return $this->attributes['category'] ?? 'Wisata Alam';
    }

    /**
     * Get the hamlet of the destination.
     */
    public function getHamletAttribute(): string
    {
        return $this->hamletRelation?->hamlet_name ?? 'Dusun Santana';
    }

    public function destinationGalleries(): HasMany
    {
        return $this->hasMany(DestinationGallery::class);
    }
    
    // public function visitorRegistrations(): HasMany
    // {
    //     return $this->hasMany(VisitorRegistration::class);
    // }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }
}
