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
        Schema::create('addonservices', function (Blueprint $table) {
            $table->id()->increments();
             $table->string('addon_service_name');
            $table->string('addon_service_amount');
            $table->string('addon_service_short_desc');
            $table->string('addon_service_desc');
            $table->string('addon_service_tag');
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
        Schema::dropIfExists('addonservices');
    }
};
