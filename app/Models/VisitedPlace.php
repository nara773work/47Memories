<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VisitedPlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'prefecture_id',
        'name',
        'latitude',
        'longitude',
        'code',
    ];

    public function prefecture(): BelongsTo
    {
        return $this->belongsTo(Prefecture::class);
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class)
            ->withTimestamps();
    }
}
