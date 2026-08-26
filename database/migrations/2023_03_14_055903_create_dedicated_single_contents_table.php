<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDedicatedSingleContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dedicated_single_contents', function (Blueprint $table) {
            $table->id();
            $table->text('banner_desc');
            $table->string('price_title');
            $table->text('price_desc');  
            $table->string('adv_feature_title');
            $table->text('adv_feature_desc');
            $table->string('feature_title');
            $table->text('feature_desc');
            $table->string('why_vnet_title'); //use case
            $table->text('why_vnet_desc');
            $table->string('addon_title');//data section
            $table->text('addon_desc'); 
            $table->string('tech_spec_title');//control 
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
        Schema::dropIfExists('dedicated_single_contents');
    }
}