<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prefecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function prefectureWishes(): HasMany
    {
        return $this->hasMany(PrefectureWish::class);
    }

    public function visitedPlaces(): HasMany
    {
        return $this->hasMany(VisitedPlace::class);
    }
}
