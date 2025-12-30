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
        Schema::create('gift_card_templates', function (Blueprint $table) {
            $table->id()->increments();
            $table->string('user_id');
            $table->string('occasion_id');
            $table->string('template_id');
            $table->string('recipient_name');
            $table->string('recipient_message');
            $table->string('gift_amount');
            $table->string('user_name');
            $table->string('Send_via_email');
            $table->string('user_email_address');
            $table->string('date');
            $table->string('print_upon_purchase');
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
        Schema::dropIfExists('gift_card_templates');
    }
};
