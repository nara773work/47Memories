<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class TripTodo extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'body',
        'done',
    ];

    protected $casts = [
        'done' => 'boolean',
    ];

    public function trip(): belongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
