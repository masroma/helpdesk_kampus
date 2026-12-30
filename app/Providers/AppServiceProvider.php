<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Di luar produksi, query berulang (N+1) langsung menjadi error agar ketahuan sejak awal.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
