<?php

use App\Models\Services;
use App\Support\TygServicePages;
use Database\Seeders\TygSeoServicesSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('category')->nullable()->after('slug')->index();
        });

        // Backfill the packages that already exist so the service pages keep
        // listing them once they read packages by category.
        foreach ([
            Services::CATEGORY_SEO => TygSeoServicesSeeder::SLUGS,
            Services::CATEGORY_BRANDING => TygServicePages::BRANDING_SLUGS,
            Services::CATEGORY_DEVELOPMENT => TygServicePages::DEVELOPMENT_SLUGS,
        ] as $category => $slugs) {
            DB::table('services')->whereIn('slug', $slugs)->update(['category' => $category]);

            // The query above skips model events, so drop the cached rows that
            // were stored without the new column.
            foreach ($slugs as $slug) {
                Cache::forget("service_slug_{$slug}");
            }
        }

        Cache::forget('service_all');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
