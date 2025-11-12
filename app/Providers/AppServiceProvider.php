<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Passwords\TokenRepositoryInterface;
use App\Auth\CustomTokenRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailjetTransport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        // Custom password reset token repository
        $this->app->bind(TokenRepositoryInterface::class, function ($app) {
            $config = $app['config']['auth.passwords.users'];

            return new CustomTokenRepository(
                DB::connection(),
                $app['hash'],
                $config['table'],
                $config['expire'],
                $app['config']['app.key'],
                Str::random(40)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Force HTTPS in production (currently disabled for debugging)
        if (env('APP_ENV') === 'production' && !app()->runningInConsole()) {
            URL::forceScheme('https');
         URL::forceRootUrl(config('app.url'));     // ensures all generated URLs use APP_URL


        }

        // Register Mailjet as a mail transport
        Mail::extend('mailjet', function ($app) {
            return new MailjetTransport(
                config('services.mailjet.key'),
                config('services.mailjet.secret')
            );
        });
    }
}
