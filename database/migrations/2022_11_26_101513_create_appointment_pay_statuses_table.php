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
        Schema::create('appointment_pay_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id');
            $table->string('appointment_id'); 
            $table->string('amount')->nullable(); 
            $table->string('status')->nullable(); 
            $table->string('clover_transaction_id')->nullable(); 
            $table->string('clover_ref_num')->nullable(); 
            $table->string('clover_token_id')->nullable(); 
            $table->string('clover_transaction_dump')->nullable(); 
            $table->string('clover_transaction_created')->nullable(); 
            $table->string('date')->nullable();
            $table->string('time')->nullable();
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
        Schema::dropIfExists('appointment_pay_statuses');
    }
};
