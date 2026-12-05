<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('subcategory')->nullable();
            $table->string('subcategory_ml')->nullable();
            $table->string('name');
            $table->string('name_ml')->nullable();
            $table->string('slug')->unique();
            $table->string('brand')->default('Creative Fashion Hub');
            $table->string('brand_logo')->nullable();
            $table->enum('gender', ['men', 'women', 'unisex', 'kids'])->default('unisex');
            $table->string('garment_type')->default('top'); // top, shirt, jacket, dress, trousers, leggings, uniform
            $table->text('description')->nullable();
            $table->text('description_ml')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->string('price_display')->nullable();
            $table->string('discount_label')->nullable();
            $table->string('badge')->nullable();
            $table->string('badge_ml')->nullable();
            $table->string('image');
            $table->json('sizes')->nullable();
            $table->unsignedInteger('stock')->default(25);
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_customizable')->default(true);
            $table->decimal('customization_fee', 10, 2)->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedInteger('reviews_count')->default(1);
            $table->string('countdown_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
