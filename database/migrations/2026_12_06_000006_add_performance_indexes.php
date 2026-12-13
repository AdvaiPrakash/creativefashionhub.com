<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['parent_id', 'sort_order'], 'categories_parent_sort_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['category_id', 'in_stock'], 'products_cat_stock_idx');
            $table->index('is_best_seller', 'products_best_seller_idx');
            $table->index('is_featured', 'products_featured_idx');
            $table->index('gender', 'products_gender_idx');
            $table->index('price', 'products_price_idx');
            $table->index('brand', 'products_brand_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'orders_user_created_idx');
            $table->index('customer_email', 'orders_email_idx');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_parent_sort_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_cat_stock_idx');
            $table->dropIndex('products_best_seller_idx');
            $table->dropIndex('products_featured_idx');
            $table->dropIndex('products_gender_idx');
            $table->dropIndex('products_price_idx');
            $table->dropIndex('products_brand_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_created_idx');
            $table->dropIndex('orders_email_idx');
        });
    }
};
