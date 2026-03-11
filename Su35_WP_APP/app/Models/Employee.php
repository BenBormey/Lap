<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'full_name',
        'gender',
        'dob',
        'national_id',
        'email',
        'phone_number',
        'address',
        'hire_date',
        'department_id',
        'position_id',
        'employee_type',
        'status',
        'profile_photo'
    ];
}