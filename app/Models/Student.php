<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'student_management';
    
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_initial',
        'email',
        'gender',
        'birth_date',
        'course',
    ];
}