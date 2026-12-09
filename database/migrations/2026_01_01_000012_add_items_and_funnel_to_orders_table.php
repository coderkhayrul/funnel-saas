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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('funnel_page_id')->nullable()->after('tenant_id')->constrained('funnel_pages')->nullOnDelete();
            $table->json('items')->nullable()->after('delivery_zone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('funnel_page_id');
            $table->dropColumn('items');
        });
    }
};
