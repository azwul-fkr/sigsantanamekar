<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VillageFacility extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'facility_category_id',
        'facility_name',
        'description',
        'latitude',
        'longitude',
        'address',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public function facilityCategory(): BelongsTo
    {
        return $this->belongsTo(FacilityCategory::class);
    }
}
