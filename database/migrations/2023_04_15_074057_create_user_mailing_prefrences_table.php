<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserMailingPrefrencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_mailing_prefrences', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->enum('general_mail',['on','off'])->defualt('on');
            $table->enum('invoice_mail',['on','off'])->defualt('on');
            $table->enum('support_mail',['on','off'])->defualt('on');
            $table->enum('product_mail',['on','off'])->defualt('on');
            $table->enum('domain_mail',['on','off'])->defualt('on');
            $table->enum('affiliate_mail',['on','off'])->defualt('on');
            $table->enum('promotional_mail',['on','off'])->defualt('on');
            $table->enum('offers_mail',['on','off'])->defualt('on');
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
        Schema::dropIfExists('user_mailing_prefrences');
    }
}