<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lessons extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'course_id',
        'image'
    ];

    // Relationship: Lesson មួយ បញ្ចូលក្នុង Course មួយ
    public function course()
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }
}
