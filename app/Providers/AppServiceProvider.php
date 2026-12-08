<?php

namespace App\Providers;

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
        View::share('firm', config('firm'));
        View::share('people', config('content.people'));
        View::share('services', config('content.services'));
        View::share('faqs', config('content.faqs'));
    }
}
