<?php

namespace App\Providers;

use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use Illuminate\Support\ServiceProvider;
use App\Observers\OrderProductObserver;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\File;
use App\Observers\SupplierObserver;
use App\Models\OrderProduct;
use App\Models\Supplier;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $path = Request::path();

        $bypassPaths = [
            'lockApp',
            'unlockApp',
        ];

        if (in_array($path, $bypassPaths)) {
            return;
        }

        if (File::exists(storage_path('framework/app-locked'))) {
            abort(503, '🚫 This app has been locked by the developer.');
        }

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['ar', 'en'])
                ->flags([
                    'ar' => asset('flags/SA.svg'),
                    'en' => asset('flags/GB.svg'),
                ])
                ->circular();
        });

        OrderProduct::observe(OrderProductObserver::class);

        Supplier::observe(SupplierObserver::class);
    }
}
