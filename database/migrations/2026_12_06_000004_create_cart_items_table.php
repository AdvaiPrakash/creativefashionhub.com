<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('line_key', 64);
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('size', 32)->default('M');
            $table->unsignedInteger('quantity')->default(1);
            $table->boolean('is_customized')->default(false);
            $table->json('customization')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'line_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
