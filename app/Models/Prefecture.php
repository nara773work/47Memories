<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Prefecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function trips(): hasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function prefectureWishes(): hasMany
    {
        return $this->hasMany(PrefectureWish::class);
    }
}
