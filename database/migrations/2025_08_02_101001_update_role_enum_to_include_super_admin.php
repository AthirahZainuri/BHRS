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
        // First, we need to drop the enum constraint and recreate it
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(255)");
        
        // Update the role column to allow the new values
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super admin', 'owner', 'admin', 'sales manager', 'operations manager') DEFAULT 'sales manager'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to the original enum values
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(255)");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'sales manager', 'operations manager') DEFAULT 'sales manager'");
    }
};
