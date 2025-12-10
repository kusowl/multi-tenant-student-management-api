<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dob',
        'gender',
        'phone',
        'address',
        'grade',
        'school',
        'parent_name',
        'parent_phone',
    ];

    /**
     * A student profile belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Batches that Student has joined
     */
    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class);
    }
}
