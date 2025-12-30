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
        Schema::create('gift_card_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id');
            $table->string('template_id');
            $table->string('clover_transaction_id');
            $table->string('clover_ref_num');
            $table->string('clover_token_id');
            $table->string('clover_transaction_dump');
            $table->string('clover_transaction_created');
            $table->string('date');
            $table->string('time');
            $table->timestamps();
            $table->string('gift_card_number');
            $table->string('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gift_card_transactions');
    }
};
