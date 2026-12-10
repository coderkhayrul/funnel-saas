<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funnel_templates', function (Blueprint $table): void {
            if (! Schema::hasColumn('funnel_templates', 'thumbnail_url')) {
                $table->string('thumbnail_url')->nullable()->after('preview_image');
            }
            if (! Schema::hasColumn('funnel_templates', 'preview_image_url')) {
                $table->string('preview_image_url')->nullable()->after('thumbnail_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('funnel_templates', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                Schema::hasColumn('funnel_templates', 'thumbnail_url') ? 'thumbnail_url' : null,
                Schema::hasColumn('funnel_templates', 'preview_image_url') ? 'preview_image_url' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
