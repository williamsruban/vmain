<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrivateFeaturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('private_features', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('desc')->nullable();
            $table->string('icon')->nullable();
            $table->string('pic')->nullable();
            $table->enum('feature_type',['PRODUCT','FEATURE','CPANEL','ADDON','PROMISE','SUPPORT','TESTIM','SUCCESS'])->default('PRODUCT');//Include means extra tech spec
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
        Schema::dropIfExists('private_features');
    }
}