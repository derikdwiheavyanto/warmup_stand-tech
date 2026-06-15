<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InitTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trucks',function (Blueprint $table) {
            $table->increments('id');
            $table->string('code_truck')->unique();
            $table->string('no_police')->unique();
            $table->string('merk');
            $table->string('color');
            $table->timestamps();
        });

        Schema::create('drivers',function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('age');
            $table->string('address');
            $table->string('phone')->unique();
            $table->timestamps();
        });

        Schema::create('no_police_history',function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_truck');
            $table->string('old_no_police');
            $table->string('new_no_police');
            $table->timestamp('changed_at')->nullable(true);

            $table->foreign('id_truck')->references('id')->on('trucks')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('drivers_trucks_history',function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_driver');
            $table->unsignedInteger('id_truck');
            $table->timestamp('start_date');
            $table->timestamp('end_date')->nullable(true);

            $table->foreign('id_driver')->references('id')->on('drivers')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_truck')->references('id')->on('trucks')->onDelete('cascade')->onUpdate('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trucks');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('no_police_history');
        Schema::dropIfExists('drivers_trucks_history');
    }
}
