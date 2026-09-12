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
        Schema::table('properties', function (Blueprint $table) {
            $table->string('locality')->nullable()->after('city');
            $table->string('landmark')->nullable()->after('locality');
            $table->string('property_type')->default('Residential')->after('category');
            $table->string('status')->default('available')->after('type');
            $table->decimal('price', 15, 2)->nullable()->after('floors');
            $table->decimal('rent_price', 12, 2)->nullable()->after('price');
            $table->decimal('area', 8, 2)->nullable()->after('rent_price');
            $table->string('area_unit')->default('Marla')->after('area');
            $table->integer('bedrooms')->nullable()->after('area_unit');
            $table->integer('bathrooms')->nullable()->after('bedrooms');
            $table->integer('kitchens')->default(1)->after('bathrooms');
            $table->boolean('drawing_room')->default(false)->after('kitchens');
            $table->boolean('dining_room')->default(false)->after('drawing_room');
            $table->boolean('garage')->default(false)->after('dining_room');
            $table->boolean('lawn')->default(false)->after('garage');
            $table->boolean('balcony')->default(false)->after('lawn');
            $table->boolean('servant_quarter')->default(false)->after('balcony');
            $table->json('gallery_images')->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'locality',
                'landmark',
                'property_type',
                'status',
                'price',
                'rent_price',
                'area',
                'area_unit',
                'bedrooms',
                'bathrooms',
                'kitchens',
                'drawing_room',
                'dining_room',
                'garage',
                'lawn',
                'balcony',
                'servant_quarter',
                'gallery_images',
            ]);
        });
    }
};
