<?php

namespace App\Providers;


use App\Language;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {
        Factory::guessFactoryNamesUsing(function ($class) {
            return 'Database\\Factories\\' . class_basename($class) . 'Factory';
        });
       
    }

    public function boot()
    {
        Schema::defaultStringLength(191);
        $all_language = Language::all();
        Paginator::useBootstrap();
        // บังคับ HTTPS เฉพาะเมื่อเปิดใช้ใน setting และ APP_URL เป็น https (ไม่บังคับใน local เช่น http://services.test)
        if (get_static_option('site_force_ssl_redirection') === 'on' && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->loadViewsFrom(__DIR__.'/../PageBuilder/views','pagebuilder');
    }
}
