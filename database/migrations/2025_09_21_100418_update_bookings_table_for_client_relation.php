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
    Schema::table('bookings', function (Blueprint $table) {
        // Add the new client_id column. It's nullable for now.
        $table->foreignId('client_id')->nullable()->after('service_id')->constrained()->onDelete('set null');

        // Remove the old, redundant columns
        $table->dropColumn(['client_name', 'client_phone']);
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        // Re-add the old columns if we need to rollback
        $table->string('client_name')->after('service_id');
        $table->string('client_phone')->nullable()->after('client_name');

        // Drop the foreign key and the column
        $table->dropForeign(['client_id']);
        $table->dropColumn('client_id');
    });
}
};
