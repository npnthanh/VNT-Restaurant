<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * location.slug only built URLs for the customer website's branch pages,
 * which no longer exist.
 *
 * down() re-adds the column through its original migration, which also
 * regenerates a slug for every existing location.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('location', 'slug')) {
            return;
        }

        Schema::table('location', function (Blueprint $table) {
            $table->dropUnique('location_slug_unique');
            $table->dropColumn('slug');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('location', 'slug')) {
            return;
        }

        $migration = require __DIR__ . '/2026_04_02_000002_add_slug_to_location_table.php';
        $migration->up();
    }
};
