<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'code',
        'code_number',
        'capacity',
        'mode',
        'status',
        'duration',
        'start_date',
        'end_date',
        'current_price',
        'price',
        'recorded_at',
    ];

    public function institute(): BelongsTo
    {
        return $this->belongsTo(InstituteProfile::class);
    }

    public function batchPrices(): HasMany
    {
        return $this->hasMany(BatchPrice::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(StudentProfile::class);
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(TeacherProfile::class);
    }
}
