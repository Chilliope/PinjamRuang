<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    protected $fillable = [
        'study_program',
        'code',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'study_program_id');
    }
}
