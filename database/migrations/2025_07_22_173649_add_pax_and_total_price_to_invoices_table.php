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
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'customer_id')) {
                $table->dropForeign(['customer_id']);
                $table->dropColumn('customer_id');
            }
            if (!Schema::hasColumn('invoices', 'pax')) {
                $table->integer('pax')->nullable();
            }
            if (!Schema::hasColumn('invoices', 'total_price')) {
                $table->decimal('total_price', 10, 2)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'pax')) {
                $table->dropColumn('pax');
            }
            if (Schema::hasColumn('invoices', 'total_price')) {
                $table->dropColumn('total_price');
            }
            if (Schema::hasColumn('invoices', 'customer_id')) {
                $table->unsignedBigInteger('customer_id')->nullable(); // for rollback
            }
        });
    }
};
