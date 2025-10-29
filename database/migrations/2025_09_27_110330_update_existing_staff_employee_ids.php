<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing staff members to have auto-generated employee IDs
        $staff = DB::table('staff')->whereNull('employee_id')->orWhere('employee_id', '')->get();
        
        foreach ($staff as $member) {
            $employeeId = 'SJINK' . str_pad($member->id, 4, '0', STR_PAD_LEFT);
            DB::table('staff')
                ->where('id', $member->id)
                ->update(['employee_id' => $employeeId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the SJINK prefix from employee IDs
        DB::table('staff')
            ->where('employee_id', 'LIKE', 'SJINK%')
            ->update(['employee_id' => null]);
    }
};