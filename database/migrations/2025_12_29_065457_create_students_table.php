<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            
            // Basic Details
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->unique();
            $table->string('passport')->nullable();
            $table->date('dob')->nullable();
            $table->string('country')->nullable();
            $table->string('other_country')->nullable();
            $table->string('intake_year')->nullable();
            $table->string('intake_month')->nullable();
            $table->string('married_status')->nullable();
            $table->string('desired_university')->nullable();
            $table->string('desired_course')->nullable();
            $table->string('lead_source')->nullable();
            $table->string('other_lead_source')->nullable();
            
            // Educational Details
            $table->string('last_qualification')->nullable();
            $table->string('other_qualification')->nullable();
            $table->string('score')->nullable();
            $table->integer('passed_year')->nullable();
            $table->string('bachelor_type')->nullable();
            $table->string('english_test_taken')->default('No');
            $table->string('english_test_type')->nullable();
            $table->string('other_english_test')->nullable();
            $table->string('english_score')->nullable();
            
            // Photo Upload
            $table->string('photo')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};