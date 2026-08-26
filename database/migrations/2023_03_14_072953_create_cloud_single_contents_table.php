<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCloudSingleContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cloud_single_contents', function (Blueprint $table) {
            $table->id();
            $table->text('banner_desc');

            $table->string('product_title');//PRODUCT
            $table->text('product_desc');  

            
            $table->string('price_title');//PRICE
            $table->text('price_desc');
                   
            $table->string('why_vnet_title');
            $table->text('why_vnet_desc');

            $table->string('feature_title');//FEATURE
            $table->text('feature_desc');

            $table->string('tech_spec_title');//CPANEL
           
            $table->string('addon_title');//ADDON
            $table->text('addon_desc'); 

            $table->string('extra_promise_title');//PROMISE
            $table->text('extra_promise_desc');
           
            $table->string('support_title');//SUPPORT
            $table->text('support_desc'); 

            $table->string('testimonial_title');//TESTIM
            $table->text('testimonial_desc'); 

            $table->string('success_title');//SUCCESS
            $table->text('success_desc'); 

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
        Schema::dropIfExists('cloud_single_contents');
    }
}