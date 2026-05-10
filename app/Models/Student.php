<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [

        'lrn',
        'last_name',
        'first_name',
        'middle_name',
        'grade',
        'section',
        'adviser',
        'photo',
        'qr_code'

    ];
}