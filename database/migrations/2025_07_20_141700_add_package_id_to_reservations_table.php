<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'package_id')) {
                $table->unsignedBigInteger('package_id')->nullable()->after('customer_id');
            }
            if (Schema::hasColumn('reservations', 'event_id')) {
                $table->dropColumn('event_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'package_id')) {
                $table->dropColumn('package_id');
            }
            // Optionally add event_id back if needed
        });
    }
}; 