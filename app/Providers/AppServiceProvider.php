<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Session,View;
use App\models\website\Setting;
use App\models\website\Banner;
use Cart,Auth;
use App\models\PageContent;
use Laravel\Dusk\DuskServiceProvider;
use App\models\product\Category;
use App\models\product\Product;
use App\models\language\Language;
use App\models\blog\BlogCategory;
use App\models\ServiceCate;
use App\models\vehicle\VehicleMake;
use App\models\vehicle\VehicleModel;
use App\models\vehicle\VehicleYear;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('*', function ($view) 
        {
            if(Auth::guard('customer')->user() != null){
                $profile = Auth::guard('customer')->user();
            }else{
                $profile = "";
            }
            $language_current = Session::get('locale');

            $setting = Setting::first();
            $lang = Language::get();
            $pageContent = PageContent::where([
                'language' => $language_current ?: app()->getLocale(),
                'status' => 1
            ])->get();

            $categories = Category::with([
                'tagCate'=> function ($query) {
                    $query->with(['tags'])->where('status',1)->orderBy('id','DESC');
                },
                'typeCate' => function ($query) {
                    $query->with(['typetwo'])->where('status',1)->orderBy('id','DESC')->select('cate_id','id', 'name','avatar','slug','cate_slug');
                },
            ])->where('status',1)->orderBy('sort_order','ASC')->orderBy('id','ASC')->get(['id','name','imagehome','avatar','slug','content']);

            $productHomeColumns = [
                'id',
                'category',
                'name',
                'discount',
                'price',
                'images',
                'slug',
                'cate_slug',
                'type_slug',
                'status_variant',
            ];
            foreach ($categories as $category) {
            $category->setRelation(
                'product',
                Product::query()
                    ->select($productHomeColumns)
                    ->where('category', $category->id)
                    ->where('status', 1)
                    ->where('home_status', 1)
                    ->with(['cate:id,slug,name'])
                    ->orderBy('id', 'DESC')
                    ->take(15)
                    ->get()
            );
        }

            $products = $categories->pluck('product')->flatten();
            attachVariantPricesToProducts($products);
            $categoryhome = $categories;

            $banner = Banner::where(['status'=>1])->get(['id','image','image_mobile','link','title','description']);
            $vehicleMakes = VehicleMake::where('status',1)->orderBy('sort_order','ASC')->orderBy('name','ASC')->get(['id','name','slug']);
            $vehicleModels = VehicleModel::where('status',1)->orderBy('sort_order','ASC')->orderBy('name','ASC')->get(['id','make_id','name','slug']);
            $vehicleYears = VehicleYear::where('status',1)->orderBy('year','DESC')->get(['id','year']);
            $cartcontent = session()->get('cart', []);
            $viewold = session()->get('viewoldpro', []);
            $compare = session()->get('compareProduct', []);
            $servicehome = ServiceCate::where('status',1)->get();
            $blogCate = BlogCategory::with([
                'typeCate' => function ($query){
                    $query->select('id','slug','name','avatar','category_slug');
                }
            ])
            ->where('status',1)
            ->orderBy('id','DESC')
            ->get(['id','name','slug','avatar'])->map(function ($query) {
                $query->setRelation('listBlog', $query->listBlog->take(6));
                return $query;
            });
            $view->with([
                
                'setting' => $setting,
                'pageContent' => $pageContent,
                'lang' => $lang,
                'banner'=>$banner,
                'vehicleMakes'=>$vehicleMakes,
                'vehicleModels'=>$vehicleModels,
                'vehicleYears'=>$vehicleYears,
                'profile' =>$profile,
                'categoryhome'=> $categoryhome,
                'cartcontent'=>$cartcontent,
                'viewold'=>$viewold,
                'compare'=>$compare,
                'blogCate'=>$blogCate,
                'servicehome'=> $servicehome
                ]);    
        });  
    }
}
