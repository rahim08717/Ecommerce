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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('user_id');
        $table->string('fname'); // First Name
        $table->string('lname'); // Last Name
        $table->string('email');
        $table->string('phone');
        $table->string('address1');
        $table->string('address2')->nullable();
        $table->string('city');
        $table->string('state');
        $table->string('country');
        $table->string('pincode');
        $table->string('total_price');
        $table->tinyInteger('status')->default(0); // 0=Pending, 1=Completed, 2=Shipped, 3=Cancelled
        $table->string('message')->nullable();
        $table->string('tracking_no'); // Invoice Number
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
