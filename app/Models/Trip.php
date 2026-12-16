<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'prefecture_id',
        'start_date',
        'end_date',
        'steps',
        'title',
        'diary',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function prefecture(): BelongsTo
    {
        return $this->belongsTo(Prefecture::class);
    }

    public function memorabilia(): HasMany
    {
        return $this->hasMany(Memorabilia::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function tripTodos(): HasMany
    {
        return $this->hasMany(TripTodo::class);
    }

    public function visitedPlaces(): BelongsToMany
    {
        return $this->belongsToMany(VisitedPlace::class)
            ->withTimestamps();
    }
}
