<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'employee_code',
        'email',
        'phone',
        'address',
        'department_name',
        'manager_name',
        'joining_date',
    ];
}
