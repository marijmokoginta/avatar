<?php

declare(strict_types=1);

namespace M2Code\Avatar\Core\Resolvers;

use M2Code\Avatar\Domain\Contracts\AvatarGenerator;
use M2Code\Avatar\Drivers\Generators\InitialAvatarGenerator;
use M2Code\Avatar\Support\AvatarConfig;
use RuntimeException;

class AvatarGeneratorResolver
{
    /**
     * @var array<string, class-string<AvatarGenerator>>
     */
    protected array $drivers = [
        'initial' => InitialAvatarGenerator::class,
    ];

    public function __construct(
        protected ?array $config = null
    ) {}

    public function resolve(string $driver = 'initial'): AvatarGenerator
    {
        $generatorClass = $this->drivers[$driver] ?? null;

        if ($generatorClass === null || !class_exists($generatorClass)) {
            throw new RuntimeException("Avatar: Invalid driver [{$driver}]");
        }

        if ($driver === 'initial') {
            $config = ($this->config ?? AvatarConfig::all())['initial'] ?? [];

            return new InitialAvatarGenerator(is_array($config) ? $config : []);
        }

        return new $generatorClass();
    }
}
