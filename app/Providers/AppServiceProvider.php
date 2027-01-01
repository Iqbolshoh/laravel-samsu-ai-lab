<?php

namespace App\Providers;

use App\Models\Contact;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Only the public layout and the contact page need the contact record;
        // a '*' composer ran this query for every Blade view, Filament's included.
        View::composer(['layouts.app', 'collaboration'], function ($view) {
            static $contact = false;

            if ($contact === false) {
                $contact = Contact::first();
            }

            $view->with('contact', $contact);
        });
    }
}
