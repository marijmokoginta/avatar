<?php

declare(strict_types=1);

namespace M2Code\Avatar\Domain\ValueObjects;

class AvatarResult
{
    public function __construct(
        public string $type,
        public string $mime,
        public string $content
    ) {}
}
