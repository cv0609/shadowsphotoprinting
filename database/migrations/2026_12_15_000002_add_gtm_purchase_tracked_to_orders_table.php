<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'gtm_purchase_tracked')) {
                $table->boolean('gtm_purchase_tracked')->default(false)->after('customer_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'gtm_purchase_tracked')) {
                $table->dropColumn('gtm_purchase_tracked');
            }
        });
    }
};
