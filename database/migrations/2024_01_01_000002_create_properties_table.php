<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Basic info
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('description_en')->nullable();

            // Classification
            $table->enum('type', ['apartment', 'villa', 'duplex', 'penthouse', 'studio', 'townhouse'])->default('apartment');
            $table->enum('purpose', ['sale', 'rent'])->default('sale');
            $table->enum('status', ['available', 'sold', 'rented', 'reserved'])->default('available');

            // Pricing
            $table->decimal('price', 15, 2);
            $table->enum('price_type', ['total', 'monthly', 'yearly'])->default('total');

            // Dimensions
            $table->decimal('area', 8, 2); // m²
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->integer('floor')->nullable();
            $table->integer('total_floors')->nullable();

            // Condition
            $table->enum('finishing', ['super_lux', 'lux', 'semi_finished', 'core_shell'])->default('super_lux');
            $table->enum('furnished', ['furnished', 'semi_furnished', 'unfurnished'])->default('unfurnished');
            $table->integer('age_years')->default(0);

            // Amenities (booleans)
            $table->boolean('has_garden')->default(false);
            $table->boolean('has_roof')->default(false);
            $table->boolean('has_elevator')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_security')->default(false);
            $table->boolean('has_club_access')->default(false);
            $table->boolean('has_pool')->default(false);
            $table->boolean('has_gym')->default(false);
            $table->boolean('has_balcony')->default(false);
            $table->boolean('has_storage')->default(false);

            // Contact
            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_whatsapp')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Admin
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamp('featured_until')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['type', 'purpose', 'status']);
            $table->index(['price', 'area']);
            $table->index(['is_featured', 'is_active']);
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
