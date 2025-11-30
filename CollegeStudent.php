<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeStudent extends Model
{
    protected $table = 'college_students'; 

    protected $fillable = [
        'first_name',
        'last_name',
        'hall_ticket_no',
        'department',
        'college',
        'graduation',
        'phone',
        'email',
    ];

    public $timestamps = false; 
}
