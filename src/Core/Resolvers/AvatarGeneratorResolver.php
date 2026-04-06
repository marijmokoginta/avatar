<?php

declare(strict_types=1);

namespace M2Code\Avatar\Core\Resolvers;

use M2Code\Avatar\Domain\Contracts\AvatarGenerator;
use M2Code\Avatar\Drivers\Generators\InitialAvatarGenerator;
use RuntimeException;

class AvatarGeneratorResolver
{
    /**
     * @var array<string, class-string<AvatarGenerator>>
     */
    protected array $drivers = [
        'initial' => InitialAvatarGenerator::class,
    ];

    public function resolve(string $driver = 'initial'): AvatarGenerator
    {
        $generatorClass = $this->drivers[$driver] ?? null;

        if ($generatorClass === null || !class_exists($generatorClass)) {
            throw new RuntimeException("Avatar: Invalid driver [{$driver}]");
        }

        return new $generatorClass();
    }
}
