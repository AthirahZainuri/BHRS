<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'customer_name')) {
                $table->dropColumn('customer_name');
            }
            if (Schema::hasColumn('reservations', 'phone_number')) {
                $table->dropColumn('phone_number');
            }
            if (Schema::hasColumn('reservations', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('reservations', 'address')) {
                $table->dropColumn('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('customer_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
        });
    }
}; 