<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_detels', function (Blueprint $table) {
            $table->id();
            $table->integer("quantity"); // أصلحت كمان الاسم (كان quntity)
            $table->integer("price"); // أصلحت كمان الاسم (كان quntity)

            // العمود + الـ foreign key مع بعض
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_detels');
    }
};
