<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollments extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'progress', // optional, to track lesson completion %
    ];

    // Belongs to a user (student)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Belongs to a course
    public function course()
    {
        return $this->belongsTo(Courses::class);
    }
}
