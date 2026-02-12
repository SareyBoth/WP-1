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
        // Check if column exists prevents duplicate column errors
        if (!Schema::hasColumn('departments', 'status')) {
            Schema::table('departments', function (Blueprint $table) {
                // Add status column with a default value
                $table->string('status')->default('active')->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('departments', 'status')) {
            Schema::table('departments', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
