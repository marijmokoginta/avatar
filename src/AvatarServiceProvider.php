<?php

declare(strict_types=1);

namespace M2Code\Avatar;

use Illuminate\Support\ServiceProvider;
use M2Code\Avatar\Application\Avatar\AvatarManager;
use M2Code\Avatar\Core\Resolvers\AvatarGeneratorResolver;

class AvatarServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/avatar.php', 'avatar');

        $this->app->singleton(AvatarGeneratorResolver::class, function () {
            return new AvatarGeneratorResolver();
        });

        $this->app->singleton(AvatarManager::class, function ($app) {
            return new AvatarManager($app->make(AvatarGeneratorResolver::class));
        });

        $this->app->singleton('avatar', function ($app) {
            return $app->make(AvatarManager::class);
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/avatar.php' => config_path('avatar.php'),
        ], 'avatar-config');
    }
}
