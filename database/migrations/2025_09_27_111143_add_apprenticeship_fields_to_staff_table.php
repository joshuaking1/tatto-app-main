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
        Schema::table('staff', function (Blueprint $table) {
            // Apprenticeship specific fields
            $table->string('hometown')->nullable()->after('address');
            $table->string('parent_guardian_name')->nullable()->after('hometown');
            $table->string('parent_guardian_phone')->nullable()->after('parent_guardian_name');
            $table->string('parent_guardian_address')->nullable()->after('parent_guardian_phone');
            $table->enum('education_level', ['primary', 'junior_high', 'senior_high', 'tertiary', 'other'])->nullable()->after('parent_guardian_address');
            $table->enum('apprenticeship_duration', ['1_week', '2_weeks', '1_month', '2_months', '3_months', '6_months', '1_year', '2_years', '3_years'])->nullable()->after('education_level');
            $table->json('apprenticeship_services')->nullable()->after('apprenticeship_duration'); // Array of services they want to learn
            $table->date('apprenticeship_start_date')->nullable()->after('apprenticeship_services');
            $table->date('apprenticeship_end_date')->nullable()->after('apprenticeship_start_date');
            $table->text('apprenticeship_goals')->nullable()->after('apprenticeship_end_date');
            $table->text('previous_experience')->nullable()->after('apprenticeship_goals');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn([
                'hometown',
                'parent_guardian_name',
                'parent_guardian_phone',
                'parent_guardian_address',
                'education_level',
                'apprenticeship_duration',
                'apprenticeship_services',
                'apprenticeship_start_date',
                'apprenticeship_end_date',
                'apprenticeship_goals',
                'previous_experience'
            ]);
        });
    }
};