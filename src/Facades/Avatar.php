<?php

declare(strict_types=1);

namespace M2Code\Avatar\Facades;

use Illuminate\Support\Facades\Facade;
use M2Code\Avatar\Application\Avatar\AvatarBuilder;

/**
 * @method static AvatarBuilder make(string $seed)
 */
class Avatar extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'avatar';
    }
}
