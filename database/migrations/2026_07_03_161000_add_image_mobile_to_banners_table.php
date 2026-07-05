<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageMobileToBannersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('banners')) {
            return;
        }

        if (!Schema::hasColumn('banners', 'image_mobile')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->string('image_mobile', 255)->nullable()->after('image');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('banners')) {
            return;
        }

        if (Schema::hasColumn('banners', 'image_mobile')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('image_mobile');
            });
        }
    }
}
