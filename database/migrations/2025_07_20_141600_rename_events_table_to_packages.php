<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events')) {
            Schema::rename('events', 'packages');
        }
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'product_description_json')) {
                $table->json('product_description_json')->nullable()->after('notes');
            }
            if (Schema::hasColumn('packages', 'event_name')) {
                $table->renameColumn('event_name', 'package_name');
            }
            if (Schema::hasColumn('packages', 'event_type')) {
                $table->renameColumn('event_type', 'package_type');
            }
        });
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'event_id')) {
                $table->renameColumn('event_id', 'package_id');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('packages')) {
            Schema::rename('packages', 'events');
        }
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'package_name')) {
                $table->renameColumn('package_name', 'event_name');
            }
            if (Schema::hasColumn('events', 'package_type')) {
                $table->renameColumn('package_type', 'event_type');
            }
        });
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'package_id')) {
                $table->renameColumn('package_id', 'event_id');
            }
        });
    }
}; 