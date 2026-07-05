<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehicleYearsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('vehicle_years')) {
            Schema::create('vehicle_years', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('year');
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('vehicle_years');
    }
}
