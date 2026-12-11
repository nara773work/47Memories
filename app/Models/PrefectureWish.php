<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class PrefectureWish extends Model
{
    use HasFactory;

    protected $fillable = [
        'prefecture_id',
        'body',
        'isdone',
    ];

    protected $casts = [
        'isdone' => 'boolean',
    ];

    public function prefecture(): belongsTo
    {
        return $this->belongsTo(Prefecture::class);
    }
}
