<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room',
        'building_id',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function roomRequests(): HasMany
    {
        return $this->hasMany(RoomRequest::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(RoomSchedule::class);
    }
}