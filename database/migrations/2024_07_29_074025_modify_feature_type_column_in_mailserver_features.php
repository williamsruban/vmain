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
        Schema::table('mailserver_features', function (Blueprint $table) {
            //
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mailserver_features', function (Blueprint $table) {
            $table->enum('feature_type', ['FEATURE', 'SUPPORT', 'ADVANTAGES', 'LETS TALK', 'MIGRATION', 'PRODUCT', 'CHAT', 'ABOUT', 'SEO', 'FAQ'])->change();
        });
    }
};
