<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add to packages
        if (!Schema::hasColumn('packages', 'product_description_json')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->json('product_description_json')->nullable()->after('notes');
            });
        }
        // Remove from invoices
        if (Schema::hasColumn('invoices', 'product_description_json')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('product_description_json');
            });
        }
    }

    public function down(): void
    {
        // Remove from packages
        if (Schema::hasColumn('packages', 'product_description_json')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->dropColumn('product_description_json');
            });
        }
        // Add back to invoices
        if (!Schema::hasColumn('invoices', 'product_description_json')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->json('product_description_json')->nullable();
            });
        }
    }
}; 