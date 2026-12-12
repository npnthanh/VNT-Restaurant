<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Drops the tables that only served the customer website and its admin
 * (news, contact inbox, branch detail pages, website settings), now that
 * the project is CRM-only.
 *
 * down() recreates the empty tables from their original migrations; the
 * data itself is not restored. `contact` is not recreated: its original
 * migration builds a differently named `contacts` table, and the real
 * table (with its code trigger) only existed in the SQL dump.
 */
return new class extends Migration
{
    /** Children before parents, for the foreign keys. */
    private array $tables = [
        'location_detail_sections',
        'location_details',
        'news',
        'contact',
        'website_settings',
    ];

    /** Original create migrations, in creation order, used by down(). */
    private array $createMigrations = [
        '2026_04_01_000001_create_news_table.php',
        '2026_04_02_000003_create_location_details_table.php',
        '2026_04_02_000004_create_location_detail_sections_table.php',
        '2026_10_12_000000_create_website_settings_table.php',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        foreach ($this->createMigrations as $file) {
            $migration = require __DIR__ . '/' . $file;
            $migration->up();
        }
    }
};
