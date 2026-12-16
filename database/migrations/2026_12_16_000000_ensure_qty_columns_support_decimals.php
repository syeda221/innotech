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
        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                if (Schema::hasColumn('purchase_items', 'qty')) {
                    $table->decimal('qty', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('purchase_items', 'boxes_qty')) {
                    $table->decimal('boxes_qty', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('purchase_items', 'loose_qty')) {
                    $table->decimal('loose_qty', 15, 4)->default(0)->change();
                }
            });
        }

        if (Schema::hasTable('sale_items')) {
            Schema::table('sale_items', function (Blueprint $table) {
                if (Schema::hasColumn('sale_items', 'qty')) {
                    $table->decimal('qty', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('sale_items', 'total_pieces')) {
                    $table->decimal('total_pieces', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('sale_items', 'loose_pieces')) {
                    $table->decimal('loose_pieces', 15, 4)->default(0)->change();
                }
            });
        }

        if (Schema::hasTable('warehouse_stocks')) {
            Schema::table('warehouse_stocks', function (Blueprint $table) {
                if (Schema::hasColumn('warehouse_stocks', 'quantity')) {
                    $table->decimal('quantity', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('warehouse_stocks', 'total_pieces')) {
                    $table->decimal('total_pieces', 15, 4)->default(0)->change();
                }
            });
        }

        if (Schema::hasTable('purchase_return_items')) {
            Schema::table('purchase_return_items', function (Blueprint $table) {
                if (Schema::hasColumn('purchase_return_items', 'qty')) {
                    $table->decimal('qty', 15, 4)->default(0)->change();
                }
            });
        }

        if (Schema::hasTable('sale_return_items')) {
            Schema::table('sale_return_items', function (Blueprint $table) {
                if (Schema::hasColumn('sale_return_items', 'qty')) {
                    $table->decimal('qty', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('sale_return_items', 'boxes')) {
                    $table->decimal('boxes', 15, 4)->default(0)->change();
                }
                if (Schema::hasColumn('sale_return_items', 'loose_pieces')) {
                    $table->decimal('loose_pieces', 15, 4)->default(0)->change();
                }
            });
        }

        if (Schema::hasTable('product_batches')) {
            Schema::table('product_batches', function (Blueprint $table) {
                if (Schema::hasColumn('product_batches', 'qty')) {
                    $table->decimal('qty', 15, 4)->default(0)->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep decimal(15,4) precision safe on rollback
    }
};
