<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstituteProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image',
        'institute_name',
        'registration_number',
        'owner_name',
        'phone',
        'address',
        'established_year',
        'website',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
