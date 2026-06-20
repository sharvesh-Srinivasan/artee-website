<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // blog, products, categories
            $table->string('public_url')->unique(); // /blogs (what users see)
            $table->string('component_path'); // blog-list (Next.js folder)
            $table->enum('route_type', ['static', 'dynamic', 'listing'])->default('static');
            $table->boolean('include_in_sitemap')->default(true);
            $table->decimal('sitemap_priority', 2, 1)->default(0.8); // 0.0 to 1.0
            $table->enum('sitemap_changefreq', ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'])->default('weekly');
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->json('meta')->nullable(); // SEO meta data
            $table->timestamps();
            
            $table->index('public_url');
            $table->index('is_active');
        });
        
        // Track URL changes for 301 redirects
        Schema::create('route_redirects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->string('old_url');
            $table->string('new_url');
            $table->integer('status_code')->default(301);
            $table->integer('hit_count')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->timestamps();
            
            $table->index('old_url');
        });
    }

    public function down()
    {
        Schema::dropIfExists('route_redirects');
        Schema::dropIfExists('routes');
    }
};