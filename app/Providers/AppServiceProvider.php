<?php

namespace App\Providers;

use Filament\Forms\Components\TimePicker;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // The browser's own time field shows AM/PM in some locales; the restaurant works with 16:00.
        TimePicker::configureUsing(fn (TimePicker $picker): TimePicker => $picker->native(false)->seconds(false)->displayFormat('H:i'));

        // OAuth for the MCP server: consent screen from laravel/mcp, short-lived access tokens.
        Passport::authorizationView(fn (array $parameters) => response()->view('mcp::authorize', $parameters));
        Passport::tokensExpireIn(now()->addHours(8));
        Passport::refreshTokensExpireIn(now()->addDays(30));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
