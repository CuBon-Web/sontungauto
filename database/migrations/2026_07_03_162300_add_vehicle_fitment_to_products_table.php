<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVehicleFitmentToProductsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'vehicle_makes')) {
                $table->text('vehicle_makes')->nullable();
            }
            if (!Schema::hasColumn('products', 'vehicle_models')) {
                $table->text('vehicle_models')->nullable();
            }
            if (!Schema::hasColumn('products', 'year_from')) {
                $table->integer('year_from')->nullable();
            }
            if (!Schema::hasColumn('products', 'year_to')) {
                $table->integer('year_to')->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            foreach (['vehicle_makes', 'vehicle_models', 'year_from', 'year_to'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
