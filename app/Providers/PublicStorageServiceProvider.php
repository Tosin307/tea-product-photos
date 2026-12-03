<?php

namespace App\Providers;

use App\Http\Controllers\Storefront\PublicStorageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class PublicStorageServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::get('/storage/{path}', PublicStorageController::class)->where('path', '.*');
    }
}
