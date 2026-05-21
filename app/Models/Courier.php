<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Courier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'phone',
        'email',
        'level',
        'is_active',
        'address',
        'registered_at',
    ];

    protected $casts = [
        'level' => 'integer',
        'is_active' => 'boolean',
        'registered_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Courier $courier) {
            if (! $courier->registered_at) {
                $courier->registered_at = now();
            }
        });
    }

    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable')
            ->where('collection', 'primary');
    }
}
