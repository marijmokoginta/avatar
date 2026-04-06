<?php

declare(strict_types=1);

namespace M2Code\Avatar\Application\Avatar;

use M2Code\Avatar\Core\Resolvers\AvatarGeneratorResolver;

/**
 * Compatibility entrypoint for direct usage.
 *
 * For Laravel integration and best DX, prefer using the Avatar Facade.
 */
class Avatar
{
    public static function make(string $seed): AvatarBuilder
    {
        $manager = new AvatarManager(new AvatarGeneratorResolver());

        return $manager->make($seed);
    }
}
