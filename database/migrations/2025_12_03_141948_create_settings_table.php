<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('website_name')->nullable();
        $table->string('website_logo')->nullable(); // Logo
        $table->string('website_favicon')->nullable(); // Favicon
        $table->text('description')->nullable();

        // Contact Info
        $table->string('email')->nullable();
        $table->string('phone1')->nullable();
        $table->string('address')->nullable();

        // Social Links
        $table->string('facebook')->nullable();
        $table->string('twitter')->nullable();
        $table->string('instagram')->nullable();
        $table->string('youtube')->nullable();

        // Sliders (Simple version)
        $table->string('slider1')->nullable();
        $table->string('slider2')->nullable();
        $table->string('slider3')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
