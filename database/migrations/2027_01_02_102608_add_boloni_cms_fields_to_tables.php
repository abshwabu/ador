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
        Schema::table('settings', function (Blueprint $table) {
            // Multi-slide Homepage Hero (Slide 2 & Slide 3 alongside hero_image)
            $table->string('hero_image_2')->nullable()->after('hero_image');
            $table->string('hero_image_3')->nullable()->after('hero_image_2');

            // Homepage Section & Subpage Background Banners
            $table->string('solutions_bg_image')->nullable();
            $table->string('team_bg_image')->nullable();
            $table->string('network_bg_image')->nullable();
            $table->string('portfolio_heading')->nullable()->default('FEATURED PROJECTS');
            $table->string('portfolio_subtitle')->nullable()->default('Start Your Complete Home Solution Journey');
            $table->string('portfolio_bg_image')->nullable();
            $table->string('showroom_bg_image')->nullable();
            $table->string('products_heading')->nullable()->default('PRODUCTS');
            $table->string('products_subtitle')->nullable()->default('Everything your project needs, coordinated in one place.');
            $table->string('products_banner_image')->nullable();
            $table->string('process_banner_image')->nullable();
            $table->string('contact_banner_image')->nullable();

            // Footer CTA & Social Links
            $table->string('footer_cta_title')->nullable()->default('START YOUR WHOLE-HOME JOURNEY TODAY');
            $table->string('social_instagram')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_facebook')->nullable();
            $table->string('social_youtube')->nullable();
            $table->string('social_tiktok')->nullable();

            if (! Schema::hasColumn('settings', 'google_site_verification')) {
                $table->string('google_site_verification')->nullable();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->nullable()->after('title');
            $table->string('badge_label')->nullable()->after('number_label');
            $table->text('details')->nullable()->after('description');
            $table->boolean('featured')->default(false)->after('is_active');
        });

        Schema::table('process_steps', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = [
                'hero_image_2',
                'hero_image_3',
                'solutions_bg_image',
                'team_bg_image',
                'network_bg_image',
                'portfolio_heading',
                'portfolio_subtitle',
                'portfolio_bg_image',
                'showroom_bg_image',
                'products_heading',
                'products_subtitle',
                'products_banner_image',
                'process_banner_image',
                'contact_banner_image',
                'footer_cta_title',
                'social_instagram',
                'social_linkedin',
                'social_facebook',
                'social_youtube',
                'social_tiktok',
            ];

            if (Schema::hasColumn('settings', 'google_site_verification')) {
                $columns[] = 'google_site_verification';
            }

            $table->dropColumn($columns);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['category', 'badge_label', 'details', 'featured']);
        });

        Schema::table('process_steps', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
