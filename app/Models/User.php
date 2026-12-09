<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // One user can have multiple courses
    public function courses() //This tells Laravel that one user can have many courses. //$this refers to the current User object, which is John, whose ID is 5.
    {
        return $this->hasMany(Course::class); // hasmany is same as ::query but with "Where" condition , the whereConditions are automatically passed (primary_key and foreign_key), also the table name as Course Model = courses table so, it selects all the data with the condition and gives back . Course::query()->where('user_id', $this->id); //Laravel default table naming convention: Model class (singluar), databaseName is Plurar form , and CourseCategory = course_category // $this->hasMany(Course::class, 'user_id', 'id'); , this primary and foreign key is there by default in laravel
    }
}