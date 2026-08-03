<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'slug',
        'village_name',
        'village_head',
        'village_head_photo',
        'address',
        'district',
        'regency',
        'province',
        'postal_code',
        'latitude',
        'longitude',
        'area_km2',
        'population',
        'description',
        'vision',
        'mission',
        'featured_image',
        'status',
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
            'area_km2' => 'decimal:2',
            'population' => 'integer',
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'mission' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hamlets(): HasMany
    {
        return $this->hasMany(Hamlet::class);
    }
}
