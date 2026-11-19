<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // banners
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 190);
            $table->text('subtitle')->nullable();
            $table->foreignId('image_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->string('status', 30)->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'sort_order']);
            $table->index('starts_at');
            $table->index('ends_at');
        });

        // portfolios
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title', 190);
            $table->string('slug', 200)->unique();
            $table->string('client_label', 190)->nullable();
            $table->string('category', 100)->nullable();
            $table->text('summary')->nullable();
            $table->longText('challenge')->nullable();
            $table->longText('solution')->nullable();
            $table->json('features')->nullable();
            $table->json('technologies')->nullable();
            $table->string('project_url', 500)->nullable();
            $table->year('project_year')->nullable();
            $table->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->string('seo_title', 190)->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
        });

        // portfolio_images
        Schema::create('portfolio_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios')->restrictOnDelete();
            $table->foreignId('media_id')->constrained('media')->restrictOnDelete();
            $table->string('caption', 300)->nullable();
            $table->string('alt_text', 300)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['portfolio_id', 'media_id'], 'uq_portfolio_media');
            $table->index(['portfolio_id', 'sort_order']);
        });

        // testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_display_name', 150);
            $table->string('role', 120)->nullable();
            $table->string('company', 160)->nullable();
            $table->text('quote');
            $table->tinyInteger('rating')->unsigned()->nullable(); // 1-5
            $table->foreignId('image_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'sort_order']);
        });

        // faqs
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 300);
            $table->longText('answer');
            $table->string('category', 100)->nullable();
            $table->string('status', 30)->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('portfolio_images');
        Schema::dropIfExists('portfolios');
        Schema::dropIfExists('banners');
    }
};
