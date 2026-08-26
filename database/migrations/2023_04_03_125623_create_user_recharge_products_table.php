<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserRechargeProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_recharge_products', function (Blueprint $table) {
            $table->id();
            $table->string('order_ref_id');
            $table->string('plan_name');
            $table->string('product_name');
            $table->string('product_id');
            $table->string('plan_id')->nullable();
            $table->string('amount')->nullable();
            $table->string('years')->nullable();
            $table->date('expiry')->nullable();
            $table->enum('status',['ACTIVE','INACTIVE']);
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
        Schema::dropIfExists('user_recharge_products');
    }
}