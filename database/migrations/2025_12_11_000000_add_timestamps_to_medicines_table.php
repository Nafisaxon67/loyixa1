<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add missing timestamp columns to medicines table.
     */
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // Add created_at and updated_at if they are missing.
            if (! Schema::hasColumn('medicines', 'created_at')) {
                $table->timestamp('created_at')->nullable()->after('description');
            }
            if (! Schema::hasColumn('medicines', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });
    }

    /**
     * Drop timestamp columns if they were added by this migration.
     */
    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            if (Schema::hasColumn('medicines', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
            if (Schema::hasColumn('medicines', 'created_at')) {
                $table->dropColumn('created_at');
            }
        });
    }
};

