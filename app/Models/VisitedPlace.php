<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class VisitedPlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'place_name',
        'latitude',
        'longitude',
        'external_place_id',
    ];

    public function trip(): belongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
