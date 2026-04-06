<?php

declare(strict_types=1);

namespace M2Code\Avatar\Tests;

use M2Code\Avatar\AvatarServiceProvider;
use M2Code\Avatar\Facades\Avatar as AvatarFacade;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            AvatarServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Avatar' => AvatarFacade::class,
        ];
    }
}
