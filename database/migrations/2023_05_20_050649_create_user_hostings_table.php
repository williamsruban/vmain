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
        Schema::create('user_hostings', function (Blueprint $table) {
            $table->id();
            $table->string('userid');
            $table->string('orderid');
            $table->smallInteger('server')->default(0);
            $table->string('regdate');
            $table->string('domain');
            $table->enum('paymentmethod',['banktransfer','razorpay','cash','mailin']);
            $table->integer('qty');
            $table->float('firstpaymentamount');
            $table->float('amount');
            $table->enum('billingcycle',['Annually','Biennially','Free Account','Monthly','Quarterly','Semi-Annually','Triennially']);
            $table->date('nextduedate');
            $table->date('nextinvoicedate');
            $table->date('termination_date');
            $table->date('completed_date');
            $table->enum('domainstatus',['Active','Cancelled','Completed','Pending','Suspended','Terminated']);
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
        Schema::dropIfExists('user_hostings');
    }
};
