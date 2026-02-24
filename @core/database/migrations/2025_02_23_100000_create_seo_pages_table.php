<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateSeoPagesTable extends Migration
{
    public function up()
    {
        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 64)->unique()->comment('e.g. default, home, services, contact');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_image')->nullable()->comment('Attachment ID or image path');
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        $now = now();
        DB::table('seo_pages')->insert([
            ['page_key' => 'default', 'meta_title' => 'Koh Samui Services', 'meta_description' => 'Professional home and villa maintenance in Koh Samui. Quality and reliability for property owners.', 'created_at' => $now, 'updated_at' => $now],
            ['page_key' => 'home', 'meta_title' => 'Home & Villa Maintenance | Koh Samui', 'meta_description' => 'Trusted professional service for home and villa maintenance in Koh Samui. Browse services and get a quote.', 'created_at' => $now, 'updated_at' => $now],
            ['page_key' => 'services', 'meta_title' => 'All Services | Koh Samui', 'meta_description' => 'Browse all home and villa maintenance services in Koh Samui. Filter by category.', 'created_at' => $now, 'updated_at' => $now],
            ['page_key' => 'contact', 'meta_title' => 'Contact Us | Koh Samui Services', 'meta_description' => 'Get in touch for inquiries or a free quote. Koh Samui, Thailand.', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('seo_pages');
    }
}
