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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Category relationship (Foreign Key)
            $table->unsignedBigInteger('category_id');

            $table->string('name');
            $table->string('slug');
            $table->mediumText('small_description');
            $table->longText('description');
            $table->string('original_price');
            $table->string('selling_price');
            $table->string('image')->nullable();
            $table->string('qty');
            $table->string('tax');
            $table->tinyInteger('status')->default(0); // 0=Visible, 1=Hidden
            $table->tinyInteger('trending')->default(0); // 0=Not Trending, 1=Trending

            $table->mediumText('meta_title');
            $table->mediumText('meta_keywords');
            $table->mediumText('meta_description');

            $table->timestamps();

            // Setup Foreign Key: If a category is deleted, delete its products too (optional)
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
