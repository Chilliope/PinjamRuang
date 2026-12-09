<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'semester',
        'study_program_id',
        'name',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'class_id');
    }

    public function roomSchedules(): HasMany
    {
        return $this->hasMany(RoomSchedule::class, 'class_id');
    }
}
