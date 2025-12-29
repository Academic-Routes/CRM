<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'passport',
        'dob',
        'country',
        'other_country',
        'intake_year',
        'intake_month',
        'married_status',
        'desired_university',
        'desired_course',
        'lead_source',
        'other_lead_source',
        'last_qualification',
        'other_qualification',
        'score',
        'passed_year',
        'bachelor_type',
        'english_test_taken',
        'english_test_type',
        'other_english_test',
        'english_score',
        'photo'
    ];
}