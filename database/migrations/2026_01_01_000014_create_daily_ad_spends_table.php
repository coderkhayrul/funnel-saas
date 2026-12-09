<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_ad_spends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->date('spend_date');
            $table->string('platform', 32);
            $table->decimal('usd_amount', 12, 2);
            $table->decimal('exchange_rate', 8, 2)->default(120.00);
            $table->decimal('bdt_amount', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'spend_date']);
            $table->index(['tenant_id', 'platform']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_ad_spends');
    }
};
