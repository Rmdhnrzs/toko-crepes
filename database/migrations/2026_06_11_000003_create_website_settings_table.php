<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();

            $table->string('brand_name')
                ->default('Dlia Crepes');

            $table->string('tagline')
                ->default('Crepes Renyah, Manis, dan Bikin Nagih');

            $table->text('description');

            $table->string('whatsapp_number', 30);

            $table->text('address');

            $table->string('operational_hours');

            $table->string('instagram_url')->nullable();

            $table->string('tiktok_url')->nullable();

            $table->string('facebook_url')->nullable();

            $table->longText('google_maps_embed')->nullable();

            $table->string('logo')->nullable();

            $table->string('banner_image')->nullable();

            $table->string('footer_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};