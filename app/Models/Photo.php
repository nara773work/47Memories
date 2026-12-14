<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'path',
        'caption',
        'sort',
        'photo_category_id',
        'index',
    ];

    public function trip(): belongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function photoCategory(): belongsTo
    {
        return $this->belongsTo(PhotoCategory::class);
    }
}
