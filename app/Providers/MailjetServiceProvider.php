<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailjetTransport;

class MailjetServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Mail::extend('mailjet', function ($app) {
            return new MailjetTransport(
                config('services.mailjet.key'),
                config('services.mailjet.secret')
            );
        });
    }
}
