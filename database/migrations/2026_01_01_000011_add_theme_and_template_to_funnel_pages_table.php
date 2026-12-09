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
        Schema::table('funnel_pages', function (Blueprint $table) {
            $table->foreignId('funnel_template_id')->nullable()->after('product_id')->constrained('funnel_templates')->nullOnDelete();
            $table->json('theme_colors')->nullable()->after('bundle_offers');
            $table->boolean('is_digital')->default(false)->after('theme_colors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funnel_pages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('funnel_template_id');
            $table->dropColumn(['theme_colors', 'is_digital']);
        });
    }
};
