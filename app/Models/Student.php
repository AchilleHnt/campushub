<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{

    public function cast()
    {
        return [
            'class_id' => 'integer'
        ];
    }
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'student_number',
        'level',
        'program',
        'profile_photo'
    ];

    public function user() : HasOne
    {
        return $this->hasOne(User::class);
    }

}

