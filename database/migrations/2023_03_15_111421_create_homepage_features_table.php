<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomepageFeaturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('homepage_features', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('desc')->nullable();
            $table->string('icon')->nullable();
            $table->string('pic')->nullable();
            $table->string('web_link')->nullable();
            $table->enum('feature_type',['PRODUCT','OFFER','FEATURE','CPANEL','ADDON','PROMISE','TESTIM','GLOBAL','SUCCESS'])->default('PRODUCT');//Include means extra tech spec
            $table->smallInteger('status')->default(1);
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
        Schema::dropIfExists('homepage_features');
    }
}