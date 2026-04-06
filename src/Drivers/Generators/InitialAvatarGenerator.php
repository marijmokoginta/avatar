<?php

declare(strict_types=1);

namespace M2Code\Avatar\Drivers\Generators;

use M2Code\Avatar\Domain\Contracts\AvatarGenerator;
use M2Code\Avatar\Domain\ValueObjects\AvatarResult;

class InitialAvatarGenerator implements AvatarGenerator
{
    public function generate(string $seed, array $options = []): AvatarResult
    {
        $normalizedSeed = trim($seed);
        $initial = strtoupper(substr($normalizedSeed !== '' ? $normalizedSeed : '?', 0, 1));
        $color = substr(md5($normalizedSeed !== '' ? $normalizedSeed : 'avatar'), 0, 6);

        $size = (int) ($options['size'] ?? 100);
        $fontSize = (int) ($options['font_size'] ?? 40);

        $safeInitial = htmlspecialchars($initial, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='{$size}' height='{$size}' viewBox='0 0 {$size} {$size}'>"
            . "<rect width='100%' height='100%' fill='#{$color}'/>"
            . "<text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' fill='white' font-size='{$fontSize}'>{$safeInitial}</text>"
            . '</svg>';

        return new AvatarResult(
            type: 'svg',
            mime: 'image/svg+xml',
            content: $svg
        );
    }
}
