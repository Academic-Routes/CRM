<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'target_qualification')) {
                $table->string('target_qualification')->nullable();
            }
            if (!Schema::hasColumn('students', 'english_test')) {
                $table->string('english_test')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'referral_by',
                'agency_name', 
                'target_qualification',
                'english_test',
                'other_english_test'
            ]);
        });
    }
};
