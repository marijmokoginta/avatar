<?php

declare(strict_types=1);

namespace M2Code\Avatar\Application\Avatar;

use M2Code\Avatar\Core\Resolvers\AvatarGeneratorResolver;

class AvatarManager
{
    public function __construct(
        protected AvatarGeneratorResolver $resolver
    ) {}

    public function make(string $seed): AvatarBuilder
    {
        return new AvatarBuilder($seed, $this->resolver);
    }
}
