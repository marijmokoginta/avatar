<?php

declare(strict_types=1);

namespace M2Code\Avatar\Application\Avatar;

use M2Code\Avatar\Core\Resolvers\AvatarGeneratorResolver;
use M2Code\Avatar\Domain\ValueObjects\AvatarResult;
use M2Code\Avatar\Support\AvatarConfig;

class AvatarBuilder
{
    protected string $driver;

    protected array $options = [];

    public function __construct(
        protected string $seed,
        protected AvatarGeneratorResolver $resolver
    ) {
        $this->driver = (string) AvatarConfig::get('default_driver', 'initial');
    }

    public function driver(string $driver): self
    {
        $this->driver = $driver;

        return $this;
    }

    public function options(array $options): self
    {
        $this->options = array_replace($this->options, $options);

        return $this;
    }

    public function size(int $size): self
    {
        $this->options['size'] = $size;

        return $this;
    }

    public function initials(int $length): self
    {
        $this->options['length'] = $length;

        return $this;
    }

    public function background(string $color): self
    {
        $this->options['background'] = $color;

        return $this;
    }

    public function generate(): AvatarResult
    {
        $generator = $this->resolver->resolve($this->driver);

        return $generator->generate($this->seed, $this->options);
    }
}
