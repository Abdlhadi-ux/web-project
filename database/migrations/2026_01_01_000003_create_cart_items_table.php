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

            // Linked to a logged-in user (nullable for guest carts)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Guest identifier when user is not logged in
            $table->string('session_id', 100)->nullable()->index();

            // The product being added
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->unsignedSmallInteger('qty')->default(1);

            $table->timestamps();

            // A user/session can only have one row per product
            $table->unique(['user_id',   'product_id']);
            $table->unique(['session_id','product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
