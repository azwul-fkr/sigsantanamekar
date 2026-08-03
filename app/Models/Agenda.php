<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'event_name',
        'location',
        'event_date',
        'event_time',
        'description',
        'poster_path',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
