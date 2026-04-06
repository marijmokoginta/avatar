<?php

declare(strict_types=1);

namespace M2Code\Avatar\Facades;

use M2Code\Avatar\Application\Avatar\Avatar as AvatarApplication;

class Avatar
{
    public static function make(string $seed): AvatarApplication
    {
        return AvatarApplication::make($seed);
    }
}
