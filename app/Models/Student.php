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
        'referral_by',
        'agency_name',
        'last_qualification',
        'other_qualification',
        'score',
        'passed_year',
        'bachelor_type',
        'target_qualification',
        'english_test_taken',
        'english_test_type',
        'other_english_test',
        'english_test',
        'english_score',
        'status',
        'photo'
    ];
}