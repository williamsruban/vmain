<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResellerSingleContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reseller_single_contents', function (Blueprint $table) {
            $table->id();
            $table->text('banner_desc');
            $table->string('price_title');
            $table->text('price_desc');  
            $table->string('technical_title');
            $table->string('feature_title');
            $table->text('feature_desc');
            $table->string('why_vnet_title');
            $table->text('why_vnet_desc');
            $table->string('benefit_title');
            $table->text('benefit_desc');
            $table->string('support_title');
            $table->text('support_desc'); 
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
        Schema::dropIfExists('reseller_single_contents');
    }
}