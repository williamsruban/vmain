<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
        
            $table->string('product_title');//PRODUCT
            $table->text('product_desc');  
                   
            $table->string('offer_title');
            $table->text('offer_desc');

            $table->string('backup_title');//FEATURE
            $table->text('backup_desc');

            $table->string('tech_spec_title');//CPANEL
           
            $table->string('addon_title');//ADDON
            $table->text('addon_desc'); 

            $table->string('extra_promise_title');//PROMISE
            $table->text('extra_promise_desc');
         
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
        Schema::dropIfExists('home_pages');
    }
}