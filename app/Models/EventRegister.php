<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegister extends Model
{
    /** @use HasFactory<\Database\Factories\EventRegisterFactory> */
    use HasFactory;

    protected $fillable = [
        "size",
        "coupon",
        "user_id",
        "event_id"
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
