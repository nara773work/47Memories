<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'prefecture_id',
        'start_date',
        'end_date',
        'title',
        'diary',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function prefecture(): belongsTo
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

    public function visitedPlace(): HasMany
    {
        return $this->hasMany(VisitedPlace::class);
    }
}
