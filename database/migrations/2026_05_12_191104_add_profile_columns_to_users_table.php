<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'service_areas')) {
                $table->json('service_areas')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('users', 'is_active_agent')) {
                $table->boolean('is_active_agent')->default(false)->after('service_areas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'is_active_agent')) {
                $table->dropColumn('is_active_agent');
            }

            if (Schema::hasColumn('users', 'service_areas')) {
                $table->dropColumn('service_areas');
            }

            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
        });
    }
};
