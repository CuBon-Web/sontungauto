<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateFeatureShowcasesTable extends Migration
{
    public function up()
    {
        Schema::create('feature_showcases', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->string('image_title')->nullable();
            $table->string('shop_now_text')->default('Mua ngay');
            $table->string('section_title')->nullable();
            $table->json('features')->nullable();
            $table->string('layout', 10)->default('left');
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        $defaultFeatures = json_encode([
            ['title' => 'Thiết kế may đo', 'description' => 'Cắt may vừa khít theo đúng dòng xe của bạn.', 'icon' => 1],
            ['title' => 'Êm ái khi lái', 'description' => 'Mút memory foam cao cấp, hỗ trợ tựa lưng.', 'icon' => 2],
            ['title' => 'Chống thấm & trầy xước', 'description' => 'Bảo vệ khỏi thú cưng, đổ tràn, bụi bẩn hằng ngày.', 'icon' => 3],
            ['title' => 'Lắp đặt dễ dàng', 'description' => 'Không cần dụng cụ, tự lắp trong vài phút.', 'icon' => 4],
        ]);

        DB::table('feature_showcases')->insert([
            [
                'image' => 'frontend/img/banner-sp-noi-bat.jpg',
                'link' => '',
                'image_title' => 'Bọc ghế may đo',
                'shop_now_text' => 'Mua ngay',
                'section_title' => 'BỌC GHẾ VỪA KHÍT. BỀN LÂU.',
                'features' => $defaultFeatures,
                'layout' => 'left',
                'sort_order' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'frontend/img/banner-sp-noi-bat.jpg',
                'link' => '',
                'image_title' => 'Bọc ghế may đo',
                'shop_now_text' => 'Mua ngay',
                'section_title' => 'BỌC GHẾ VỪA KHÍT. BỀN LÂU.',
                'features' => $defaultFeatures,
                'layout' => 'right',
                'sort_order' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('feature_showcases');
    }
}
