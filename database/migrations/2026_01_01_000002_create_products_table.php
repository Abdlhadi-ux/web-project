<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('model_name', 100)->unique();
            $table->unsignedTinyInteger('category_id')->default(1);
            $table->string('cpu', 100);
            $table->string('gpu', 100);
            $table->string('ram', 60)->nullable();
            $table->string('storage', 100)->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->string('image_url', 500)->nullable();
            $table->unsignedSmallInteger('stock_quantity')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index('category_id');
            $table->index('price');
            $table->index('is_featured');

            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
