<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\WebsiteSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $setting = WebsiteSetting::query()->first();
            $activeCategories = Category::query()
                ->where('status', true)
                ->orderBy('nama_kategori')
                ->get();

            $view->with([
                'globalSetting' => $setting,
                'globalCategories' => $activeCategories,
            ]);
        });
    }
}
