<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RtRw extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'rt_rws';

    protected $fillable = [
        'hamlet_id',
        'rt_number',
        'rw_number',
        'head_name',
    ];

    public function hamlet(): BelongsTo
    {
        return $this->belongsTo(Hamlet::class);
    }
}
