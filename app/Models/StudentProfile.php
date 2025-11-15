<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
