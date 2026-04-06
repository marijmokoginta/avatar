<?php

declare(strict_types=1);

namespace M2Code\Avatar\Domain\Contracts;

use M2Code\Avatar\Domain\ValueObjects\AvatarResult;

interface AvatarGenerator
{
    public function generate(string $seed, array $options = []): AvatarResult;
}
