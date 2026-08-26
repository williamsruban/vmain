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
        Schema::create('user_domains', function (Blueprint $table) {
            $table->id();
            $table->string('userid');
            $table->string('orderid');
            $table->enum('type', ['Register']);
            $table->string('registrationdate');
            $table->string('domain');
            $table->float('firstpaymentamount');
            $table->float('recurringamount');
            $table->integer('registrationperiod');
            $table->string('expirydate');
            $table->enum('status', ['Active', 'Cancelled', 'Expired', 'Grace', 'Pending', 'Transferred Away']);
            $table->date('nextduedate');
            $table->date('nextinvoicedate'); //Proforma Invoice date
            $table->enum('paymentmethod', ['banktransfer', 'razorpay', 'cash', 'mailin']);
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
        Schema::dropIfExists('user_domains');
    }
};
