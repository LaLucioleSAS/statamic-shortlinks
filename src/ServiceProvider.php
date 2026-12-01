<?php

namespace Laluciole\ShortLinks;

use Laluciole\ShortLinks\Commands\GenerateShortLinks;
use Laluciole\ShortLinks\Fieldtypes\ShortLinkFieldtype;
use Laluciole\ShortLinks\Http\Controllers\RedirectController;
use Laluciole\ShortLinks\Listeners\AssignShortLink;
use Laluciole\ShortLinks\Listeners\RemoveShortLink;
use Laluciole\ShortLinks\Tags\ShortLinkTags;
use Illuminate\Support\Facades\Route;
use Statamic\Events\EntryDeleted;
use Statamic\Events\EntrySaved;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider {
    protected $fieldtypes = [ShortLinkFieldtype::class];
    protected $tags = [ShortLinkTags::class];
    protected $commands = [GenerateShortLinks::class];

    protected $listen = [
        EntrySaved::class => [AssignShortLink::class],
        EntryDeleted::class => [RemoveShortLink::class],
    ];

    protected $vite = [
        'input' => ['resources/js/addon.js'],
        'publicDirectory' => 'resources/dist',
    ];

    public function register() {
        parent::register();

        $this->mergeConfigFrom(__DIR__.'/../config/shortlinks.php', 'shortlinks');
        $this->app->singleton(ShortLinks::class);
    }

    public function bootAddon() {
        $this->publishes([
            __DIR__.'/../config/shortlinks.php' => config_path('shortlinks.php'),
        ], 'shortlinks-config');

        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'short-links');

        $this->registerRedirectRoutes();
    }

    protected function registerRedirectRoutes(): void {
        $domain = config('shortlinks.domain');

        if (!$domain) {
            return;
        }

        Route::domain($domain)->group(function () {
            Route::get('/', [RedirectController::class, 'root'])->name('shortlinks.root');
            Route::get('/{code}', RedirectController::class)
                ->where('code', '[A-Za-z0-9_-]+')
                ->name('shortlinks.redirect');
        });
    }
}
