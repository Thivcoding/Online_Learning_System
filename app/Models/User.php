<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

use App\Models\Courses;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];


    // ទំនាក់ទំនងនេះគឺសម្រាប់ "teacher's courses" (hasMany)
    public function courses()
    {
        return $this->hasMany(Courses::class, 'teacher_id');
    }

    // សម្រាប់ student enrolled courses (pivot table) អ្នកអាចបន្ថែម
    public function enrolledCourses()
    {
        return $this->belongsToMany(Courses::class, 'course_user', 'user_id', 'course_id');
    }


    //  បន្ថែម function ទាំងពីរនេះសម្រាប់ JWTAuth
    public function getJWTIdentifier()
    {
        return $this->getKey(); // normally user id
    }

    public function getJWTCustomClaims()
    {
        return []; // អាចបន្ថែម claims បន្ថែម ប៉ុន្តែទទេក៏បាន
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

}
