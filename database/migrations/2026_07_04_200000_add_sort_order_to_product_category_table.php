<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSortOrderToProductCategoryTable extends Migration
{
    public function up()
    {
        Schema::table('product_category', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0)->after('status');
        });

        $rows = DB::table('product_category')->orderBy('id', 'ASC')->get(['id']);
        foreach ($rows as $index => $row) {
            DB::table('product_category')->where('id', $row->id)->update([
                'sort_order' => $index + 1,
            ]);
        }
    }

    public function down()
    {
        Schema::table('product_category', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
}
