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
                // Try to drop foreign key if it exists
                try {
                    $table->dropForeign(['customer_id']);
                } catch (\Exception $e) {
                    // Ignore if foreign key does not exist
                }
                $table->dropColumn('customer_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable();
            // Optionally re-add the foreign key if needed
            // $table->foreign('customer_id')->references('id')->on('customers');
        });
    }
};
