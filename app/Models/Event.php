<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected $fillable = [
        "name",
        "image_url",
        "city",
        "type",
        "date",
        "amount",
        "quota",
        "description"
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, EventRegister::class);
    }

    public function eventRegisters(): HasMany
    {
        return $this->hasMany(EventRegister::class);
    }
}
