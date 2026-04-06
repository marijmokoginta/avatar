<?php

declare(strict_types=1);

namespace M2Code\Avatar\Drivers\Generators;

use M2Code\Avatar\Domain\Contracts\AvatarGenerator;
use M2Code\Avatar\Domain\ValueObjects\AvatarResult;

class InitialAvatarGenerator implements AvatarGenerator
{
    public function __construct(
        protected array $config = []
    ) {}

    public function generate(string $seed, array $options = []): AvatarResult
    {
        $resolvedOptions = array_replace($this->config, $options);
        $normalizedSeed = $this->normalizeSeed($seed);
        $initial = $this->extractInitials(
            $normalizedSeed,
            $this->normalizeLength((int) ($resolvedOptions['length'] ?? 2))
        );

        $size = $this->normalizePositiveInt((int) ($resolvedOptions['size'] ?? 100), 100);
        $fontSize = $this->normalizePositiveInt(
            (int) ($resolvedOptions['font_size'] ?? 40),
            40
        );
        $background = $this->resolveBackgroundColor(
            $normalizedSeed,
            (string) ($resolvedOptions['background'] ?? 'auto')
        );

        $safeInitial = htmlspecialchars($initial, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='{$size}' height='{$size}' viewBox='0 0 {$size} {$size}'>"
            . "<rect width='100%' height='100%' fill='{$background}'/>"
            . "<text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' fill='white' font-size='{$fontSize}'>{$safeInitial}</text>"
            . '</svg>';

        return new AvatarResult(
            type: 'svg',
            mime: 'image/svg+xml',
            content: $svg
        );
    }

    protected function normalizeSeed(string $seed): string
    {
        return trim((string) preg_replace('/\s+/', ' ', $seed));
    }

    protected function normalizeLength(int $length): int
    {
        if ($length < 1) {
            return 1;
        }

        if ($length > 2) {
            return 2;
        }

        return $length;
    }

    protected function normalizePositiveInt(int $value, int $fallback): int
    {
        return $value > 0 ? $value : $fallback;
    }

    protected function extractInitials(string $seed, int $length): string
    {
        if ($seed === '') {
            return '?';
        }

        $parts = preg_split('/\s+/', $seed, -1, PREG_SPLIT_NO_EMPTY);
        if ($parts === false || $parts === []) {
            return '?';
        }

        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, $length));
        }

        $initials = '';
        foreach (array_slice($parts, 0, $length) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : '?';
    }

    protected function resolveBackgroundColor(string $seed, string $background): string
    {
        $candidate = trim($background);
        if ($candidate === '' || strtolower($candidate) === 'auto') {
            return '#' . substr(md5($seed !== '' ? $seed : 'avatar'), 0, 6);
        }

        if (!preg_match('/^#?[0-9a-fA-F]{6}$/', $candidate)) {
            return '#' . substr(md5($seed !== '' ? $seed : 'avatar'), 0, 6);
        }

        return '#' . strtolower(ltrim($candidate, '#'));
    }
}
