<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'teacher_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relationship: One course has many lessons
    public function lessons()
    {
        return $this->hasMany(Lessons::class, 'course_id');
    }


    // Many students enroll in course
    public function enrollments()
    {
        return $this->hasMany(Enrollments::class);
    }
}
