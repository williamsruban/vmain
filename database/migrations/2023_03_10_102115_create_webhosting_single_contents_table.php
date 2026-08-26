<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebhostingSingleContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('webhosting_single_contents', function (Blueprint $table) {
            $table->id();
            $table->text('banner_desc');
            $table->string('price_title');
            $table->text('price_desc');
            $table->string('why_vnet_title');
            $table->text('why_vnet_desc');
            $table->string('feature_title');
            $table->text('feature_desc');
            $table->string('server_title');
            $table->text('server_desc');
            $table->string('tech_spec_title');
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
        Schema::dropIfExists('webhosting_single_contents');
    }
}