<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class Memorabilia extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'path',
        'caption',
        'sort',
    ];

    public function trip(): belongsTo
    {
        return $this->belongsTo(Trip::class);
    }

}
