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
        // Migrate existing artists to staff table
        DB::statement("
            INSERT INTO staff (id, name, email, phone, bio, role, commission_rate, is_active, can_book_appointments, created_at, updated_at)
            SELECT id, name, email, phone, bio, 'artist', commission_rate, is_active, true, created_at, updated_at
            FROM artists
        ");

        // Update the bookings table to reference staff instead of artists
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'artist_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->unsignedBigInteger('staff_id')->nullable()->after('artist_id');
            });
            
            // Copy artist_id to staff_id
            DB::statement("UPDATE bookings SET staff_id = artist_id WHERE artist_id IS NOT NULL");
        }

        // Update portfolio_images table to reference staff instead of artists
        if (Schema::hasTable('portfolio_images') && Schema::hasColumn('portfolio_images', 'artist_id')) {
            Schema::table('portfolio_images', function (Blueprint $table) {
                $table->unsignedBigInteger('staff_id')->nullable()->after('artist_id');
            });
            
            // Copy artist_id to staff_id
            DB::statement("UPDATE portfolio_images SET staff_id = artist_id WHERE artist_id IS NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the staff table
        Schema::dropIfExists('staff');
        
        // Remove the new columns from related tables
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'staff_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('staff_id');
            });
        }
        
        if (Schema::hasTable('portfolio_images') && Schema::hasColumn('portfolio_images', 'staff_id')) {
            Schema::table('portfolio_images', function (Blueprint $table) {
                $table->dropColumn('staff_id');
            });
        }
    }
};