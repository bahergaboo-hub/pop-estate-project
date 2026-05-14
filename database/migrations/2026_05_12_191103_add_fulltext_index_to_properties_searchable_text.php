<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('properties', function (Blueprint $table) {
                $table->fullText('searchable_text', 'properties_searchable_text_fulltext');
            });
        }
    }

    public function down(): void
    {
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropFullText('properties_searchable_text_fulltext');
            });
        }
    }
};
