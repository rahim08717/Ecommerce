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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Category Name
            $table->string('slug'); // URL friendly name (e.g., electronics-device)
            $table->longText('description'); // Detailed description
            $table->tinyInteger('status')->default(0); // 0=Visible, 1=Hidden
            $table->tinyInteger('popular')->default(0); // 0=Not Popular, 1=Popular
            $table->string('image')->nullable(); // Category Image

            // SEO Tags
            $table->string('meta_title');
            $table->string('meta_desc');
            $table->string('meta_keywords');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
