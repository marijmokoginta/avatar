<?php

declare(strict_types=1);

namespace M2Code\Avatar\Application\Avatar;

use M2Code\Avatar\Core\Resolvers\AvatarGeneratorResolver;
use M2Code\Avatar\Domain\ValueObjects\AvatarResult;

class Avatar
{
    protected string $seed;

    protected string $driver = 'initial';

    protected array $options = [];

    public static function make(string $seed): self
    {
        $instance = new self();
        $instance->seed = $seed;

        return $instance;
    }

    public function driver(string $driver): self
    {
        $this->driver = $driver;

        return $this;
    }

    public function options(array $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function generate(): AvatarResult
    {
        $resolver = new AvatarGeneratorResolver();
        $generator = $resolver->resolve($this->driver);

        return $generator->generate($this->seed, $this->options);
    }
}
