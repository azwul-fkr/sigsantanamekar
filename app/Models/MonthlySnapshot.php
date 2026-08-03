<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlySnapshot extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'snapshot_month',
        'total_visitors',
        'total_views',
        'top_destinations',
    ];

    protected function casts(): array
    {
        return [
            'total_visitors' => 'integer',
            'total_views' => 'integer',
            'top_destinations' => 'array',
        ];
    }
}
