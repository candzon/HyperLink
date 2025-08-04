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
        Schema::table('links', function (Blueprint $table) {
            // Drop the existing unique constraint on name
            $table->dropUnique(['name']);

            // Add composite unique constraint for name + department_id
            $table->unique(['name', 'department_id'], 'links_name_department_unique');

            // Add composite unique constraint for url + department_id
            $table->unique(['url', 'department_id'], 'links_url_department_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            // Drop the composite unique constraints
            $table->dropUnique('links_name_department_unique');
            $table->dropUnique('links_url_department_unique');

            // Restore the original unique constraint on name
            $table->unique('name');
        });
    }
};
