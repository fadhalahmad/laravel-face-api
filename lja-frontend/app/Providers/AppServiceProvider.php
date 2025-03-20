<?php

namespace App\Providers;

use App\Helpers\Helper;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.sidebar', function ($view) {
            // Ambil data dari API
            // $response = Helper::apiGet('menu');
            // $menuData = json_decode($response->body(), true)['data'];
            $url = Helper::api('menu');
            $getData = Helper::apiGet($url);

            $data['status'] = $getData->status;
            $data['message'] = $getData->message;
            $data['data_log'] = $getData->data;
            $dataUser = json_decode(json_encode($data['data_log']));
            // dd($data);


            // Bagikan data ke sidebar
            $view->with('data', $dataUser);
        });
    }
}
