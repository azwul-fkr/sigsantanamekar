<?php

namespace App\Models;

use App\Enums\VisitorRegistrationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VisitorRegistration extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'tourism_destination_id',
        'registration_no',
        'visitor_name',
        'visitor_phone',
        'visitor_email',
        'gender',
        'origin',
        'notes',
        'number_of_people',
        'visit_date',
        'status',
        'qr_code',
    ];

    protected function casts(): array
    {
        return [
            'status' => VisitorRegistrationStatus::class,
            'visit_date' => 'date',
            'number_of_people' => 'integer',
        ];
    }

    public function tourismDestination(): BelongsTo
    {
        return $this->belongsTo(TourismDestination::class);
    }

    public function visitorValidation(): HasOne
    {
        return $this->hasOne(VisitorValidation::class);
    }
}
