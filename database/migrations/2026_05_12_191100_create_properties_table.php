<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('submitted_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->string('property_type')->index();
            $table->string('status')->default('pending')->index();
            $table->decimal('price', 12, 2)->index();
            $table->unsignedInteger('bedrooms')->nullable();
            $table->decimal('bathrooms', 3, 1)->nullable();
            $table->unsignedInteger('area_sqft')->nullable()->index();
            $table->string('address');
            $table->string('city')->nullable()->index();
            $table->string('state')->nullable()->index();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();
            $table->decimal('latitude', 10, 8)->nullable()->index();
            $table->decimal('longitude', 11, 8)->nullable()->index();
            $table->json('amenities')->nullable();
            $table->string('virtual_tour_url')->nullable();
            $table->string('floor_plan_url')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->timestamp('listed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_note')->nullable();
            $table->longText('searchable_text')->nullable();
            $table->timestamp('search_indexed_at')->nullable();
            $table->timestamps();

            $table->index(['latitude', 'longitude'], 'properties_lat_lng_index');
            $table->index(['status', 'featured', 'approved_at'], 'properties_status_featured_approved_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
